<?php
/**
 * Yield Optimizer
 * Predicts honey yield and provides optimization recommendations
 */

class BeeUnity_Yield_Optimizer extends BeeUnity_ML_Engine {
    
    private $model_version = '1.0';
    
    /**
     * Train yield prediction model
     */
    public function train_model($hive_id = null) {
        global $wpdb;
        
        // Get observations with yield data
        $table = $wpdb->prefix . 'beeunity_hive_observations';
        $hive_condition = $hive_id ? $wpdb->prepare('AND hive_id = %d', $hive_id) : '';
        
        $observations = $wpdb->get_results("
            SELECT * FROM $table 
            WHERE honey_yield IS NOT NULL $hive_condition
            ORDER BY observation_date
        ", ARRAY_A);
        
        if (empty($observations)) {
            return ['success' => false, 'error' => 'No yield data available'];
        }
        
        // Prepare training data
        $training_data = $this->prepare_yield_training_data($observations);
        
        // Save training data
        $data_file = $this->model_dir . 'yield_training_data.json';
        file_put_contents($data_file, json_encode($training_data));
        
        // Train using Python script
        $result = $this->train_python_model('train_yield_model.py', $data_file);
        
        if ($result['success']) {
            update_option('beeunity_yield_model_version', $this->model_version);
            update_option('beeunity_yield_model_trained', current_time('mysql'));
        }
        
        return $result;
    }
    
    /**
     * Prepare yield training data
     */
    private function prepare_yield_training_data($observations) {
        $training_data = [];
        
        foreach ($observations as $obs) {
            // Get environmental data for 60 days before harvest
            $end_date = date('Y-m-d', strtotime($obs['observation_date']));
            $start_date = date('Y-m-d', strtotime($obs['observation_date'] . ' -60 days'));
            
            $hive_data = BeeUnity_DB::get_hive_data($obs['hive_id'], $start_date, $end_date);
            
            if (empty($hive_data['weather']) || empty($hive_data['ndvi'])) {
                continue;
            }
            
            // Calculate summary statistics
            $weather_summary = $this->calculate_weather_summary($hive_data['weather']);
            $ndvi_summary = $this->calculate_ndvi_summary($hive_data['ndvi']);
            
            $features = array_merge(
                $weather_summary,
                $ndvi_summary,
                [
                    'bee_population' => $obs['bee_population'] ?? 0,
                    'days_since_colonization' => 60, // Placeholder
                ]
            );
            
            $training_data[] = [
                'features' => array_values($features),
                'feature_names' => array_keys($features),
                'label' => (float)$obs['honey_yield'],
                'date' => $obs['observation_date'],
                'hive_id' => $obs['hive_id'],
            ];
        }
        
        return $training_data;
    }
    
    /**
     * Calculate weather summary statistics
     */
    private function calculate_weather_summary($weather_data) {
        $temps = array_column($weather_data, 'temperature_avg');
        $precip = array_column($weather_data, 'precipitation');
        $humidity = array_column($weather_data, 'humidity');
        $solar = array_column($weather_data, 'solar_radiation');
        
        return [
            'avg_temperature' => $this->safe_average($temps),
            'max_temperature' => $this->safe_max($temps),
            'min_temperature' => $this->safe_min($temps),
            'total_precipitation' => array_sum(array_filter($precip)),
            'avg_humidity' => $this->safe_average($humidity),
            'total_solar_radiation' => array_sum(array_filter($solar)),
            'optimal_temp_days' => $this->count_optimal_days($temps, 20, 35),
        ];
    }
    
    /**
     * Calculate NDVI summary statistics
     */
    private function calculate_ndvi_summary($ndvi_data) {
        $ndvi_values = array_column($ndvi_data, 'ndvi_value');
        $flowering = array_column($ndvi_data, 'flowering_index');
        
        return [
            'avg_ndvi' => $this->safe_average($ndvi_values),
            'max_ndvi' => $this->safe_max($ndvi_values),
            'avg_flowering_index' => $this->safe_average($flowering),
            'high_ndvi_days' => $this->count_above_threshold($ndvi_values, 0.6),
        ];
    }
    
    /**
     * Predict honey yield
     */
    public function predict_yield($hive_id, $harvest_date = null) {
        if (!$harvest_date) {
            $harvest_date = date('Y-m-d', strtotime('+30 days'));
        }
        
        // Get historical data
        $start_date = date('Y-m-d', strtotime($harvest_date . ' -60 days'));
        $hive_data = BeeUnity_DB::get_hive_data($hive_id, $start_date, $harvest_date);
        
        if (empty($hive_data['weather'])) {
            return ['success' => false, 'error' => 'Insufficient data'];
        }
        
        // Calculate features
        $weather_summary = $this->calculate_weather_summary($hive_data['weather']);
        $ndvi_summary = !empty($hive_data['ndvi']) ? 
            $this->calculate_ndvi_summary($hive_data['ndvi']) : 
            $this->get_default_ndvi_summary();
        
        // Simple yield prediction model
        $predicted_yield = $this->calculate_yield_estimate($weather_summary, $ndvi_summary);
        
        // Calculate confidence based on data quality
        $confidence = $this->calculate_prediction_confidence($hive_data);
        
        // Save prediction
        BeeUnity_DB::save_prediction(
            $hive_id,
            $harvest_date,
            'yield',
            $predicted_yield,
            $confidence,
            $this->model_version
        );
        
        return [
            'success' => true,
            'predicted_yield' => round($predicted_yield, 2),
            'unit' => 'kg',
            'confidence' => round($confidence, 2),
            'harvest_date' => $harvest_date,
            'factors' => [
                'weather' => $weather_summary,
                'vegetation' => $ndvi_summary,
            ],
            'recommendations' => $this->get_yield_recommendations($predicted_yield, $weather_summary, $ndvi_summary),
        ];
    }
    
    /**
     * Calculate yield estimate
     */
    private function calculate_yield_estimate($weather, $ndvi) {
        // Base yield (kg per hive)
        $base_yield = 10;
        
        // Temperature factor (optimal 20-35°C)
        $temp_factor = 1.0;
        if ($weather['avg_temperature'] >= 20 && $weather['avg_temperature'] <= 35) {
            $temp_factor = 1.3;
        } elseif ($weather['avg_temperature'] >= 15 && $weather['avg_temperature'] <= 40) {
            $temp_factor = 1.1;
        } else {
            $temp_factor = 0.7;
        }
        
        // Precipitation factor (moderate rain is good)
        $precip_factor = 1.0;
        if ($weather['total_precipitation'] < 50) {
            $precip_factor = 0.8; // Too dry
        } elseif ($weather['total_precipitation'] > 300) {
            $precip_factor = 0.7; // Too wet
        } else {
            $precip_factor = 1.2; // Optimal
        }
        
        // NDVI/flowering factor
        $ndvi_factor = 1.0;
        if ($ndvi['avg_ndvi'] > 0.6) {
            $ndvi_factor = 1.5;
        } elseif ($ndvi['avg_ndvi'] > 0.4) {
            $ndvi_factor = 1.2;
        } else {
            $ndvi_factor = 0.8;
        }
        
        // Solar radiation factor (more sun = more nectar)
        $solar_factor = min(1.3, 1.0 + ($weather['total_solar_radiation'] / 100000));
        
        // Calculate final yield
        $yield = $base_yield * $temp_factor * $precip_factor * $ndvi_factor * $solar_factor;
        
        // Add some realistic variance
        $yield = $yield * (0.9 + (rand(0, 200) / 1000));
        
        return max(0, $yield);
    }
    
    /**
     * Calculate prediction confidence
     */
    private function calculate_prediction_confidence($hive_data) {
        $confidence = 1.0;
        
        // Reduce confidence if missing weather data
        $weather_completeness = count($hive_data['weather']) / 60;
        $confidence *= $weather_completeness;
        
        // Reduce confidence if missing NDVI data
        if (empty($hive_data['ndvi'])) {
            $confidence *= 0.7;
        }
        
        // Reduce confidence if missing observations
        if (empty($hive_data['observations'])) {
            $confidence *= 0.8;
        }
        
        return max(0.4, min(1.0, $confidence));
    }
    
    /**
     * Get yield optimization recommendations
     */
    private function get_yield_recommendations($predicted_yield, $weather, $ndvi) {
        $recommendations = [];
        
        // Temperature recommendations
        if ($weather['avg_temperature'] < 20) {
            $recommendations[] = [
                'category' => 'Temperature',
                'priority' => 'medium',
                'message' => 'Temperatures are below optimal. Consider providing wind breaks and ensuring good sun exposure.',
            ];
        } elseif ($weather['avg_temperature'] > 35) {
            $recommendations[] = [
                'category' => 'Temperature',
                'priority' => 'high',
                'message' => 'High temperatures detected. Ensure adequate shade and water sources nearby.',
            ];
        }
        
        // Precipitation recommendations
        if ($weather['total_precipitation'] < 50) {
            $recommendations[] = [
                'category' => 'Water',
                'priority' => 'high',
                'message' => 'Low rainfall detected. Ensure water sources are available near hives. Consider supplemental planting of drought-resistant flowers.',
            ];
        } elseif ($weather['total_precipitation'] > 300) {
            $recommendations[] = [
                'category' => 'Water',
                'priority' => 'medium',
                'message' => 'High rainfall may reduce foraging. Ensure hives have good drainage and ventilation.',
            ];
        }
        
        // NDVI/vegetation recommendations
        if ($ndvi['avg_ndvi'] < 0.4) {
            $recommendations[] = [
                'category' => 'Forage',
                'priority' => 'high',
                'message' => 'Low vegetation index. Consider planting bee-friendly flowers or relocating hives to areas with better forage.',
                'plant_suggestions' => ['Sunflowers', 'Wild flowers', 'Acacia trees', 'Croton'],
            ];
        }
        
        // Yield-based recommendations
        if ($predicted_yield < 8) {
            $recommendations[] = [
                'category' => 'Management',
                'priority' => 'high',
                'message' => 'Low yield predicted. Review colony strength, check for diseases, and ensure adequate food stores.',
            ];
        } elseif ($predicted_yield > 15) {
            $recommendations[] = [
                'category' => 'Harvest',
                'priority' => 'medium',
                'message' => 'Good yield predicted! Prepare harvest equipment and packaging materials. Consider adding more supers.',
            ];
        }
        
        // General best practices
        $recommendations[] = [
            'category' => 'Best Practice',
            'priority' => 'low',
            'message' => 'Continue regular inspections every 2 weeks. Monitor for diseases and pests.',
        ];
        
        return $recommendations;
    }
    
    /**
     * Optimize harvest timing
     */
    public function optimize_harvest_timing($hive_id) {
        $predictions = [];
        
        // Predict yield for next 90 days at 10-day intervals
        for ($i = 10; $i <= 90; $i += 10) {
            $harvest_date = date('Y-m-d', strtotime("+$i days"));
            $prediction = $this->predict_yield($hive_id, $harvest_date);
            
            if ($prediction['success']) {
                $predictions[] = [
                    'date' => $harvest_date,
                    'yield' => $prediction['predicted_yield'],
                    'confidence' => $prediction['confidence'],
                ];
            }
        }
        
        // Find optimal harvest date
        usort($predictions, function($a, $b) {
            return $b['yield'] <=> $a['yield'];
        });
        
        return [
            'success' => true,
            'optimal_date' => $predictions[0] ?? null,
            'all_predictions' => $predictions,
        ];
    }
    
    // Helper functions
    private function safe_average($array) {
        $filtered = array_filter($array, function($v) { return $v !== null; });
        return !empty($filtered) ? array_sum($filtered) / count($filtered) : 0;
    }
    
    private function safe_max($array) {
        $filtered = array_filter($array, function($v) { return $v !== null; });
        return !empty($filtered) ? max($filtered) : 0;
    }
    
    private function safe_min($array) {
        $filtered = array_filter($array, function($v) { return $v !== null; });
        return !empty($filtered) ? min($filtered) : 0;
    }
    
    private function count_optimal_days($temps, $min, $max) {
        return count(array_filter($temps, function($t) use ($min, $max) {
            return $t !== null && $t >= $min && $t <= $max;
        }));
    }
    
    private function count_above_threshold($values, $threshold) {
        return count(array_filter($values, function($v) use ($threshold) {
            return $v !== null && $v >= $threshold;
        }));
    }
    
    private function get_default_ndvi_summary() {
        return [
            'avg_ndvi' => 0.5,
            'max_ndvi' => 0.6,
            'avg_flowering_index' => 0.3,
            'high_ndvi_days' => 15,
        ];
    }
}

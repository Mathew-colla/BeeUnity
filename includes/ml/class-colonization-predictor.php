<?php
/**
 * Hive Colonization Predictor
 * Predicts optimal times for hive colonization based on environmental factors
 */

class BeeUnity_Colonization_Predictor extends BeeUnity_ML_Engine {
    
    private $model_version = '1.0';
    
    /**
     * Train colonization prediction model
     */
    public function train_model($hive_id = null) {
        // Get merged data
        $raw_data = BeeUnity_DB::get_merged_training_data($hive_id);
        
        if (empty($raw_data)) {
            return ['success' => false, 'error' => 'No training data available'];
        }
        
        // Engineer features
        $processed_data = BeeUnity_Data_Processor::engineer_features($raw_data);
        
        // Calculate colonization score based on environmental factors
        $training_data = $this->create_colonization_labels($processed_data);
        
        // Save training data
        $data_file = $this->model_dir . 'colonization_training_data.json';
        file_put_contents($data_file, json_encode($training_data));
        
        // Train using Python script
        $result = $this->train_python_model('train_colonization_model.py', $data_file);
        
        if ($result['success']) {
            update_option('beeunity_colonization_model_version', $this->model_version);
            update_option('beeunity_colonization_model_trained', current_time('mysql'));
        }
        
        return $result;
    }
    
    /**
     * Create colonization success labels
     */
    private function create_colonization_labels($data) {
        $labeled_data = [];
        
        foreach ($data as $record) {
            // Colonization success factors:
            // 1. Temperature: 20-35°C optimal
            // 2. Flowering: NDVI > 0.5
            // 3. Minimal rain
            // 4. Adequate humidity (50-70%)
            
            $score = 0;
            $factors = 0;
            
            // Temperature score
            if (isset($record['temperature_avg'])) {
                $temp = $record['temperature_avg'];
                if ($temp >= 20 && $temp <= 35) {
                    $score += 25;
                } elseif ($temp >= 15 && $temp <= 40) {
                    $score += 15;
                } else {
                    $score += 5;
                }
                $factors++;
            }
            
            // Flowering/vegetation score
            if (isset($record['ndvi_value'])) {
                $ndvi = $record['ndvi_value'];
                if ($ndvi > 0.6) {
                    $score += 30;
                } elseif ($ndvi > 0.4) {
                    $score += 20;
                } else {
                    $score += 10;
                }
                $factors++;
            }
            
            // Precipitation score (less is better for colonization)
            if (isset($record['precipitation'])) {
                $precip = $record['precipitation'];
                if ($precip < 2) {
                    $score += 25;
                } elseif ($precip < 10) {
                    $score += 15;
                } else {
                    $score += 5;
                }
                $factors++;
            }
            
            // Humidity score
            if (isset($record['humidity'])) {
                $humidity = $record['humidity'];
                if ($humidity >= 50 && $humidity <= 70) {
                    $score += 20;
                } elseif ($humidity >= 40 && $humidity <= 80) {
                    $score += 10;
                } else {
                    $score += 5;
                }
                $factors++;
            }
            
            // Normalize score to 0-100
            $colonization_score = $factors > 0 ? $score : 0;
            
            $labeled_data[] = [
                'features' => [
                    $record['temperature_max'] ?? 0,
                    $record['temperature_min'] ?? 0,
                    $record['temperature_avg'] ?? 0,
                    $record['precipitation'] ?? 0,
                    $record['humidity'] ?? 0,
                    $record['wind_speed'] ?? 0,
                    $record['ndvi_value'] ?? 0,
                    $record['evi_value'] ?? 0,
                    $record['flowering_index'] ?? 0,
                    $record['foraging_score'] ?? 0,
                ],
                'label' => $colonization_score / 100, // Normalize to 0-1
                'date' => $record['date_recorded'],
                'hive_id' => $record['hive_id'],
            ];
        }
        
        return $labeled_data;
    }
    
    /**
     * Predict colonization success for upcoming days
     */
    public function predict($hive_id, $days_ahead = 30) {
        // Get recent data
        $end_date = date('Y-m-d');
        $start_date = date('Y-m-d', strtotime('-90 days'));
        
        $hive_data = BeeUnity_DB::get_hive_data($hive_id, $start_date, $end_date);
        
        if (empty($hive_data['weather'])) {
            return ['success' => false, 'error' => 'No data available'];
        }
        
        // For demonstration, we'll use a simple statistical model
        // In production, this would load the trained TensorFlow model
        $predictions = $this->statistical_prediction($hive_data, $days_ahead);
        
        // Save predictions
        foreach ($predictions as $prediction) {
            BeeUnity_DB::save_prediction(
                $hive_id,
                $prediction['date'],
                'colonization',
                $prediction['score'],
                $prediction['confidence'],
                $this->model_version
            );
        }
        
        return [
            'success' => true,
            'predictions' => $predictions,
        ];
    }
    
    /**
     * Statistical prediction model (fallback)
     */
    private function statistical_prediction($hive_data, $days_ahead) {
        $predictions = [];
        $weather = $hive_data['weather'];
        $ndvi = $hive_data['ndvi'];
        
        // Get recent averages
        $recent_temp = $this->get_recent_average($weather, 'temperature_avg', 14);
        $recent_precip = $this->get_recent_average($weather, 'precipitation', 14);
        $recent_humidity = $this->get_recent_average($weather, 'humidity', 14);
        $recent_ndvi = !empty($ndvi) ? end($ndvi)['ndvi_value'] : 0.5;
        
        for ($i = 1; $i <= $days_ahead; $i++) {
            $date = date('Y-m-d', strtotime("+$i days"));
            
            // Simple seasonal adjustment
            $day_of_year = (int)date('z', strtotime($date));
            $seasonal_factor = $this->get_seasonal_factor($day_of_year);
            
            // Calculate colonization score
            $score = 0;
            
            // Temperature component
            $temp_score = ($recent_temp >= 20 && $recent_temp <= 35) ? 0.3 : 0.15;
            $score += $temp_score;
            
            // NDVI/flowering component
            $ndvi_score = ($recent_ndvi > 0.5) ? 0.3 : ($recent_ndvi * 0.6);
            $score += $ndvi_score;
            
            // Precipitation component (inverse)
            $precip_score = ($recent_precip < 5) ? 0.25 : (0.25 - ($recent_precip / 100));
            $score += max(0, $precip_score);
            
            // Humidity component
            $humidity_score = ($recent_humidity >= 50 && $recent_humidity <= 70) ? 0.15 : 0.05;
            $score += $humidity_score;
            
            // Apply seasonal adjustment
            $score *= $seasonal_factor;
            
            // Confidence decreases with time
            $confidence = max(0.5, 1 - ($i / $days_ahead) * 0.3);
            
            $predictions[] = [
                'date' => $date,
                'score' => round(min(1, max(0, $score)), 3),
                'confidence' => round($confidence, 3),
                'recommendation' => $this->get_recommendation($score),
            ];
        }
        
        return $predictions;
    }
    
    /**
     * Get seasonal factor for Makueni
     */
    private function get_seasonal_factor($day_of_year) {
        // Peak periods: March-May (long rains), October-December (short rains)
        if (($day_of_year >= 60 && $day_of_year <= 150) || 
            ($day_of_year >= 270 && $day_of_year <= 365)) {
            return 1.2; // 20% boost during flowering seasons
        }
        return 1.0;
    }
    
    /**
     * Get recent average for a field
     */
    private function get_recent_average($data, $field, $days) {
        $recent = array_slice($data, -$days);
        $values = array_column($recent, $field);
        $values = array_filter($values, function($v) { return $v !== null; });
        
        return !empty($values) ? array_sum($values) / count($values) : 0;
    }
    
    /**
     * Get recommendation based on score
     */
    private function get_recommendation($score) {
        if ($score >= 0.75) {
            return 'Excellent conditions for colonization';
        } elseif ($score >= 0.6) {
            return 'Good conditions for colonization';
        } elseif ($score >= 0.4) {
            return 'Moderate conditions - monitor closely';
        } else {
            return 'Poor conditions - wait for better weather';
        }
    }
    
    /**
     * Get best colonization windows
     */
    public function get_best_windows($hive_id, $days_ahead = 90) {
        $predictions = $this->predict($hive_id, $days_ahead);
        
        if (!$predictions['success']) {
            return $predictions;
        }
        
        // Find continuous windows with score > 0.6
        $windows = [];
        $current_window = null;
        
        foreach ($predictions['predictions'] as $pred) {
            if ($pred['score'] >= 0.6) {
                if ($current_window === null) {
                    $current_window = [
                        'start' => $pred['date'],
                        'end' => $pred['date'],
                        'avg_score' => $pred['score'],
                        'count' => 1,
                    ];
                } else {
                    $current_window['end'] = $pred['date'];
                    $current_window['avg_score'] += $pred['score'];
                    $current_window['count']++;
                }
            } else {
                if ($current_window !== null) {
                    $current_window['avg_score'] /= $current_window['count'];
                    $windows[] = $current_window;
                    $current_window = null;
                }
            }
        }
        
        if ($current_window !== null) {
            $current_window['avg_score'] /= $current_window['count'];
            $windows[] = $current_window;
        }
        
        // Sort by average score
        usort($windows, function($a, $b) {
            return $b['avg_score'] <=> $a['avg_score'];
        });
        
        return [
            'success' => true,
            'windows' => array_slice($windows, 0, 5), // Top 5 windows
        ];
    }
}

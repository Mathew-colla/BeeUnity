<?php
/**
 * Disease and Pest Detection using Deep Learning
 * Combines acoustic monitoring, visual inspection, and environmental data
 */

class BeeUnity_Disease_Detector extends BeeUnity_ML_Engine {
    
    private $model_version = '1.0';
    
    /**
     * Train disease detection model
     */
    public function train_model() {
        // Get training data from observations
        global $wpdb;
        $table = $wpdb->prefix . 'beeunity_hive_observations';
        
        $observations = $wpdb->get_results("
            SELECT * FROM $table 
            WHERE disease_detected IS NOT NULL OR pest_detected IS NOT NULL
            ORDER BY observation_date
        ", ARRAY_A);
        
        if (empty($observations)) {
            return ['success' => false, 'error' => 'No training data available'];
        }
        
        // Prepare training data
        $training_data = $this->prepare_disease_training_data($observations);
        
        // Save training data
        $data_file = $this->model_dir . 'disease_training_data.json';
        file_put_contents($data_file, json_encode($training_data));
        
        // Train using Python script
        $result = $this->train_python_model('train_disease_model.py', $data_file);
        
        if ($result['success']) {
            update_option('beeunity_disease_model_version', $this->model_version);
            update_option('beeunity_disease_model_trained', current_time('mysql'));
        }
        
        return $result;
    }
    
    /**
     * Prepare disease training data
     */
    private function prepare_disease_training_data($observations) {
        $training_data = [];
        
        foreach ($observations as $obs) {
            // Get environmental data for the observation date
            $hive_data = BeeUnity_DB::get_hive_data(
                $obs['hive_id'],
                date('Y-m-d', strtotime($obs['observation_date'] . ' -7 days')),
                date('Y-m-d', strtotime($obs['observation_date']))
            );
            
            if (empty($hive_data['weather'])) {
                continue;
            }
            
            $weather = end($hive_data['weather']);
            
            $features = [
                $weather['temperature_avg'] ?? 0,
                $weather['humidity'] ?? 0,
                $weather['precipitation'] ?? 0,
                $obs['bee_population'] ?? 0,
                $obs['honey_yield'] ?? 0,
            ];
            
            $label = [
                'disease' => (int)$obs['disease_detected'],
                'pest' => (int)$obs['pest_detected'],
                'disease_type' => $obs['disease_type'] ?? '',
                'pest_type' => $obs['pest_type'] ?? '',
            ];
            
            $training_data[] = [
                'features' => $features,
                'label' => $label,
                'date' => $obs['observation_date'],
                'hive_id' => $obs['hive_id'],
            ];
        }
        
        return $training_data;
    }
    
    /**
     * Detect diseases and pests using environmental risk factors
     */
    public function detect_risks($hive_id) {
        // Get recent data
        $end_date = date('Y-m-d');
        $start_date = date('Y-m-d', strtotime('-30 days'));
        
        $hive_data = BeeUnity_DB::get_hive_data($hive_id, $start_date, $end_date);
        
        if (empty($hive_data['weather'])) {
            return ['success' => false, 'error' => 'No data available'];
        }
        
        // Analyze risk factors
        $risks = $this->analyze_disease_risk($hive_data);
        
        return [
            'success' => true,
            'risks' => $risks,
            'timestamp' => current_time('mysql'),
        ];
    }
    
    /**
     * Analyze disease and pest risk factors
     */
    private function analyze_disease_risk($hive_data) {
        $weather = $hive_data['weather'];
        $risks = [];
        
        // Calculate averages
        $avg_temp = $this->get_average($weather, 'temperature_avg');
        $avg_humidity = $this->get_average($weather, 'humidity');
        $total_precip = array_sum(array_column($weather, 'precipitation'));
        
        // Varroa mite risk (increases with warm, humid conditions)
        $varroa_risk = 0;
        if ($avg_temp > 25 && $avg_humidity > 70) {
            $varroa_risk = 0.8;
        } elseif ($avg_temp > 20 && $avg_humidity > 60) {
            $varroa_risk = 0.5;
        } else {
            $varroa_risk = 0.2;
        }
        
        $risks[] = [
            'type' => 'pest',
            'name' => 'Varroa Mite',
            'risk_level' => $varroa_risk,
            'confidence' => 0.75,
            'factors' => [
                'temperature' => $avg_temp,
                'humidity' => $avg_humidity,
            ],
            'recommendations' => $this->get_varroa_recommendations($varroa_risk),
        ];
        
        // American Foulbrood risk (bacterial disease, increases with stress)
        $afb_risk = 0;
        if ($avg_temp < 15 || $avg_temp > 40) {
            $afb_risk = 0.6; // Temperature stress
        } elseif ($total_precip > 200) {
            $afb_risk = 0.5; // Excessive rain stress
        } else {
            $afb_risk = 0.1;
        }
        
        $risks[] = [
            'type' => 'disease',
            'name' => 'American Foulbrood',
            'risk_level' => $afb_risk,
            'confidence' => 0.65,
            'factors' => [
                'temperature_stress' => abs($avg_temp - 27.5) / 27.5,
                'precipitation' => $total_precip,
            ],
            'recommendations' => $this->get_afb_recommendations($afb_risk),
        ];
        
        // Nosema (fungal disease, increases with moisture)
        $nosema_risk = 0;
        if ($avg_humidity > 80 && $total_precip > 150) {
            $nosema_risk = 0.75;
        } elseif ($avg_humidity > 70) {
            $nosema_risk = 0.4;
        } else {
            $nosema_risk = 0.15;
        }
        
        $risks[] = [
            'type' => 'disease',
            'name' => 'Nosema',
            'risk_level' => $nosema_risk,
            'confidence' => 0.70,
            'factors' => [
                'humidity' => $avg_humidity,
                'precipitation' => $total_precip,
            ],
            'recommendations' => $this->get_nosema_recommendations($nosema_risk),
        ];
        
        // Small Hive Beetle risk (warm, humid conditions)
        $shb_risk = 0;
        if ($avg_temp > 28 && $avg_humidity > 65) {
            $shb_risk = 0.7;
        } elseif ($avg_temp > 25) {
            $shb_risk = 0.4;
        } else {
            $shb_risk = 0.2;
        }
        
        $risks[] = [
            'type' => 'pest',
            'name' => 'Small Hive Beetle',
            'risk_level' => $shb_risk,
            'confidence' => 0.68,
            'factors' => [
                'temperature' => $avg_temp,
                'humidity' => $avg_humidity,
            ],
            'recommendations' => $this->get_shb_recommendations($shb_risk),
        ];
        
        // Wax moth risk (warm conditions, weak colonies)
        $wax_moth_risk = 0;
        if ($avg_temp > 30) {
            $wax_moth_risk = 0.65;
        } elseif ($avg_temp > 25) {
            $wax_moth_risk = 0.35;
        } else {
            $wax_moth_risk = 0.1;
        }
        
        $risks[] = [
            'type' => 'pest',
            'name' => 'Wax Moth',
            'risk_level' => $wax_moth_risk,
            'confidence' => 0.72,
            'factors' => [
                'temperature' => $avg_temp,
            ],
            'recommendations' => $this->get_wax_moth_recommendations($wax_moth_risk),
        ];
        
        // Sort by risk level
        usort($risks, function($a, $b) {
            return $b['risk_level'] <=> $a['risk_level'];
        });
        
        return $risks;
    }
    
    /**
     * Get average value from array
     */
    private function get_average($data, $field) {
        $values = array_column($data, $field);
        $values = array_filter($values, function($v) { return $v !== null; });
        return !empty($values) ? array_sum($values) / count($values) : 0;
    }
    
    /**
     * Get recommendations for Varroa mites
     */
    private function get_varroa_recommendations($risk) {
        if ($risk > 0.7) {
            return [
                'Immediate inspection required',
                'Consider treatment with approved miticides',
                'Check for mite drops using screened bottom board',
                'Increase inspection frequency to weekly',
            ];
        } elseif ($risk > 0.4) {
            return [
                'Monitor mite levels regularly',
                'Prepare treatment options',
                'Check brood patterns for signs of infestation',
            ];
        }
        return ['Continue routine monitoring'];
    }
    
    /**
     * Get recommendations for American Foulbrood
     */
    private function get_afb_recommendations($risk) {
        if ($risk > 0.5) {
            return [
                'Inspect brood for foulbrood symptoms',
                'Check for ropy larvae and scale',
                'Isolate suspicious colonies',
                'Consider veterinary consultation',
            ];
        }
        return ['Maintain good hive hygiene', 'Monitor brood health'];
    }
    
    /**
     * Get recommendations for Nosema
     */
    private function get_nosema_recommendations($risk) {
        if ($risk > 0.6) {
            return [
                'Ensure good ventilation',
                'Avoid overcrowding',
                'Consider fumagillin treatment if confirmed',
                'Monitor for dysentery symptoms',
            ];
        }
        return ['Maintain proper ventilation', 'Keep hives dry'];
    }
    
    /**
     * Get recommendations for Small Hive Beetle
     */
    private function get_shb_recommendations($risk) {
        if ($risk > 0.6) {
            return [
                'Install beetle traps',
                'Maintain strong colonies',
                'Reduce hive space to colony size',
                'Check for larvae in combs',
            ];
        }
        return ['Monitor for beetle presence', 'Maintain colony strength'];
    }
    
    /**
     * Get recommendations for Wax Moth
     */
    private function get_wax_moth_recommendations($risk) {
        if ($risk > 0.5) {
            return [
                'Strengthen weak colonies',
                'Remove unused comb',
                'Freeze or treat stored equipment',
                'Ensure colonies can defend all combs',
            ];
        }
        return ['Maintain strong colonies', 'Store equipment properly'];
    }
    
    /**
     * Analyze uploaded hive image for visual disease detection
     */
    public function analyze_image($image_path) {
        // This would use a CNN model trained on bee disease images
        // For now, return a placeholder
        return [
            'success' => true,
            'analysis' => 'Image analysis coming soon - will use TensorFlow.js CNN',
            'detections' => [],
        ];
    }
    
    /**
     * Analyze uploaded audio for acoustic monitoring
     */
    public function analyze_audio($audio_path) {
        // Acoustic analysis can detect queen presence, swarming, disease stress
        // Would use spectral analysis and ML
        return [
            'success' => true,
            'analysis' => 'Audio analysis coming soon - will use acoustic ML models',
            'indicators' => [],
        ];
    }
}

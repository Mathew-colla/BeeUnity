<?php
/**
 * Machine Learning Engine Base Class
 * Uses TensorFlow.js for browser-based predictions
 * Python backend for model training
 */

class BeeUnity_ML_Engine {
    
    protected $model_dir;
    protected $python_path;
    
    public function __construct() {
        $upload_dir = wp_upload_dir();
        $this->model_dir = $upload_dir['basedir'] . '/beeunity/models/';
        $this->python_path = $this->find_python_path();
    }
    
    /**
     * Find Python executable
     */
    private function find_python_path() {
        $possible_paths = ['python3', 'python', 'C:\\Python39\\python.exe', 'C:\\Python310\\python.exe'];
        
        foreach ($possible_paths as $path) {
            $output = shell_exec("$path --version 2>&1");
            if ($output && strpos($output, 'Python') !== false) {
                return $path;
            }
        }
        
        return 'python3'; // default
    }
    
    /**
     * Prepare training data
     */
    protected function prepare_training_data($data, $target_field) {
        $features = [];
        $labels = [];
        
        foreach ($data as $record) {
            if (!isset($record[$target_field]) || $record[$target_field] === null) {
                continue;
            }
            
            $feature_vector = [
                $record['temperature_max'] ?? 0,
                $record['temperature_min'] ?? 0,
                $record['temperature_avg'] ?? 0,
                $record['precipitation'] ?? 0,
                $record['humidity'] ?? 0,
                $record['wind_speed'] ?? 0,
                $record['solar_radiation'] ?? 0,
                $record['ndvi_value'] ?? 0,
                $record['evi_value'] ?? 0,
                $record['flowering_index'] ?? 0,
            ];
            
            $features[] = $feature_vector;
            $labels[] = $record[$target_field];
        }
        
        return [
            'features' => $features,
            'labels' => $labels,
        ];
    }
    
    /**
     * Normalize data
     */
    protected function normalize_data($data) {
        $normalized = [];
        $stats = $this->calculate_statistics($data);
        
        foreach ($data as $record) {
            $norm_record = [];
            foreach ($record as $key => $value) {
                if (isset($stats[$key])) {
                    $mean = $stats[$key]['mean'];
                    $std = $stats[$key]['std'];
                    $norm_record[$key] = $std > 0 ? ($value - $mean) / $std : 0;
                } else {
                    $norm_record[$key] = $value;
                }
            }
            $normalized[] = $norm_record;
        }
        
        return ['data' => $normalized, 'stats' => $stats];
    }
    
    /**
     * Calculate statistics for normalization
     */
    protected function calculate_statistics($data) {
        if (empty($data)) {
            return [];
        }
        
        $stats = [];
        $keys = array_keys($data[0]);
        
        foreach ($keys as $key) {
            $values = array_column($data, $key);
            $values = array_filter($values, function($v) {
                return is_numeric($v);
            });
            
            if (!empty($values)) {
                $mean = array_sum($values) / count($values);
                $variance = 0;
                
                foreach ($values as $value) {
                    $variance += pow($value - $mean, 2);
                }
                
                $variance = $variance / count($values);
                $std = sqrt($variance);
                
                $stats[$key] = [
                    'mean' => $mean,
                    'std' => $std,
                    'min' => min($values),
                    'max' => max($values),
                ];
            }
        }
        
        return $stats;
    }
    
    /**
     * Train model using Python backend
     */
    protected function train_python_model($script_name, $data_file) {
        $script_path = BEEUNITY_PLUGIN_DIR . 'ml-scripts/' . $script_name;
        
        if (!file_exists($script_path)) {
            return ['success' => false, 'error' => 'Script not found'];
        }
        
        $command = sprintf(
            '%s %s %s 2>&1',
            escapeshellarg($this->python_path),
            escapeshellarg($script_path),
            escapeshellarg($data_file)
        );
        
        $output = shell_exec($command);
        
        return [
            'success' => strpos($output, 'ERROR') === false,
            'output' => $output,
        ];
    }
    
    /**
     * Load model for predictions
     */
    protected function load_model($model_name) {
        $model_path = $this->model_dir . $model_name;
        
        if (!file_exists($model_path)) {
            return false;
        }
        
        return file_get_contents($model_path);
    }
    
    /**
     * Save model
     */
    protected function save_model($model_name, $model_data) {
        $model_path = $this->model_dir . $model_name;
        return file_put_contents($model_path, $model_data);
    }
    
    /**
     * Evaluate model performance
     */
    protected function evaluate_model($predictions, $actual) {
        $n = count($predictions);
        if ($n === 0 || $n !== count($actual)) {
            return false;
        }
        
        // Calculate metrics
        $mse = 0;
        $mae = 0;
        $ss_tot = 0;
        $ss_res = 0;
        
        $mean_actual = array_sum($actual) / $n;
        
        for ($i = 0; $i < $n; $i++) {
            $error = $actual[$i] - $predictions[$i];
            $mse += pow($error, 2);
            $mae += abs($error);
            $ss_tot += pow($actual[$i] - $mean_actual, 2);
            $ss_res += pow($error, 2);
        }
        
        $mse = $mse / $n;
        $mae = $mae / $n;
        $rmse = sqrt($mse);
        $r2 = 1 - ($ss_res / $ss_tot);
        
        return [
            'mse' => $mse,
            'rmse' => $rmse,
            'mae' => $mae,
            'r2' => $r2,
        ];
    }
}

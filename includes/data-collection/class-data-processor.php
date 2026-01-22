<?php
/**
 * Data Processor - Cleans, merges, and prepares data for ML
 */

class BeeUnity_Data_Processor {
    
    /**
     * Sync all data daily (called by cron)
     */
    public static function sync_daily_data() {
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $today = date('Y-m-d');
        
        // Fetch weather data
        $weather_api = new BeeUnity_OpenMeteo_API();
        $weather_results = $weather_api->sync_all_hives($yesterday, $today);
        
        // Fetch NDVI data (less frequent - every 16 days for MODIS)
        $last_ndvi_sync = get_option('beeunity_last_ndvi_sync', '2023-01-01');
        $days_since_sync = (strtotime($today) - strtotime($last_ndvi_sync)) / 86400;
        
        if ($days_since_sync >= 16) {
            $gee_api = new BeeUnity_GEE_API();
            $ndvi_results = $gee_api->sync_all_hives($last_ndvi_sync, $today);
            update_option('beeunity_last_ndvi_sync', $today);
        }
        
        // Log sync results
        error_log('BeeUnity Daily Sync: ' . json_encode([
            'date' => $today,
            'weather' => $weather_results,
            'ndvi' => isset($ndvi_results) ? $ndvi_results : 'skipped',
        ]));
        
        return true;
    }
    
    /**
     * Clean and validate weather data
     */
    public static function clean_weather_data($data) {
        $cleaned = [];
        
        foreach ($data as $record) {
            // Remove outliers
            if (isset($record['temperature_max']) && ($record['temperature_max'] < -10 || $record['temperature_max'] > 50)) {
                $record['temperature_max'] = null;
            }
            
            if (isset($record['temperature_min']) && ($record['temperature_min'] < -10 || $record['temperature_min'] > 50)) {
                $record['temperature_min'] = null;
            }
            
            if (isset($record['humidity']) && ($record['humidity'] < 0 || $record['humidity'] > 100)) {
                $record['humidity'] = null;
            }
            
            if (isset($record['precipitation']) && $record['precipitation'] < 0) {
                $record['precipitation'] = 0;
            }
            
            $cleaned[] = $record;
        }
        
        return $cleaned;
    }
    
    /**
     * Clean and validate NDVI data
     */
    public static function clean_ndvi_data($data) {
        $cleaned = [];
        
        foreach ($data as $record) {
            // NDVI should be between -1 and 1, but typically 0 to 1 for vegetation
            if (isset($record['ndvi_value']) && ($record['ndvi_value'] < -1 || $record['ndvi_value'] > 1)) {
                $record['ndvi_value'] = null;
            }
            
            if (isset($record['evi_value']) && ($record['evi_value'] < -1 || $record['evi_value'] > 1)) {
                $record['evi_value'] = null;
            }
            
            $cleaned[] = $record;
        }
        
        return $cleaned;
    }
    
    /**
     * Merge weather and NDVI data
     */
    public static function merge_data($weather_data, $ndvi_data) {
        $merged = [];
        
        // Create a lookup array for NDVI data by date
        $ndvi_lookup = [];
        foreach ($ndvi_data as $ndvi) {
            $ndvi_lookup[$ndvi['date_recorded']] = $ndvi;
        }
        
        foreach ($weather_data as $weather) {
            $date = $weather['date_recorded'];
            $record = array_merge($weather, [
                'ndvi_value' => null,
                'evi_value' => null,
                'flowering_index' => null,
            ]);
            
            // Find closest NDVI date (within 16 days)
            $closest_ndvi = self::find_closest_ndvi($date, $ndvi_lookup);
            if ($closest_ndvi) {
                $record['ndvi_value'] = $closest_ndvi['ndvi_value'];
                $record['evi_value'] = $closest_ndvi['evi_value'];
                $record['flowering_index'] = $closest_ndvi['flowering_index'];
            }
            
            $merged[] = $record;
        }
        
        return $merged;
    }
    
    /**
     * Find closest NDVI record to a given date
     */
    private static function find_closest_ndvi($target_date, $ndvi_lookup) {
        $target_timestamp = strtotime($target_date);
        $closest = null;
        $min_diff = PHP_INT_MAX;
        
        foreach ($ndvi_lookup as $date => $ndvi) {
            $diff = abs($target_timestamp - strtotime($date));
            
            // Only consider NDVI within 16 days
            if ($diff < 16 * 86400 && $diff < $min_diff) {
                $min_diff = $diff;
                $closest = $ndvi;
            }
        }
        
        return $closest;
    }
    
    /**
     * Handle missing data using interpolation
     */
    public static function interpolate_missing_data($data, $field) {
        $interpolated = $data;
        
        for ($i = 0; $i < count($interpolated); $i++) {
            if ($interpolated[$i][$field] === null || $interpolated[$i][$field] === '') {
                // Find previous and next non-null values
                $prev = self::find_previous_value($interpolated, $i, $field);
                $next = self::find_next_value($interpolated, $i, $field);
                
                if ($prev !== null && $next !== null) {
                    // Linear interpolation
                    $interpolated[$i][$field] = ($prev + $next) / 2;
                } elseif ($prev !== null) {
                    $interpolated[$i][$field] = $prev;
                } elseif ($next !== null) {
                    $interpolated[$i][$field] = $next;
                }
            }
        }
        
        return $interpolated;
    }
    
    /**
     * Find previous non-null value
     */
    private static function find_previous_value($data, $index, $field) {
        for ($i = $index - 1; $i >= 0; $i--) {
            if (isset($data[$i][$field]) && $data[$i][$field] !== null) {
                return $data[$i][$field];
            }
        }
        return null;
    }
    
    /**
     * Find next non-null value
     */
    private static function find_next_value($data, $index, $field) {
        for ($i = $index + 1; $i < count($data); $i++) {
            if (isset($data[$i][$field]) && $data[$i][$field] !== null) {
                return $data[$i][$field];
            }
        }
        return null;
    }
    
    /**
     * Generate feature engineering
     */
    public static function engineer_features($data) {
        $engineered = [];
        
        foreach ($data as $i => $record) {
            $features = $record;
            
            // Temperature range
            if (isset($record['temperature_max']) && isset($record['temperature_min'])) {
                $features['temperature_range'] = $record['temperature_max'] - $record['temperature_min'];
            }
            
            // Growing degree days (base 10°C for bees)
            if (isset($record['temperature_avg'])) {
                $features['growing_degree_days'] = max(0, $record['temperature_avg'] - 10);
            }
            
            // Vegetation health score
            if (isset($record['ndvi_value'])) {
                $features['vegetation_health'] = $record['ndvi_value'] * 100;
            }
            
            // Optimal foraging conditions (temperature 20-35°C, low rain, high NDVI)
            $optimal_score = 0;
            if (isset($record['temperature_avg']) && $record['temperature_avg'] >= 20 && $record['temperature_avg'] <= 35) {
                $optimal_score += 0.3;
            }
            if (isset($record['precipitation']) && $record['precipitation'] < 5) {
                $optimal_score += 0.3;
            }
            if (isset($record['ndvi_value']) && $record['ndvi_value'] > 0.5) {
                $optimal_score += 0.4;
            }
            $features['foraging_score'] = $optimal_score;
            
            // Moving averages (7-day)
            if ($i >= 6) {
                $temp_sum = 0;
                $precip_sum = 0;
                $count = 0;
                
                for ($j = $i - 6; $j <= $i; $j++) {
                    if (isset($data[$j]['temperature_avg'])) {
                        $temp_sum += $data[$j]['temperature_avg'];
                        $count++;
                    }
                    if (isset($data[$j]['precipitation'])) {
                        $precip_sum += $data[$j]['precipitation'];
                    }
                }
                
                if ($count > 0) {
                    $features['temp_7day_avg'] = $temp_sum / $count;
                    $features['precip_7day_sum'] = $precip_sum;
                }
            }
            
            $engineered[] = $features;
        }
        
        return $engineered;
    }
    
    /**
     * Export data to CSV for analysis
     */
    public static function export_to_csv($hive_id = null) {
        $data = BeeUnity_DB::get_merged_training_data($hive_id);
        
        if (empty($data)) {
            return false;
        }
        
        $upload_dir = wp_upload_dir();
        $filename = 'beeunity_data_' . ($hive_id ?: 'all') . '_' . date('Y-m-d') . '.csv';
        $filepath = $upload_dir['basedir'] . '/beeunity/exports/' . $filename;
        
        $fp = fopen($filepath, 'w');
        
        // Write headers
        fputcsv($fp, array_keys($data[0]));
        
        // Write data
        foreach ($data as $row) {
            fputcsv($fp, $row);
        }
        
        fclose($fp);
        
        return $upload_dir['baseurl'] . '/beeunity/exports/' . $filename;
    }
}

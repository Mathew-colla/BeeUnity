<?php
/**
 * Database operations handler
 */

class BeeUnity_DB {
    
    /**
     * Insert weather data
     */
    public static function insert_weather_data($hive_id, $date, $data) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'beeunity_weather_data';
        
        return $wpdb->insert($table, [
            'hive_id' => $hive_id,
            'date_recorded' => $date,
            'temperature_max' => $data['temperature_max'],
            'temperature_min' => $data['temperature_min'],
            'temperature_avg' => $data['temperature_avg'],
            'precipitation' => $data['precipitation'],
            'humidity' => $data['humidity'],
            'wind_speed' => $data['wind_speed'],
            'solar_radiation' => isset($data['solar_radiation']) ? $data['solar_radiation'] : null,
        ]);
    }
    
    /**
     * Insert NDVI data
     */
    public static function insert_ndvi_data($hive_id, $date, $data) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'beeunity_ndvi_data';
        
        return $wpdb->insert($table, [
            'hive_id' => $hive_id,
            'date_recorded' => $date,
            'ndvi_value' => $data['ndvi'],
            'evi_value' => isset($data['evi']) ? $data['evi'] : null,
            'flowering_index' => isset($data['flowering_index']) ? $data['flowering_index'] : null,
        ]);
    }
    
    /**
     * Get hive data for a specific period
     */
    public static function get_hive_data($hive_id, $start_date, $end_date) {
        global $wpdb;
        
        $weather_table = $wpdb->prefix . 'beeunity_weather_data';
        $ndvi_table = $wpdb->prefix . 'beeunity_ndvi_data';
        $obs_table = $wpdb->prefix . 'beeunity_hive_observations';
        
        $weather_data = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $weather_table 
            WHERE hive_id = %d 
            AND date_recorded BETWEEN %s AND %s 
            ORDER BY date_recorded ASC
        ", $hive_id, $start_date, $end_date), ARRAY_A);
        
        $ndvi_data = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $ndvi_table 
            WHERE hive_id = %d 
            AND date_recorded BETWEEN %s AND %s 
            ORDER BY date_recorded ASC
        ", $hive_id, $start_date, $end_date), ARRAY_A);
        
        $observations = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $obs_table 
            WHERE hive_id = %d 
            AND DATE(observation_date) BETWEEN %s AND %s 
            ORDER BY observation_date ASC
        ", $hive_id, $start_date, $end_date), ARRAY_A);
        
        return [
            'weather' => $weather_data,
            'ndvi' => $ndvi_data,
            'observations' => $observations,
        ];
    }
    
    /**
     * Save prediction
     */
    public static function save_prediction($hive_id, $date, $type, $value, $confidence, $model_version) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'beeunity_predictions';
        
        return $wpdb->insert($table, [
            'hive_id' => $hive_id,
            'prediction_date' => $date,
            'prediction_type' => $type,
            'prediction_value' => $value,
            'confidence_score' => $confidence,
            'model_version' => $model_version,
        ]);
    }
    
    /**
     * Get predictions
     */
    public static function get_predictions($hive_id, $type = null, $start_date = null, $end_date = null) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'beeunity_predictions';
        
        $where = ['hive_id = %d'];
        $params = [$hive_id];
        
        if ($type) {
            $where[] = 'prediction_type = %s';
            $params[] = $type;
        }
        
        if ($start_date && $end_date) {
            $where[] = 'prediction_date BETWEEN %s AND %s';
            $params[] = $start_date;
            $params[] = $end_date;
        }
        
        $where_clause = implode(' AND ', $where);
        
        return $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $table 
            WHERE $where_clause 
            ORDER BY prediction_date DESC
        ", ...$params), ARRAY_A);
    }
    
    /**
     * Insert hive observation
     */
    public static function insert_observation($data) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'beeunity_hive_observations';
        
        return $wpdb->insert($table, $data);
    }
    
    /**
     * Get merged data for ML training
     */
    public static function get_merged_training_data($hive_id = null) {
        global $wpdb;
        
        $weather_table = $wpdb->prefix . 'beeunity_weather_data';
        $ndvi_table = $wpdb->prefix . 'beeunity_ndvi_data';
        $obs_table = $wpdb->prefix . 'beeunity_hive_observations';
        
        $hive_condition = $hive_id ? $wpdb->prepare('AND w.hive_id = %d', $hive_id) : '';
        
        $query = "
            SELECT 
                w.hive_id,
                w.date_recorded,
                w.temperature_max,
                w.temperature_min,
                w.temperature_avg,
                w.precipitation,
                w.humidity,
                w.wind_speed,
                w.solar_radiation,
                n.ndvi_value,
                n.evi_value,
                n.flowering_index,
                o.colonization_status,
                o.bee_population,
                o.honey_yield,
                o.disease_detected,
                o.pest_detected
            FROM $weather_table w
            LEFT JOIN $ndvi_table n ON w.hive_id = n.hive_id AND w.date_recorded = n.date_recorded
            LEFT JOIN $obs_table o ON w.hive_id = o.hive_id AND DATE(o.observation_date) = w.date_recorded
            WHERE 1=1 $hive_condition
            ORDER BY w.hive_id, w.date_recorded
        ";
        
        return $wpdb->get_results($query, ARRAY_A);
    }
}

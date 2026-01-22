<?php
/**
 * Class Dashboard
 * Handles BeeUnity dashboard functionality
 */

class BeeUnity_Dashboard {
    
    /**
     * Get dashboard statistics
     */
    public static function get_stats() {
        global $wpdb;
        
        $stats = [];
        
        // Total hives
        $stats['total_hives'] = count(BEEUNITY_HIVES);
        
        // Total weather records
        $weather_table = $wpdb->prefix . 'beeunity_weather_data';
        $stats['weather_records'] = $wpdb->get_var("SELECT COUNT(*) FROM $weather_table");
        
        // Total NDVI records
        $ndvi_table = $wpdb->prefix . 'beeunity_ndvi_data';
        $stats['ndvi_records'] = $wpdb->get_var("SELECT COUNT(*) FROM $ndvi_table");
        
        // Total predictions
        $predictions_table = $wpdb->prefix . 'beeunity_predictions';
        $stats['total_predictions'] = $wpdb->get_var("SELECT COUNT(*) FROM $predictions_table");
        
        // Active marketplace listings
        $marketplace_table = $wpdb->prefix . 'beeunity_marketplace';
        $stats['active_listings'] = $wpdb->get_var("SELECT COUNT(*) FROM $marketplace_table WHERE status = 'available'");
        
        // Last sync time
        $stats['last_sync'] = get_option('beeunity_last_sync', 'Never');
        
        // High risk alerts
        $stats['high_risk_alerts'] = self::count_high_risk_alerts();
        
        return $stats;
    }
    
    /**
     * Count high risk disease/pest alerts
     */
    private static function count_high_risk_alerts() {
        $count = 0;
        $hives = BEEUNITY_HIVES;
        
        foreach ($hives as $hive_id => $hive) {
            $detector = new BeeUnity_Disease_Detector();
            $result = $detector->detect_risks($hive_id);
            
            if ($result['success']) {
                foreach ($result['risks'] as $risk) {
                    if ($risk['risk_level'] > 0.7) {
                        $count++;
                    }
                }
            }
        }
        
        return $count;
    }
    
    /**
     * Get recent predictions
     */
    public static function get_recent_predictions($limit = 10) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'beeunity_predictions';
        
        return $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $table 
            ORDER BY created_at DESC 
            LIMIT %d
        ", $limit), ARRAY_A);
    }
    
    /**
     * Get hive health summary
     */
    public static function get_hive_health_summary() {
        $hives = BEEUNITY_HIVES;
        $summary = [];
        
        foreach ($hives as $hive_id => $hive) {
            $health = self::calculate_hive_health($hive_id);
            $summary[$hive_id] = [
                'name' => $hive['name'],
                'health_score' => $health['score'],
                'status' => $health['status'],
                'alerts' => $health['alerts'],
            ];
        }
        
        return $summary;
    }
    
    /**
     * Calculate hive health score
     */
    private static function calculate_hive_health($hive_id) {
        $score = 100;
        $alerts = [];
        
        // Check disease risks
        $detector = new BeeUnity_Disease_Detector();
        $risks = $detector->detect_risks($hive_id);
        
        if ($risks['success']) {
            foreach ($risks['risks'] as $risk) {
                if ($risk['risk_level'] > 0.7) {
                    $score -= 20;
                    $alerts[] = $risk['name'] . ' - High Risk';
                } elseif ($risk['risk_level'] > 0.4) {
                    $score -= 10;
                }
            }
        }
        
        // Check recent data availability
        $end_date = date('Y-m-d');
        $start_date = date('Y-m-d', strtotime('-7 days'));
        $data = BeeUnity_DB::get_hive_data($hive_id, $start_date, $end_date);
        
        if (empty($data['weather'])) {
            $score -= 15;
            $alerts[] = 'No recent weather data';
        }
        
        // Determine status
        if ($score >= 80) {
            $status = 'good';
        } elseif ($score >= 60) {
            $status = 'warning';
        } else {
            $status = 'danger';
        }
        
        return [
            'score' => max(0, $score),
            'status' => $status,
            'alerts' => $alerts,
        ];
    }
}

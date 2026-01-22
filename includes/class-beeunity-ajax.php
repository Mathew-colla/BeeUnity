<?php
/**
 * AJAX Handlers for BeeUnity
 */

class BeeUnity_Ajax {
    
    /**
     * Fetch predictions for a hive
     */
    public static function fetch_predictions() {
        check_ajax_referer('beeunity-admin-nonce', 'nonce');
        
        $hive_id = isset($_POST['hive_id']) ? intval($_POST['hive_id']) : 0;
        $prediction_type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : 'colonization';
        $days_ahead = isset($_POST['days']) ? intval($_POST['days']) : 30;
        
        if (!$hive_id) {
            wp_send_json_error(['message' => 'Invalid hive ID']);
        }
        
        try {
            switch ($prediction_type) {
                case 'colonization':
                    $predictor = new BeeUnity_Colonization_Predictor();
                    $result = $predictor->predict($hive_id, $days_ahead);
                    break;
                    
                case 'yield':
                    $optimizer = new BeeUnity_Yield_Optimizer();
                    $result = $optimizer->predict_yield($hive_id);
                    break;
                    
                default:
                    wp_send_json_error(['message' => 'Invalid prediction type']);
            }
            
            if ($result['success']) {
                wp_send_json_success($result);
            } else {
                wp_send_json_error($result);
            }
            
        } catch (Exception $e) {
            wp_send_json_error(['message' => $e->getMessage()]);
        }
    }
    
    /**
     * Detect diseases and pests
     */
    public static function detect_diseases() {
        check_ajax_referer('beeunity-admin-nonce', 'nonce');
        
        $hive_id = isset($_POST['hive_id']) ? intval($_POST['hive_id']) : 0;
        
        if (!$hive_id) {
            wp_send_json_error(['message' => 'Invalid hive ID']);
        }
        
        try {
            $detector = new BeeUnity_Disease_Detector();
            $result = $detector->detect_risks($hive_id);
            
            wp_send_json_success($result);
            
        } catch (Exception $e) {
            wp_send_json_error(['message' => $e->getMessage()]);
        }
    }
    
    /**
     * Get hive data for visualization
     */
    public static function get_hive_data() {
        check_ajax_referer('beeunity-admin-nonce', 'nonce');
        
        $hive_id = isset($_POST['hive_id']) ? intval($_POST['hive_id']) : 0;
        $start_date = isset($_POST['start_date']) ? sanitize_text_field($_POST['start_date']) : date('Y-m-d', strtotime('-90 days'));
        $end_date = isset($_POST['end_date']) ? sanitize_text_field($_POST['end_date']) : date('Y-m-d');
        
        if (!$hive_id) {
            wp_send_json_error(['message' => 'Invalid hive ID']);
        }
        
        try {
            $data = BeeUnity_DB::get_hive_data($hive_id, $start_date, $end_date);
            $predictions = BeeUnity_DB::get_predictions($hive_id, null, $start_date, $end_date);
            
            wp_send_json_success([
                'hive_data' => $data,
                'predictions' => $predictions,
                'hive_info' => BEEUNITY_HIVES[$hive_id],
            ]);
            
        } catch (Exception $e) {
            wp_send_json_error(['message' => $e->getMessage()]);
        }
    }
    
    /**
     * Sync data from APIs
     */
    public static function sync_data() {
        check_ajax_referer('beeunity-admin-nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Insufficient permissions']);
        }
        
        try {
            // Sync weather data
            $weather_api = new BeeUnity_OpenMeteo_API();
            $weather_results = $weather_api->sync_all_hives();
            
            // Sync NDVI data
            $gee_api = new BeeUnity_GEE_API();
            $ndvi_results = $gee_api->sync_all_hives();
            
            update_option('beeunity_last_sync', current_time('mysql'));
            
            wp_send_json_success([
                'message' => 'Data synced successfully',
                'weather' => $weather_results,
                'ndvi' => $ndvi_results,
            ]);
            
        } catch (Exception $e) {
            wp_send_json_error(['message' => $e->getMessage()]);
        }
    }

    /**
     * Get AI-optimized beekeeping points using real NDVI and weather records
     */
    public static function get_optimal_points() {
        check_ajax_referer('beeunity-admin-nonce', 'nonce');

        global $wpdb;

        $weather_table = $wpdb->prefix . 'beeunity_weather_data';
        $ndvi_table = $wpdb->prefix . 'beeunity_ndvi_data';
        $points = [];
        $towns = self::get_makueni_towns();
        $index = 1;

        foreach (BEEUNITY_HIVES as $hive_id => $hive) {
            $weather = $wpdb->get_row($wpdb->prepare("
                SELECT * FROM $weather_table
                WHERE hive_id = %d
                ORDER BY date_recorded DESC
                LIMIT 1
            ", $hive_id), ARRAY_A);

            $ndvi = $wpdb->get_row($wpdb->prepare("
                SELECT * FROM $ndvi_table
                WHERE hive_id = %d
                ORDER BY date_recorded DESC
                LIMIT 1
            ", $hive_id), ARRAY_A);

            if (!$weather || !$ndvi) {
                continue;
            }

            $temp_avg = $weather['temperature_avg'];
            if ($temp_avg === null && $weather['temperature_max'] !== null && $weather['temperature_min'] !== null) {
                $temp_avg = ($weather['temperature_max'] + $weather['temperature_min']) / 2;
            }

            $ndvi_value = (float) $ndvi['ndvi_value'];
            $temp_value = $temp_avg !== null ? (float) $temp_avg : 0.0;
            $wind_value = (float) $weather['wind_speed'];
            $rain_value = (float) $weather['precipitation'];
            $humidity_value = (float) $weather['humidity'];

            $score = self::calculate_site_score($ndvi_value, $temp_value, $wind_value, $rain_value, $humidity_value);
            $color = $score >= 85 ? '#16a34a' : ($score >= 72 ? '#f59e0b' : '#ef4444');
            $nearest = self::closest_towns($hive['lat'], $hive['lon'], $towns);
            $name = $nearest[0]['name'] . ' - ' . $nearest[1]['name'] . ' Corridor';

            $points[] = [
                'id' => 'C' . $index,
                'name' => $name,
                'lat' => (float) $hive['lat'],
                'lon' => (float) $hive['lon'],
                'score' => $score,
                'ndvi' => round($ndvi_value, 2),
                'ndvi_date' => $ndvi['date_recorded'],
                'temp' => round($temp_value, 1),
                'wind' => round($wind_value, 1),
                'humidity' => round($humidity_value, 0),
                'rain' => round($rain_value, 1),
                'weather_date' => $weather['date_recorded'],
                'color' => $color,
            ];
            $index++;
        }

        wp_send_json_success(['points' => $points]);
    }

    private static function calculate_site_score($ndvi, $temp, $wind, $rain, $humidity) {
        $score = 50;
        $score += max(0, min(1, $ndvi)) * 40;
        $score += ($temp >= 24 && $temp <= 32) ? 8 : 0;
        $score -= ($wind > 18) ? 6 : 0;
        $score -= ($rain > 5) ? 6 : 0;
        $score += ($humidity >= 45 && $humidity <= 75) ? 4 : 0;

        return (int) max(0, min(100, round($score)));
    }

    private static function closest_towns($lat, $lon, $towns) {
        $distances = [];
        foreach ($towns as $town) {
            $distances[] = [
                'name' => $town['name'],
                'distance' => self::distance_km($lat, $lon, $town['lat'], $town['lon']),
            ];
        }

        usort($distances, function($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        return array_slice($distances, 0, 2);
    }

    private static function distance_km($lat1, $lon1, $lat2, $lon2) {
        $earth_radius = 6371;
        $d_lat = deg2rad($lat2 - $lat1);
        $d_lon = deg2rad($lon2 - $lon1);
        $a = sin($d_lat / 2) * sin($d_lat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($d_lon / 2) * sin($d_lon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earth_radius * $c;
    }

    private static function get_makueni_towns() {
        return [
            ['name' => 'Kasikeu', 'lat' => -1.94806, 'lon' => 37.38500],
            ['name' => 'Wote', 'lat' => -1.7808, 'lon' => 37.6288],
            ['name' => 'Kaiti', 'lat' => -1.75723, 'lon' => 37.70184],
            ['name' => 'Kilungu', 'lat' => -1.80, 'lon' => 37.3667],
            ['name' => 'Mbooni', 'lat' => -1.6666, 'lon' => 37.45],
            ['name' => 'Kathonzweni', 'lat' => -1.91375, 'lon' => 37.73188],
            ['name' => 'Kibwezi', 'lat' => -2.40935, 'lon' => 37.96631],
            ['name' => 'Kiatine', 'lat' => -1.773918, 'lon' => 37.591284],
        ];
    }
}

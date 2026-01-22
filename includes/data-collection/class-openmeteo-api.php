<?php
/**
 * Open-Meteo API Handler
 * Fetches weather data from Open-Meteo API (free, no API key required)
 */

class BeeUnity_OpenMeteo_API {
    
    private $base_url = 'https://archive-api.open-meteo.com/v1/archive';
    
    /**
     * Fetch weather data for a specific location and date range
     */
    public function fetch_weather_data($latitude, $longitude, $start_date, $end_date) {
        $params = [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'daily' => 'temperature_2m_max,temperature_2m_min,temperature_2m_mean,precipitation_sum,relative_humidity_2m_mean,windspeed_10m_max,shortwave_radiation_sum',
            'timezone' => 'Africa/Nairobi'
        ];
        
        $url = $this->base_url . '?' . http_build_query($params);
        
        $response = wp_remote_get($url, [
            'timeout' => 30,
        ]);
        
        if (is_wp_error($response)) {
            error_log('BeeUnity OpenMeteo Error: ' . $response->get_error_message());
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['daily'])) {
            return $this->process_weather_data($data['daily']);
        }
        
        return false;
    }
    
    /**
     * Process weather data into our format
     */
    private function process_weather_data($daily_data) {
        $processed = [];
        
        $dates = $daily_data['time'];
        $count = count($dates);
        
        for ($i = 0; $i < $count; $i++) {
            $processed[] = [
                'date' => $dates[$i],
                'temperature_max' => $daily_data['temperature_2m_max'][$i] ?? null,
                'temperature_min' => $daily_data['temperature_2m_min'][$i] ?? null,
                'temperature_avg' => $daily_data['temperature_2m_mean'][$i] ?? null,
                'precipitation' => $daily_data['precipitation_sum'][$i] ?? null,
                'humidity' => $daily_data['relative_humidity_2m_mean'][$i] ?? null,
                'wind_speed' => $daily_data['windspeed_10m_max'][$i] ?? null,
                'solar_radiation' => $daily_data['shortwave_radiation_sum'][$i] ?? null,
            ];
        }
        
        return $processed;
    }
    
    /**
     * Fetch and store weather data for all hives
     */
    public function sync_all_hives($start_date = null, $end_date = null) {
        $start_date = $start_date ?: BEEUNITY_DATA_START_DATE;
        $end_date = $end_date ?: BEEUNITY_DATA_END_DATE;
        
        $hives = BEEUNITY_HIVES;
        $results = [];
        
        foreach ($hives as $hive_id => $hive) {
            $weather_data = $this->fetch_weather_data(
                $hive['lat'],
                $hive['lon'],
                $start_date,
                $end_date
            );
            
            if ($weather_data) {
                $stored = 0;
                foreach ($weather_data as $day_data) {
                    $inserted = BeeUnity_DB::insert_weather_data(
                        $hive_id,
                        $day_data['date'],
                        $day_data
                    );
                    if ($inserted) {
                        $stored++;
                    }
                }
                $results[$hive_id] = [
                    'success' => true,
                    'records' => $stored,
                ];
            } else {
                $results[$hive_id] = [
                    'success' => false,
                    'error' => 'Failed to fetch data',
                ];
            }
            
            // Small delay to avoid rate limiting
            usleep(500000); // 0.5 seconds
        }
        
        return $results;
    }
    
    /**
     * Fetch latest weather (real-time forecast API)
     */
    public function fetch_current_weather($latitude, $longitude) {
        $url = 'https://api.open-meteo.com/v1/forecast';
        
        $params = [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'current' => 'temperature_2m,relative_humidity_2m,precipitation,windspeed_10m',
            'timezone' => 'Africa/Nairobi'
        ];
        
        $url .= '?' . http_build_query($params);
        
        $response = wp_remote_get($url, ['timeout' => 15]);
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        return $data['current'] ?? false;
    }
}

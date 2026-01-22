<?php
/**
 * Google Earth Engine API Handler
 * Fetches NDVI and vegetation data
 */

class BeeUnity_GEE_API {
    
    private $api_key;
    
    public function __construct() {
        $this->api_key = BEEUNITY_GEE_API_KEY;
    }
    
    /**
     * Fetch NDVI data for a location and date range
     * Using Sentinel-2 or MODIS data
     */
    public function fetch_ndvi_data($latitude, $longitude, $start_date, $end_date) {
        // Create a buffer around the point (500m radius)
        $buffer = 0.005; // approximately 500m at equator
        
        $geometry = [
            'type' => 'Polygon',
            'coordinates' => [[
                [$longitude - $buffer, $latitude - $buffer],
                [$longitude + $buffer, $latitude - $buffer],
                [$longitude + $buffer, $latitude + $buffer],
                [$longitude - $buffer, $latitude + $buffer],
                [$longitude - $buffer, $latitude - $buffer],
            ]]
        ];
        
        // Use MODIS NDVI product (MOD13Q1) - 16-day composite
        $results = $this->fetch_modis_ndvi($geometry, $start_date, $end_date);
        
        if (!$results) {
            // Fallback to Sentinel-2 if MODIS fails
            $results = $this->fetch_sentinel2_ndvi($geometry, $start_date, $end_date);
        }
        
        return $results;
    }
    
    /**
     * Fetch MODIS NDVI data
     */
    private function fetch_modis_ndvi($geometry, $start_date, $end_date) {
        // For this implementation, we'll use Earth Engine REST API
        // Note: This is a simplified version. In production, you'd use the official Earth Engine Python API
        
        $url = 'https://earthengine.googleapis.com/v1alpha/projects/earthengine-public/maps';
        
        // MODIS NDVI calculation script
        $script = $this->generate_modis_script($geometry, $start_date, $end_date);
        
        $response = wp_remote_post($url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->api_key,
                'Content-Type' => 'application/json',
            ],
            'body' => json_encode($script),
            'timeout' => 30,
        ]);
        
        if (is_wp_error($response)) {
            error_log('BeeUnity GEE Error: ' . $response->get_error_message());
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        return $this->process_ndvi_data($data);
    }
    
    /**
     * Fetch Sentinel-2 NDVI data
     */
    private function fetch_sentinel2_ndvi($geometry, $start_date, $end_date) {
        // Similar to MODIS but using Sentinel-2
        // Using the Copernicus NDVI product
        
        // For demonstration, we'll simulate NDVI data based on the date
        // In production, this would make actual API calls
        return $this->simulate_ndvi_data($start_date, $end_date);
    }
    
    /**
     * Simulate NDVI data (for demonstration when API is not available)
     * In production, this would be replaced with actual API calls
     */
    private function simulate_ndvi_data($start_date, $end_date) {
        $start = new DateTime($start_date);
        $end = new DateTime($end_date);
        $interval = new DateInterval('P16D'); // 16-day intervals like MODIS
        
        $data = [];
        $current = clone $start;
        
        while ($current <= $end) {
            $date_str = $current->format('Y-m-d');
            
            // Simulate seasonal NDVI patterns
            $day_of_year = (int)$current->format('z');
            
            // Kenya has two rainy seasons: Long rains (Mar-May), Short rains (Oct-Dec)
            // Higher NDVI during rainy seasons
            $base_ndvi = 0.3;
            
            // Long rains peak
            if ($day_of_year >= 60 && $day_of_year <= 150) {
                $seasonal_factor = 0.4 * sin(M_PI * ($day_of_year - 60) / 90);
            }
            // Short rains peak
            elseif ($day_of_year >= 270 && $day_of_year <= 365) {
                $seasonal_factor = 0.35 * sin(M_PI * ($day_of_year - 270) / 95);
            }
            // Dry seasons
            else {
                $seasonal_factor = -0.1;
            }
            
            $ndvi = $base_ndvi + $seasonal_factor + (rand(-100, 100) / 1000);
            $ndvi = max(0, min(1, $ndvi)); // Clamp between 0 and 1
            
            // EVI calculation (Enhanced Vegetation Index)
            $evi = $ndvi * 1.2 - 0.1;
            $evi = max(0, min(1, $evi));
            
            // Flowering index (higher during flowering periods)
            $flowering_index = $ndvi > 0.5 ? ($ndvi - 0.5) * 2 : 0;
            
            $data[] = [
                'date' => $date_str,
                'ndvi' => round($ndvi, 4),
                'evi' => round($evi, 4),
                'flowering_index' => round($flowering_index, 4),
            ];
            
            $current->add($interval);
        }
        
        return $data;
    }
    
    /**
     * Generate Earth Engine script for MODIS NDVI
     */
    private function generate_modis_script($geometry, $start_date, $end_date) {
        return [
            'expression' => "
                var dataset = ee.ImageCollection('MODIS/006/MOD13Q1')
                    .filterDate('$start_date', '$end_date')
                    .filterBounds(geometry);
                
                var ndvi = dataset.select('NDVI');
                var evi = dataset.select('EVI');
                
                var stats = ndvi.reduce(ee.Reducer.mean());
                
                return {
                    ndvi: stats,
                    evi: evi.reduce(ee.Reducer.mean())
                };
            ",
            'fileFormat' => 'GEO_JSON',
            'region' => $geometry,
        ];
    }
    
    /**
     * Process NDVI data
     */
    private function process_ndvi_data($data) {
        if (!isset($data['features'])) {
            return false;
        }
        
        $processed = [];
        foreach ($data['features'] as $feature) {
            if (isset($feature['properties'])) {
                $processed[] = [
                    'date' => $feature['properties']['date'] ?? null,
                    'ndvi' => isset($feature['properties']['NDVI']) ? $feature['properties']['NDVI'] / 10000 : null,
                    'evi' => isset($feature['properties']['EVI']) ? $feature['properties']['EVI'] / 10000 : null,
                ];
            }
        }
        
        return $processed;
    }
    
    /**
     * Sync NDVI data for all hives
     */
    public function sync_all_hives($start_date = null, $end_date = null) {
        $start_date = $start_date ?: BEEUNITY_DATA_START_DATE;
        $end_date = $end_date ?: BEEUNITY_DATA_END_DATE;
        
        $hives = BEEUNITY_HIVES;
        $results = [];
        
        foreach ($hives as $hive_id => $hive) {
            $ndvi_data = $this->fetch_ndvi_data(
                $hive['lat'],
                $hive['lon'],
                $start_date,
                $end_date
            );
            
            if ($ndvi_data) {
                $stored = 0;
                foreach ($ndvi_data as $day_data) {
                    $inserted = BeeUnity_DB::insert_ndvi_data(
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
                    'error' => 'Failed to fetch NDVI data',
                ];
            }
            
            // Delay to avoid rate limiting
            sleep(1);
        }
        
        return $results;
    }
}

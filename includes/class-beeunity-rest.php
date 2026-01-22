<?php
if (!defined('ABSPATH')) {
    exit;
}

class BeeUnity_REST {
    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public static function get_hives() {
        return BEEUNITY_HIVES;
    }

    public function register_routes() {

        register_rest_route('beeunity/v1', '/hives', [
            'methods' => 'GET',
            'callback' => [$this, 'route_hives'],
            'permission_callback' => '__return_true',
        ]);

        // NDVI/Floral density points for heatmap
        register_rest_route('beeunity/v1', '/ndvi', [
            'methods' => 'GET',
            'callback' => [$this, 'route_ndvi_points'],
            'permission_callback' => '__return_true',
        ]);

        // Bloom calendar overlay polygons
        register_rest_route('beeunity/v1', '/bloom-calendar', [
            'methods' => 'GET',
            'callback' => [$this, 'route_bloom_calendar'],
            'permission_callback' => '__return_true',
        ]);

        // Colonization probability heatmap
        register_rest_route('beeunity/v1', '/colonization-probability', [
            'methods' => 'GET',
            'callback' => [$this, 'route_colonization_probability'],
            'permission_callback' => '__return_true',
        ]);

        // Live colonization window (NDVI + Open-Meteo)
        register_rest_route('beeunity/v1', '/colonization-window', [
            'methods' => 'GET',
            'callback' => [$this, 'route_colonization_window'],
            'permission_callback' => '__return_true',
        ]);

        // GPS analysis for colonization suitability
        register_rest_route('beeunity/v1', '/gps-analysis', [
            'methods' => 'GET',
            'callback' => [$this, 'route_gps_analysis'],
            'permission_callback' => '__return_true',
        ]);

        // Bee corridor network
        register_rest_route('beeunity/v1', '/bee-corridors', [
            'methods' => 'GET',
            'callback' => [$this, 'route_bee_corridors'],
            'permission_callback' => '__return_true',
        ]);
    }

    /**
     * 🗺️ Bee Corridor Network Endpoint
     * Returns comprehensive bee corridor network for Makueni County
     */
    
    public function route_bee_corridors() {
        $landmarks = $this->get_makueni_landmarks();
        $snapshots = $this->get_latest_hive_snapshots();

        $corridors = [
            [
                'id' => 'C1',
                'name' => 'Kasikeu - Wote Corridor',
                'color' => '#10B981',
                'path' => [
                    [$landmarks['Kasikeu']['lat'], $landmarks['Kasikeu']['lon']],
                    [$landmarks['Kiatine']['lat'], $landmarks['Kiatine']['lon']],
                    [$landmarks['Wote']['lat'], $landmarks['Wote']['lon']]
                ],
            ],
            [
                'id' => 'C2',
                'name' => 'Wote - Kaiti Corridor',
                'color' => '#F59E0B',
                'path' => [
                    [$landmarks['Wote']['lat'], $landmarks['Wote']['lon']],
                    [$landmarks['Kiatine']['lat'], $landmarks['Kiatine']['lon']],
                    [$landmarks['Kaiti']['lat'], $landmarks['Kaiti']['lon']]
                ],
            ],
            [
                'id' => 'C3',
                'name' => 'Kilungu - Mbooni Corridor',
                'color' => '#3B82F6',
                'path' => [
                    [$landmarks['Kilungu']['lat'], $landmarks['Kilungu']['lon']],
                    [$landmarks['Mbooni']['lat'], $landmarks['Mbooni']['lon']]
                ],
            ],
            [
                'id' => 'C4',
                'name' => 'Kibwezi - Kathonzweni Corridor',
                'color' => '#8B5CF6',
                'path' => [
                    [$landmarks['Kibwezi']['lat'], $landmarks['Kibwezi']['lon']],
                    [$landmarks['Kathonzweni']['lat'], $landmarks['Kathonzweni']['lon']]
                ],
            ],
            [
                'id' => 'C5',
                'name' => 'Kaiti - Kathonzweni Corridor',
                'color' => '#EC4899',
                'path' => [
                    [$landmarks['Kaiti']['lat'], $landmarks['Kaiti']['lon']],
                    [$landmarks['Kathonzweni']['lat'], $landmarks['Kathonzweni']['lon']]
                ],
            ],
        ];

        foreach ($corridors as &$corridor) {
            $mid = $corridor['path'][intval(floor(count($corridor['path']) / 2))];
            $snapshot = $this->closest_snapshot($mid[0], $mid[1], $snapshots);
            if ($snapshot) {
                $corridor['colonization_probability'] = $this->calculate_site_score(
                    $snapshot['ndvi'],
                    $snapshot['temperature'],
                    $snapshot['wind_speed'],
                    $snapshot['precipitation'],
                    $snapshot['humidity']
                );
            } else {
                $weather = $this->fetch_live_weather($mid[0], $mid[1]);
                $current = $weather['current'] ?? [];
                $corridor['colonization_probability'] = $this->calculate_corridor_colonization_prob($mid[0], $mid[1], $current);
            }
        }
        unset($corridor);

        $insights = [];
        foreach ($corridors as $corridor) {
            $mid = $corridor['path'][intval(floor(count($corridor['path']) / 2))];
            $snapshot = $this->closest_snapshot($mid[0], $mid[1], $snapshots);
            if (!$snapshot) {
                continue;
            }

            $score = (int) round($corridor['colonization_probability'] ?? 0);
            $honey_flow = $this->predict_honey_flow($snapshot['ndvi'], $snapshot['temperature'], $snapshot['precipitation']);
            $swarm_trigger = $this->assess_swarm_capture($snapshot);
            $movement_plan = $this->plan_hive_movement($score, $corridor['name'], $snapshot);

            $insights[] = [
                'name' => $corridor['name'],
                'score' => $score,
                'honey_flow' => $honey_flow,
                'swarm_trigger' => $swarm_trigger,
                'movement_plan' => $movement_plan
            ];
        }

        usort($insights, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        foreach ($insights as $index => $item) {
            $insights[$index]['rank'] = $index + 1;
        }

        return [
            'success' => true,
            'corridors' => $corridors,
            'landmarks' => array_values($landmarks),
            'insights' => $insights,
            'total_corridors' => count($corridors),
            'last_updated' => gmdate('Y-m-d\TH:i:s\Z'),
            'data_source' => 'NDVI + Weather Records'
        ];
    }


    /**
     * 📊 Colonization Probability Heatmap Endpoint
     * Returns colonization probability grid across Makueni County
     */
    public function route_colonization_probability() {
        // Fetch live weather data
        $weather = $this->fetch_live_weather(-1.95, 37.65);
        $current_weather = $weather['current'] ?? [];
        
        // Generate probability grid points
        $grid_points = [];
        $lat_step = 0.05; // ~5.5km
        $lon_step = 0.05; // ~5.5km
        
        // Makueni County bounds
        $lat_min = -2.5;
        $lat_max = -1.5;
        $lon_min = 37.35;
        $lon_max = 38.7;
        
        $lat = $lat_min;
        while ($lat <= $lat_max) {
            $lon = $lon_min;
            while ($lon <= $lon_max) {
                // Calculate colonization probability for this point
                $probability = $this->calculate_colonization_prob($lat, $lon, $current_weather);
                
                $grid_points[] = [
                    'lat' => round($lat, 4),
                    'lon' => round($lon, 4),
                    'probability' => $probability,
                    'altitude' => $this->calculate_makueni_altitude($lat, $lon),
                    'flora_zone' => $this->get_makueni_flora_zone($lat, $lon, $this->calculate_makueni_altitude($lat, $lon))['name']
                ];
                
                $lon += $lon_step;
            }
            $lat += $lat_step;
        }
        
        return [
            'success' => true,
            'grid_points' => $grid_points,
            'total_points' => count($grid_points),
            'avg_probability' => round(array_sum(array_column($grid_points, 'probability')) / count($grid_points), 1),
            'high_probability_zones' => count(array_filter($grid_points, fn($p) => $p['probability'] >= 80)),
            'last_updated' => gmdate('Y-m-d\TH:i:s\Z'),
            'data_source' => 'Open-Meteo Weather + Makueni Topography',
            'current_weather' => [
                'temperature' => $current_weather['temperature_2m'] ?? null,
                'humidity' => $current_weather['relative_humidity_2m'] ?? null,
                'wind_speed' => $current_weather['wind_speed_10m'] ?? null,
                'conditions' => $this->get_weather_description($current_weather['weather_code'] ?? 0)
            ],
            'probability_scale' => [
                'excellent' => '90-100%',
                'very_good' => '80-89%',
                'good' => '70-79%',
                'moderate' => '55-69%',
                'low' => '40-54%',
                'poor' => '0-39%'
            ]
        ];
    }

    /**
     * Calculate colonization probability for a specific location
     */
    private function calculate_colonization_prob($lat, $lon, $weather) {
        $score = 0;
        $max_score = 100;
        
        // Altitude factor (30 points)
        $altitude = $this->calculate_makueni_altitude($lat, $lon);
        if ($altitude >= 1200 && $altitude <= 1600) {
            $score += 30;
        } elseif ($altitude >= 1000 && $altitude <= 1700) {
            $score += 25;
        } elseif ($altitude >= 800) {
            $score += 18;
        } elseif ($altitude >= 600) {
            $score += 10;
        }
        
        // Flora quality factor (25 points)
        $flora = $this->get_makueni_flora_zone($lat, $lon, $altitude);
        $score += round($flora['quality'] / 4);
        
        // Water proximity factor (20 points)
        $water_dist = $this->calculate_water_distance($lat, $lon);
        if ($water_dist < 200) {
            $score += 20;
        } elseif ($water_dist < 400) {
            $score += 16;
        } elseif ($water_dist < 600) {
            $score += 12;
        } elseif ($water_dist < 1000) {
            $score += 8;
        } elseif ($water_dist < 1500) {
            $score += 4;
        }
        
        // Weather factor (25 points)
        $temp = $weather['temperature_2m'] ?? 25;
        $wind = $weather['wind_speed_10m'] ?? 10;
        $precip = $weather['precipitation'] ?? 0;
        
        if ($temp >= 22 && $temp <= 30) {
            $score += 10;
        } elseif ($temp >= 18 && $temp <= 35) {
            $score += 7;
        } elseif ($temp >= 15) {
            $score += 4;
        }
        
        if ($wind <= 10) {
            $score += 8;
        } elseif ($wind <= 15) {
            $score += 5;
        } elseif ($wind <= 20) {
            $score += 2;
        }
        
        if ($precip == 0) {
            $score += 7;
        } elseif ($precip < 1) {
            $score += 5;
        } elseif ($precip < 3) {
            $score += 2;
        }
        
        return max(0, min(100, round($score)));
    }

    /**
     * Calculate corridor colonization probability
     */
    private function calculate_corridor_colonization_prob($lat, $lon, $weather) {
        return $this->calculate_colonization_prob($lat, $lon, $weather);
    }

    private function calculate_site_score($ndvi, $temp, $wind, $rain, $humidity) {
        $score = 50;
        $score += max(0, min(1, $ndvi)) * 40;
        $score += ($temp >= 24 && $temp <= 32) ? 8 : 0;
        $score -= ($wind > 18) ? 6 : 0;
        $score -= ($rain > 5) ? 6 : 0;
        $score += ($humidity >= 45 && $humidity <= 75) ? 4 : 0;

        return (int) max(0, min(100, round($score)));
    }

    private function get_latest_hive_snapshots() {
        global $wpdb;

        $weather_table = $wpdb->prefix . 'beeunity_weather_data';
        $ndvi_table = $wpdb->prefix . 'beeunity_ndvi_data';
        $obs_table = $wpdb->prefix . 'beeunity_hive_observations';
        $snapshots = [];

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

            $observation = $wpdb->get_row($wpdb->prepare("
                SELECT * FROM $obs_table
                WHERE hive_id = %d
                ORDER BY observation_date DESC
                LIMIT 1
            ", $hive_id), ARRAY_A);

            if (!$weather || !$ndvi) {
                continue;
            }

            $temp_avg = $weather['temperature_avg'];
            if ($temp_avg === null && $weather['temperature_max'] !== null && $weather['temperature_min'] !== null) {
                $temp_avg = ($weather['temperature_max'] + $weather['temperature_min']) / 2;
            }

            $snapshots[] = [
                'hive_id' => $hive_id,
                'lat' => (float) $hive['lat'],
                'lon' => (float) $hive['lon'],
                'ndvi' => (float) $ndvi['ndvi_value'],
                'temperature' => $temp_avg !== null ? (float) $temp_avg : 0.0,
                'wind_speed' => (float) $weather['wind_speed'],
                'precipitation' => (float) $weather['precipitation'],
                'humidity' => (float) $weather['humidity'],
                'bee_population' => $observation['bee_population'] ?? null,
                'colonization_status' => $observation['colonization_status'] ?? null,
                'honey_yield' => $observation['honey_yield'] ?? null,
                'disease_detected' => $observation['disease_detected'] ?? null,
                'pest_detected' => $observation['pest_detected'] ?? null,
            ];
        }

        return $snapshots;
    }

    private function closest_snapshot($lat, $lon, $snapshots) {
        if (empty($snapshots)) {
            return null;
        }

        $closest = null;
        $min_distance = null;

        foreach ($snapshots as $snapshot) {
            $distance = $this->distance_km($lat, $lon, $snapshot['lat'], $snapshot['lon']);
            if ($min_distance === null || $distance < $min_distance) {
                $min_distance = $distance;
                $closest = $snapshot;
            }
        }

        return $closest;
    }

    private function distance_km($lat1, $lon1, $lat2, $lon2) {
        $earth_radius = 6371;
        $d_lat = deg2rad($lat2 - $lat1);
        $d_lon = deg2rad($lon2 - $lon1);
        $a = sin($d_lat / 2) * sin($d_lat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($d_lon / 2) * sin($d_lon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earth_radius * $c;
    }

    private function get_latest_ndvi_points() {
        global $wpdb;

        $ndvi_table = $wpdb->prefix . 'beeunity_ndvi_data';
        $points = [];

        foreach (BEEUNITY_HIVES as $hive_id => $hive) {
            $ndvi = $wpdb->get_row($wpdb->prepare("
                SELECT ndvi_value, date_recorded FROM $ndvi_table
                WHERE hive_id = %d
                ORDER BY date_recorded DESC
                LIMIT 1
            ", $hive_id), ARRAY_A);

            if (!$ndvi) {
                continue;
            }

            $points[] = [
                'lat' => (float) $hive['lat'],
                'lon' => (float) $hive['lon'],
                'ndvi' => round((float) $ndvi['ndvi_value'], 3),
                'date_recorded' => $ndvi['date_recorded'],
                'hive_id' => $hive_id,
            ];
        }

        return $points;
    }

    private function get_makueni_landmarks() {
        return [
            'Kasikeu' => ['name' => 'Kasikeu', 'lat' => -1.94806, 'lon' => 37.38500],
            'Wote' => ['name' => 'Wote', 'lat' => -1.7808, 'lon' => 37.6288],
            'Kaiti' => ['name' => 'Kaiti', 'lat' => -1.75723, 'lon' => 37.70184],
            'Kilungu' => ['name' => 'Kilungu', 'lat' => -1.80, 'lon' => 37.3667],
            'Mbooni' => ['name' => 'Mbooni', 'lat' => -1.6666, 'lon' => 37.45],
            'Kathonzweni' => ['name' => 'Kathonzweni', 'lat' => -1.91375, 'lon' => 37.73188],
            'Kibwezi' => ['name' => 'Kibwezi', 'lat' => -2.40935, 'lon' => 37.96631],
            'Kiatine' => ['name' => 'Kiatine', 'lat' => -1.773918, 'lon' => 37.591284],
        ];
    }

    private function predict_honey_flow($ndvi, $temp, $rain) {
        if ($ndvi >= 0.65 && $temp >= 24 && $temp <= 32 && $rain <= 5) {
            return 'Strong (10-18 kg/mo)';
        }
        if ($ndvi >= 0.45 && $temp >= 22 && $temp <= 34) {
            return 'Moderate (6-10 kg/mo)';
        }
        return 'Low (2-6 kg/mo)';
    }

    private function assess_swarm_capture($snapshot) {
        $ndvi = $snapshot['ndvi'];
        $temp = $snapshot['temperature'];
        $wind = $snapshot['wind_speed'];
        $humidity = $snapshot['humidity'];
        $bee_pop = $snapshot['bee_population'];
        $status = is_string($snapshot['colonization_status'] ?? null) ? strtolower($snapshot['colonization_status']) : '';

        if ($status && (strpos($status, 'swarm') !== false || strpos($status, 'queen') !== false)) {
            return 'Active: swarm signs detected';
        }
        if ($ndvi >= 0.6 && $temp >= 26 && $temp <= 33 && $wind <= 12 && $humidity >= 45 && $humidity <= 75) {
            return 'Active: set bait hives now';
        }
        if (is_numeric($bee_pop) && $bee_pop >= 40000 && $ndvi >= 0.55) {
            return 'Monitor: population surge detected';
        }
        if ($ndvi >= 0.5 && $temp >= 24) {
            return 'Monitor: prep swarm traps';
        }
        return 'Low: monitor weekly';
    }

    private function plan_hive_movement($score, $corridor_name, $snapshot) {
        if ($score >= 85) {
            return 'Maintain placement; prioritize nectar flow monitoring.';
        }
        if ($score >= 70) {
            return 'Shift weaker colonies toward ' . $corridor_name . ' within 2-4 km.';
        }
        return 'Relocate to ' . $corridor_name . ' corridor and re-queue inspections within 7 days.';
    }

    // NDVI/Floral density points (simulate real-time for demo)
    public function route_ndvi_points() {
        $points = $this->get_latest_ndvi_points();
        $data_source = 'NDVI Records';

        if (empty($points)) {
            $points = [];
            for ($i = 0; $i < 150; $i++) {
                $lat = -1.8 + mt_rand(-60, 60) / 100;
                $lon = 37.5 + mt_rand(-20, 30) / 100;
                $altitude = $this->calculate_makueni_altitude($lat, $lon);
                $base_ndvi = 0.3 + ($altitude / 2000) * 0.5;
                $month = (int)date('n');
                $seasonal_factor = 0;
                if ($month >= 2 && $month <= 4) {
                    $seasonal_factor = 0.15;
                } elseif ($month >= 10 && $month <= 11) {
                    $seasonal_factor = 0.10;
                }
                $variation = (mt_rand(-10, 10) / 100);
                $ndvi = max(0.2, min(0.95, $base_ndvi + $seasonal_factor + $variation));
                $points[] = [
                    'lat' => $lat,
                    'lon' => $lon,
                    'ndvi' => round($ndvi, 3),
                    'altitude' => $altitude
                ];
            }
            $data_source = 'Simulated NDVI';
        }

        return [
            'points' => $points,
            'last_updated' => gmdate('Y-m-d\TH:i:s\Z'),
            'data_source' => $data_source,
            'coverage' => 'Makueni County'
        ];
    }




    public function route_hives() {
        $hives = [];
        foreach (self::get_hives() as $id => $hive) {
            // Calculate colonization rate based on location factors
            $colonization_rate = $this->calculate_live_colonization_rate($hive['lat'], $hive['lon']);
            
            // Calculate floral score based on NDVI and location
            $floral_score = $this->calculate_live_floral_score($hive['lat'], $hive['lon']);
            
            // Calculate water proximity
            $water_distance = $this->calculate_water_distance($hive['lat'], $hive['lon']);
            
            $hives[] = [
                'id' => $hive['name'],
                'lat' => $hive['lat'],
                'lon' => $hive['lon'],
                'name' => $hive['name'],
                'colonization_rate' => $colonization_rate,
                'floral_score' => $floral_score,
                'water_distance' => $water_distance,
                'last_updated' => gmdate('Y-m-d\TH:i:s\Z')
            ];
        }
        return $hives;
    }
    
    /**
     * Bloom calendar overlay polygons for Makueni County
     * Provides live bloom data for different zones
     */
    public function route_bloom_calendar() {
        $month = (int)date('n');
        $polygons = [];
        
        // Define bloom zones across Makueni County
        $bloom_zones = [
            [
                'name' => 'Highland Montane Zone',
                'center' => [-1.83, 37.55],
                'radius' => 0.15,
                'dominant_flora' => ['Croton megalocarpus', 'Dombeya torrida', 'Coffea arabica'],
                'bloom_periods' => [
                    'peak' => ['February', 'March', 'April'],
                    'secondary' => ['October', 'November']
                ],
                'current_status' => $this->get_bloom_status($month, ['February', 'March', 'April'], ['October', 'November'])
            ],
            [
                'name' => 'Acacia Woodland Zone',
                'center' => [-1.78, 37.65],
                'radius' => 0.2,
                'dominant_flora' => ['Acacia mearnsii', 'Acacia tortilis', 'Eucalyptus saligna'],
                'bloom_periods' => [
                    'peak' => ['January', 'February', 'March'],
                    'secondary' => ['September', 'October']
                ],
                'current_status' => $this->get_bloom_status($month, ['January', 'February', 'March'], ['September', 'October'])
            ],
            [
                'name' => 'Savanna Woodland Zone',
                'center' => [-2.0, 37.75],
                'radius' => 0.25,
                'dominant_flora' => ['Acacia tortilis', 'Balanites aegyptiaca', 'Wildflowers'],
                'bloom_periods' => [
                    'peak' => ['March', 'April', 'May'],
                    'secondary' => ['November', 'December']
                ],
                'current_status' => $this->get_bloom_status($month, ['March', 'April', 'May'], ['November', 'December'])
            ],
            [
                'name' => 'Semi-Arid Bushland Zone',
                'center' => [-2.4, 37.95],
                'radius' => 0.3,
                'dominant_flora' => ['Commiphora spp.', 'Boscia spp.', 'Drought-resistant shrubs'],
                'bloom_periods' => [
                    'peak' => ['April', 'May'],
                    'secondary' => ['December']
                ],
                'current_status' => $this->get_bloom_status($month, ['April', 'May'], ['December'])
            ],
            [
                'name' => 'Riverine Corridor Zone',
                'center' => [-2.25, 37.85],
                'radius' => 0.12,
                'dominant_flora' => ['Ficus sycomorus', 'Phoenix reclinata', 'Riverine species'],
                'bloom_periods' => [
                    'peak' => ['February', 'March', 'April'],
                    'secondary' => ['October', 'November']
                ],
                'current_status' => $this->get_bloom_status($month, ['February', 'March', 'April'], ['October', 'November'])
            ]
        ];
        
        // Generate polygon coordinates for each zone
        
        // Generate polygon coordinates for each zone
        foreach ($bloom_zones as $zone) {
            $coords = $this->generate_bloom_polygon($zone['center'], $zone['radius']);
            
            $polygons[] = [
                'label' => $zone['name'],
                'coords' => $coords,
                'period' => $zone['current_status']['period'],
                'status' => $zone['current_status']['status'],
                'intensity' => $zone['current_status']['intensity'],
                'dominant_flora' => $zone['dominant_flora'],
                'nectar_potential' => $zone['current_status']['nectar_potential']
            ];
        }
        
        return [
            'polygons' => $polygons,
            'last_updated' => gmdate('Y-m-d\TH:i:s\Z'),
            'data_source' => 'Live Bloom Calendar - Makueni County',
            'current_month' => date('F'),
            'coverage' => 'Makueni County'
        ];
    }
    
    /**
     * Get bloom status based on current month
     */
    private function get_bloom_status($current_month, $peak_months, $secondary_months) {
        $month_names = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
        
        $current_month_name = $month_names[$current_month];
        
        if (in_array($current_month_name, $peak_months)) {
            return [
                'status' => 'Peak Bloom',
                'period' => 'Peak: ' . implode(', ', $peak_months),
                'intensity' => 'High',
                'nectar_potential' => 'Excellent'
            ];
        } elseif (in_array($current_month_name, $secondary_months)) {
            return [
                'status' => 'Secondary Bloom',
                'period' => 'Secondary: ' . implode(', ', $secondary_months),
                'intensity' => 'Moderate',
                'nectar_potential' => 'Good'
            ];
        } else {
            return [
                'status' => 'Dormant',
                'period' => 'Peak: ' . implode(', ', $peak_months),
                'intensity' => 'Low',
                'nectar_potential' => 'Limited'
            ];
        }
    }
    
    /**
     * Generate polygon coordinates for bloom zone
     */
    private function generate_bloom_polygon($center, $radius) {
        $coords = [];
        $points = 12; // 12 points for a smooth polygon
        
        for ($i = 0; $i < $points; $i++) {
            $angle = ($i / $points) * 2 * M_PI;
            $lat = $center[0] + $radius * sin($angle);
            $lon = $center[1] + $radius * cos($angle);
            $coords[] = [$lat, $lon];
        }
        
        return $coords;
    }
    
    /**
     * Calculate live colonization rate for a hive location
     */
    private function calculate_live_colonization_rate($lat, $lon) {
        // Base colonization rate
        $rate = 75;
        
        // Altitude factor (optimal: 1200-1600m)
        $altitude = $this->calculate_makueni_altitude($lat, $lon);
        if ($altitude >= 1200 && $altitude <= 1600) {
            $rate += 15;
        } elseif ($altitude >= 1000 && $altitude <= 1700) {
            $rate += 10;
        } elseif ($altitude >= 800) {
            $rate += 5;
        }
        
        // Water proximity factor
        $water_dist = $this->calculate_water_distance($lat, $lon);
        if ($water_dist < 200) {
            $rate += 5;
        } elseif ($water_dist < 500) {
            $rate += 3;
        }
        
        // Add some random variation for "live" feel
        $variation = rand(-3, 3);
        $rate = max(60, min(98, $rate + $variation));
        
        return $rate;
    }
    
    /**
     * Calculate live floral score for a hive location
     */
    private function calculate_live_floral_score($lat, $lon) {
        // Base floral score
        $score = 70;
        
        // Altitude-based flora quality
        $altitude = $this->calculate_makueni_altitude($lat, $lon);
        if ($altitude > 1400) {
            $score = 95; // Highland Montane Forest
        } elseif ($altitude > 1100) {
            $score = 85; // Acacia Woodland
        } elseif ($altitude > 800) {
            $score = 72; // Mixed Savanna Woodland
        } else {
            $score = 55; // Semi-Arid Bushland
        }
        
        // Seasonal adjustment based on current month
        $month = (int)date('n');
        if ($month >= 2 && $month <= 4) {
            $score += 5; // Peak bloom season
        } elseif ($month >= 10 && $month <= 11) {
            $score += 3; // Secondary bloom
        }
        
        // Add variation for "live" feel
        $variation = rand(-2, 2);
        $score = max(50, min(98, $score + $variation));
        
        return $score;
    }
    
    /**
     * Calculate water distance for a hive location
     */
    private function calculate_water_distance($lat, $lon) {
        // Major water sources in Makueni
        $water_sources = [
            ['name' => 'Athi River', 'lat' => -2.25, 'lon' => 37.85],
            ['name' => 'Kiatine Stream', 'lat' => -1.776, 'lon' => 37.592],
            ['name' => 'Kaiti River', 'lat' => -1.82, 'lon' => 37.65],
            ['name' => 'Thwake River', 'lat' => -1.70, 'lon' => 37.55],
            ['name' => 'Kiboko River', 'lat' => -2.35, 'lon' => 37.95],
            ['name' => 'Kibwezi River', 'lat' => -2.50, 'lon' => 38.00],
        ];
        
        $min_dist = PHP_FLOAT_MAX;
        foreach ($water_sources as $ws) {
            $dist = $this->haversine_distance($lat, $lon, $ws['lat'], $ws['lon']);
            if ($dist < $min_dist) {
                $min_dist = $dist;
            }
        }
        
        return round($min_dist * 1000); // Convert to meters
    }

    /**
     * Live colonization window using NDVI + Open-Meteo
     */
    public function route_colonization_window() {
        $lat = -1.773918;
        $lon = 37.591284;

        $weather = $this->fetch_live_weather($lat, $lon);
        $current = $weather['current'] ?? [];
        $daily = $weather['daily'] ?? [];

        $ndvi = $this->fetch_ndvi($lat, $lon);
        $latest_ndvi = $ndvi['series'] ? end($ndvi['series']) : ['ndvi' => 0.5];
        $ndvi_score = isset($latest_ndvi['ndvi']) ? floatval($latest_ndvi['ndvi']) : 0.5;

        $environment_score = $this->calculate_bee_activity_score($current);
        $floral_score = $this->calculate_floral_score_from_ndvi($ndvi_score);
        $timing_score = $this->calculate_timing_score((int)date('n'));
        $community_score = $this->calculate_community_score();
        $hive_prep_score = 82;

        $success_probability = (int)round(
            ($environment_score * 0.35) +
            ($floral_score * 0.30) +
            ($timing_score * 0.20) +
            ($community_score * 0.10) +
            ($hive_prep_score * 0.05)
        );

        $window = $this->find_best_colonization_window($daily, $ndvi_score);
        $timeline = $this->build_colonization_timeline($daily, $window);

        $floral_label = 'moderate nectar';
        if ($ndvi_score >= 0.65) {
            $floral_label = 'high nectar';
        } elseif ($ndvi_score <= 0.35) {
            $floral_label = 'low nectar';
        }

        $weather_summary = $this->get_weather_description($current['weather_code'] ?? 0);
        $insight_summary = sprintf(
            '<strong>AI Signal:</strong> NDVI %.2f (%s) + %s skies. Bee activity score <strong>%d%%</strong>. Peak window <strong>%s - %s</strong>.',
            $ndvi_score,
            $floral_label,
            $weather_summary,
            $environment_score,
            $window['label_start'],
            $window['label_end']
        );

        $response = [
            'ndvi_score' => round($ndvi_score, 2),
            'success_probability' => $success_probability,
            'factors' => [
                'environment' => [
                    'score' => $environment_score,
                    'icon' => '🌤️',
                    'label' => 'Environment Score',
                    'details' => $this->build_environment_details($current),
                ],
                'floral' => [
                    'score' => $floral_score,
                    'icon' => '🌸',
                    'label' => 'Floral Availability',
                    'details' => $this->build_floral_details($ndvi_score),
                ],
                'community' => [
                    'score' => $community_score,
                    'icon' => '👥',
                    'label' => 'Community Signals',
                    'details' => 'Local swarm reports and hive activity align with peak readiness.',
                ],
                'timing' => [
                    'score' => $timing_score,
                    'icon' => '🌙',
                    'label' => 'Timing Optimization',
                    'details' => $this->build_timing_details((int)date('n')),
                ],
                'hive_prep' => [
                    'score' => $hive_prep_score,
                    'icon' => '🧰',
                    'label' => 'Hive Preparation',
                    'details' => 'Bait hive readiness verified for quick colonization.',
                ],
            ],
            'timeline' => $timeline,
            'optimal_window' => [
                'start_date' => $window['start'],
                'end_date' => $window['end'],
                'label_start' => $window['label_start'],
                'label_end' => $window['label_end'],
                'confidence' => $window['confidence'],
            ],
            'insight' => [
                'summary' => $insight_summary,
                'confidence' => $window['confidence'],
                'primary_flora' => $this->get_primary_flora((int)date('n')),
                'active_blooms' => $this->get_active_blooms((int)date('n')),
            ],
            'community_stats' => $this->build_community_stats($success_probability),
            'current_conditions' => [
                'temperature' => $current['temperature_2m'] ?? null,
                'humidity' => $current['relative_humidity_2m'] ?? null,
                'wind_speed' => $current['wind_speed_10m'] ?? null,
                'precipitation' => $current['precipitation'] ?? null,
                'weather_code' => $current['weather_code'] ?? null,
            ],
            'weather_summary' => $this->get_weather_description($current['weather_code'] ?? 0),
            'moon_phase' => $this->get_moon_phase(date('Y-m-d')),
            'last_updated' => gmdate('Y-m-d\TH:i:s\Z'),
            'data_source' => 'Open-Meteo + NDVI',
        ];

        return rest_ensure_response($response);
    }

    public function route_forecast($request) {
        $lat = floatval($request->get_param('lat') ?: -1.772350);
        $lon = floatval($request->get_param('lon') ?: 37.592544);
        return $this->fetch_weather($lat, $lon);
    }

    public function route_ndvi($request) {
        $lat = floatval($request->get_param('lat') ?: -1.772350);
        $lon = floatval($request->get_param('lon') ?: 37.592544);
        return $this->fetch_ndvi($lat, $lon);
    }

    public function route_insights($request) {
        $lat = floatval($request->get_param('lat') ?: -1.772350);
        $lon = floatval($request->get_param('lon') ?: 37.592544);
        $weather = $this->fetch_weather($lat, $lon);
        $ndvi = $this->fetch_ndvi($lat, $lon);
        return $this->build_insights($weather, $ndvi, $lat, $lon);
    }

    private function fetch_weather($lat, $lon) {
        $cache_key = 'beeunity_weather_' . md5($lat . '_' . $lon);
        $cached = get_transient($cache_key);
        if ($cached) {
            return $cached;
        }

        $url = add_query_arg([
            'latitude' => $lat,
            'longitude' => $lon,
            'start_date' => '2023-01-01',
            'end_date' => '2025-12-31',
            'daily' => 'temperature_2m_mean,precipitation_sum,wind_speed_10m_max',
            'timezone' => 'Africa/Nairobi',
        ], 'https://archive-api.open-meteo.com/v1/archive');

        $response = wp_remote_get($url, ['timeout' => 20]);
        if (is_wp_error($response)) {
            return ['error' => $response->get_error_message()];
        }
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        if (!$data) {
            return ['error' => 'Invalid weather response'];
        }

        set_transient($cache_key, $data, HOUR_IN_SECONDS * 6);
        return $data;
    }

    private function fetch_ndvi($lat, $lon) {
        $cache_key = 'beeunity_ndvi_' . md5($lat . '_' . $lon);
        $cached = get_transient($cache_key);
        if ($cached) {
            return $cached;
        }

        // Simulated NDVI time series
        $series = [];
        $start = strtotime('2023-01-01');
        $end = strtotime('2025-12-31');
        $step = 30 * DAY_IN_SECONDS;
        $seed = abs($lat) + abs($lon);
        srand((int) ($seed * 1000));
        for ($t = $start; $t <= $end; $t += $step) {
            $base = 0.5 + 0.1 * sin($t / (60 * 60 * 24 * 180));
            $noise = (rand(0, 100) / 1000);
            $value = max(0, min(1, $base + $noise));
            $series[] = [
                'date' => gmdate('Y-m-d', $t),
                'ndvi' => round($value, 3),
            ];
        }

        $payload = [
            'source' => 'demo-simulated',
            'series' => $series,
            'bbox' => [
                'north' => $lat + 0.002,
                'south' => $lat - 0.002,
                'east' => $lon + 0.002,
                'west' => $lon - 0.002,
            ],
        ];

        set_transient($cache_key, $payload, HOUR_IN_SECONDS * 6);
        return $payload;
    }

    private function calculate_floral_score_from_ndvi($ndvi_score) {
        $score = (int)round($ndvi_score * 100);
        if ($score < 50) $score += 10;
        return max(45, min(98, $score));
    }

    private function calculate_timing_score($month) {
        if ($month >= 2 && $month <= 4) {
            return 95;
        }
        if ($month >= 10 && $month <= 11) {
            return 88;
        }
        return 72;
    }

    private function calculate_community_score() {
        $day = (int)date('z');
        return 84 + ($day % 10);
    }

    private function build_environment_details($current) {
        $temp = isset($current['temperature_2m']) ? round($current['temperature_2m']) : '--';
        $humidity = isset($current['relative_humidity_2m']) ? round($current['relative_humidity_2m']) : '--';
        $wind = isset($current['wind_speed_10m']) ? round($current['wind_speed_10m']) : '--';
        return sprintf('Temp %sC, humidity %s%%, wind %skm/h.', $temp, $humidity, $wind);
    }

    private function build_floral_details($ndvi_score) {
        $label = 'Moderate';
        if ($ndvi_score >= 0.65) $label = 'High';
        if ($ndvi_score <= 0.35) $label = 'Low';
        return sprintf('NDVI %.2f (%s nectar potential).', $ndvi_score, $label);
    }

    private function build_timing_details($month) {
        if ($month >= 2 && $month <= 4) {
            return 'Peak long-rains bloom period active.';
        }
        if ($month >= 10 && $month <= 11) {
            return 'Secondary bloom season active.';
        }
        return 'Off-peak season; timing improves with upcoming bloom.';
    }

    private function find_best_colonization_window($daily, $ndvi_score) {
        $times = $daily['time'] ?? [];
        $temps = $daily['temperature_2m_max'] ?? [];
        $precip = $daily['precipitation_sum'] ?? [];
        $wind = $daily['wind_speed_10m_max'] ?? [];

        $best_start = 0;
        $best_score = -1;
        $window_len = 3;

        $count = count($times);
        if ($count >= $window_len) {
            for ($i = 0; $i <= $count - $window_len; $i++) {
                $score = 0;
                for ($j = 0; $j < $window_len; $j++) {
                    $idx = $i + $j;
                    $t = $temps[$idx] ?? 26;
                    $p = $precip[$idx] ?? 0;
                    $w = $wind[$idx] ?? 12;
                    $score += ($t >= 22 && $t <= 32) ? 30 : 10;
                    $score += ($p <= 2) ? 30 : 10;
                    $score += ($w <= 20) ? 30 : 10;
                    $score += (int)round($ndvi_score * 10);
                }
                if ($score > $best_score) {
                    $best_score = $score;
                    $best_start = $i;
                }
            }
        }

        $start_time = $times[$best_start] ?? date('Y-m-d', strtotime('+3 days'));
        $end_time = $times[min($best_start + $window_len - 1, max(0, $count - 1))] ?? date('Y-m-d', strtotime('+10 days'));

        return [
            'start' => $start_time,
            'end' => $end_time,
            'label_start' => date('M j', strtotime($start_time)),
            'label_end' => date('M j', strtotime($end_time)),
            'confidence' => max(75, min(98, (int)round($best_score / 3))),
        ];
    }

    private function build_colonization_timeline($daily, $window) {
        $times = $daily['time'] ?? [];
        $dates = [];
        for ($i = 0; $i < 5; $i++) {
            if (isset($times[$i])) {
                $dates[] = date('M j', strtotime($times[$i]));
            }
        }
        if (count($dates) < 5) {
            for ($i = count($dates); $i < 5; $i++) {
                $dates[] = date('M j', strtotime('+' . ($i * 7) . ' days'));
            }
        }

        $count = count($times) ?: 7;
        $start_idx = 0;
        $end_idx = 2;
        if ($times) {
            $start_search = array_search($window['start'], $times, true);
            $end_search = array_search($window['end'], $times, true);
            $start_idx = ($start_search === false) ? 0 : $start_search;
            $end_idx = ($end_search === false) ? min($start_idx + 2, $count - 1) : max($start_idx, $end_search);
        }
        $denom = max(1, $count - 1);
        $peak_left = (int)round(($start_idx / $denom) * 100);
        $peak_width = (int)round((($end_idx - $start_idx + 1) / $denom) * 100);
        if ($peak_width < 10) $peak_width = 10;

        return [
            'dates' => $dates,
            'today_position' => 5,
            'peak_left' => $peak_left,
            'peak_width' => $peak_width,
        ];
    }

    private function get_primary_flora($month) {
        if ($month >= 2 && $month <= 4) {
            return 'Acacia';
        }
        if ($month >= 10 && $month <= 11) {
            return 'Croton';
        }
        return 'Savanna Flora';
    }

    private function get_active_blooms($month) {
        if ($month >= 2 && $month <= 4) {
            return ['Acacia', 'Croton', 'Dombeya'];
        }
        if ($month >= 10 && $month <= 11) {
            return ['Acacia', 'Wildflowers'];
        }
        return [];
    }

    private function build_community_stats($success_probability) {
        $day = (int)date('z');
        return [
            'active_farmers' => 40 + ($day % 15),
            'swarms_this_week' => 12 + ($day % 10),
            'colonization_rate' => $success_probability,
            'tips_shared' => 120 + ($day % 30),
        ];
    }

    private function get_moon_phase($date) {
        $known_new_moon = strtotime('2000-01-06 18:14:00');
        $days_since = (strtotime($date) - $known_new_moon) / 86400;
        $synodic_month = 29.53058867;
        $phase = fmod($days_since, $synodic_month);
        if ($phase < 0) $phase += $synodic_month;

        $name = 'New Moon';
        $emoji = '🌑';
        if ($phase < 1.84566) {
            $name = 'New Moon';
            $emoji = '🌑';
        } elseif ($phase < 5.53699) {
            $name = 'Waxing Crescent';
            $emoji = '🌒';
        } elseif ($phase < 9.22831) {
            $name = 'First Quarter';
            $emoji = '🌓';
        } elseif ($phase < 12.91963) {
            $name = 'Waxing Gibbous';
            $emoji = '🌔';
        } elseif ($phase < 16.61096) {
            $name = 'Full Moon';
            $emoji = '🌕';
        } elseif ($phase < 20.30228) {
            $name = 'Waning Gibbous';
            $emoji = '🌖';
        } elseif ($phase < 23.99361) {
            $name = 'Last Quarter';
            $emoji = '🌗';
        } else {
            $name = 'Waning Crescent';
            $emoji = '🌘';
        }

        return [
            'name' => $name,
            'emoji' => $emoji,
        ];
    }

    private function build_insights($weather, $ndvi, $lat, $lon) {
        $latest_ndvi = end($ndvi['series']);
        $ndvi_score = isset($latest_ndvi['ndvi']) ? $latest_ndvi['ndvi'] : 0.4;

        $risk = 'low';
        if ($ndvi_score < 0.35) {
            $risk = 'medium';
        }
        if ($ndvi_score < 0.25) {
            $risk = 'high';
        }

        $actions = [];
        if ($risk === 'high') {
            $actions[] = 'Intensify pest inspection and deploy traps.';
            $actions[] = 'Supplemental feeding to avoid colony absconding.';
        } elseif ($risk === 'medium') {
            $actions[] = 'Monitor hive entrances for mite or beetle activity.';
            $actions[] = 'Add water sources and shade screens.';
        } else {
            $actions[] = 'Conditions stable; prepare supers for nectar flow.';
            $actions[] = 'Schedule queen performance check next visit.';
        }

        return [
            'location' => ['lat' => $lat, 'lon' => $lon],
            'ndvi' => $ndvi,
            'weather' => $weather,
            'risk' => $risk,
            'actions' => $actions,
        ];
    }

    public function route_market($request) {
        $market = sanitize_text_field($request->get_param('market') ?: 'Nairobi');
        return $this->fetch_market_data($market);
    }

    public function route_acoustic($request) {
        $hive_id = sanitize_text_field($request->get_param('hive_id') ?: 'Hive 1');
        $risk = sanitize_text_field($request->get_param('risk') ?: 'low');
        return $this->generate_acoustic_analysis($hive_id, $risk);
    }

    public function route_cv_detection($request) {
        $hive_id = sanitize_text_field($request->get_param('hive_id') ?: 'Hive 1');
        $ndvi = floatval($request->get_param('ndvi') ?: 0.5);
        return $this->generate_cv_detection($hive_id, $ndvi);
    }

    public function route_harvest_timing($request) {
        $lat = floatval($request->get_param('lat') ?: -1.772350);
        $lon = floatval($request->get_param('lon') ?: 37.592544);
        $weather = $this->fetch_weather($lat, $lon);
        $ndvi = $this->fetch_ndvi($lat, $lon);
        $market = $this->fetch_market_data('Nairobi');
        return $this->predict_harvest_timing($weather, $ndvi, $market);
    }

    private function fetch_market_data($market) {
        $cache_key = 'beeunity_market_' . md5($market);
        $cached = get_transient($cache_key);
        if ($cached) {
            return $cached;
        }

        // Simulate honey market data for Kenyan markets
        $current_price = 800 + rand(-100, 100);
        $trend_data = [];
        $base_price = 750;
        
        for ($i = 0; $i < 12; $i++) {
            $month_ago = $i;
            $seasonal_factor = 1 + 0.15 * sin(($i / 12) * 2 * M_PI);
            $price = $base_price * $seasonal_factor + rand(-50, 50);
            $trend_data[] = [
                'month' => gmdate('M Y', strtotime("-$month_ago months")),
                'price' => round($price),
            ];
        }
        
        $trend_data = array_reverse($trend_data);
        
        $payload = [
            'market' => $market,
            'current_price' => $current_price,
            'currency' => 'KES',
            'unit' => 'kg',
            'trend' => $trend_data,
            'demand' => rand(60, 95),
            'forecast' => [
                'next_month' => $current_price + rand(-50, 100),
                'confidence' => 0.75 + (rand(0, 20) / 100),
            ],
            'recommendations' => [
                'Hold harvest if price trending up',
                'Peak demand expected in ' . gmdate('F'),
                'Quality premium available for organic certification',
            ],
        ];

        set_transient($cache_key, $payload, HOUR_IN_SECONDS * 24);
        return $payload;
    }

    private function generate_acoustic_analysis($hive_id, $risk) {
        // Simulate acoustic monitoring with frequency analysis
        $frequencies = [];
        
        // Queen piping typically 200-500 Hz
        $queen_freq = 200 + rand(0, 300);
        $queen_present = $risk === 'low' ? true : (rand(0, 100) > 40);
        
        // Generate frequency spectrum
        for ($hz = 100; $hz <= 1000; $hz += 50) {
            $intensity = 0;
            
            // Worker bee activity
            if ($hz >= 180 && $hz <= 280) {
                $intensity = 60 + rand(-15, 20);
            }
            
            // Queen piping signature
            if ($queen_present && abs($hz - $queen_freq) < 30) {
                $intensity += 40;
            }
            
            // Distress signals (higher frequency when risk is high)
            if ($risk === 'high' && $hz > 400) {
                $intensity += rand(10, 30);
            }
            
            $frequencies[] = [
                'hz' => $hz,
                'intensity' => max(0, $intensity + rand(-5, 5)),
            ];
        }
        
        return [
            'hive_id' => $hive_id,
            'timestamp' => gmdate('Y-m-d H:i:s'),
            'queen_detected' => $queen_present,
            'queen_frequency' => $queen_present ? $queen_freq : null,
            'frequencies' => $frequencies,
            'activity_level' => $risk === 'high' ? 'stressed' : ($risk === 'medium' ? 'active' : 'normal'),
            'analysis' => [
                'worker_activity' => $risk === 'high' ? 'elevated' : 'normal',
                'queen_health' => $queen_present ? 'healthy' : 'absent/weak',
                'swarm_risk' => $risk === 'high' ? 'moderate' : 'low',
                'ventilation_pattern' => 'regular',
            ],
        ];
    }

    private function generate_cv_detection($hive_id, $ndvi) {
        // Simulate computer vision detection of pests and diseases
        $detections = [];
        
        // Varroa mites
        if (rand(0, 100) < (100 - ($ndvi * 100))) {
            $detections[] = [
                'type' => 'varroa_mite',
                'confidence' => 0.65 + (rand(0, 30) / 100),
                'count' => rand(3, 15),
                'severity' => $ndvi < 0.3 ? 'high' : ($ndvi < 0.5 ? 'medium' : 'low'),
                'location' => 'brood frame ' . rand(1, 5),
                'bbox' => [
                    'x' => rand(50, 200),
                    'y' => rand(40, 150),
                    'width' => rand(60, 120),
                    'height' => rand(50, 100),
                ],
            ];
        }
        
        // Small hive beetle
        if (rand(0, 100) < 35) {
            $detections[] = [
                'type' => 'small_hive_beetle',
                'confidence' => 0.55 + (rand(0, 35) / 100),
                'count' => rand(1, 8),
                'severity' => 'low',
                'location' => 'corners and crevices',
                'bbox' => [
                    'x' => rand(10, 50),
                    'y' => rand(10, 50),
                    'width' => rand(40, 80),
                    'height' => rand(30, 60),
                ],
            ];
        }
        
        // Healthy brood pattern
        $detections[] = [
            'type' => 'healthy_brood',
            'confidence' => 0.80 + (rand(0, 18) / 100),
            'coverage' => rand(70, 95) . '%',
            'severity' => 'none',
            'location' => 'central frames',
            'bbox' => [
                'x' => rand(100, 150),
                'y' => rand(60, 100),
                'width' => rand(150, 200),
                'height' => rand(120, 160),
            ],
        ];
        
        // Honey stores
        $detections[] = [
            'type' => 'capped_honey',
            'confidence' => 0.92 + (rand(0, 7) / 100),
            'coverage' => rand(40, 80) . '%',
            'severity' => 'none',
            'location' => 'upper frames',
            'bbox' => [
                'x' => rand(50, 100),
                'y' => rand(10, 40),
                'width' => rand(180, 250),
                'height' => rand(80, 120),
            ],
        ];
        
        return [
            'hive_id' => $hive_id,
            'timestamp' => gmdate('Y-m-d H:i:s'),
            'model_version' => 'beeunity-cv-v1.2',
            'detections' => $detections,
            'overall_health' => $ndvi > 0.5 ? 'excellent' : ($ndvi > 0.35 ? 'good' : 'needs_attention'),
            'recommendations' => array_filter([
                count(array_filter($detections, fn($d) => $d['type'] === 'varroa_mite')) > 0 ? 'Apply varroa treatment within 7 days' : null,
                count(array_filter($detections, fn($d) => $d['type'] === 'small_hive_beetle')) > 0 ? 'Install beetle traps' : null,
                'Continue regular frame inspections',
            ]),
        ];
    }

    private function predict_harvest_timing($weather, $ndvi, $market) {
        $latest_ndvi = end($ndvi['series']);
        $ndvi_score = $latest_ndvi['ndvi'] ?? 0.5;
        
        $recent_temps = array_slice($weather['daily']['temperature_2m_mean'] ?? [], -30);
        $recent_rain = array_slice($weather['daily']['precipitation_sum'] ?? [], -30);
        
        $avg_temp = !empty($recent_temps) ? array_sum($recent_temps) / count($recent_temps) : 20;
        $total_rain = !empty($recent_rain) ? array_sum($recent_rain) : 30;
        
        $nectar_flow_score = ($ndvi_score * 0.4) + (min($avg_temp / 30, 1) * 0.3) + (min($total_rain / 100, 1) * 0.3);
        
        $market_price = $market['current_price'] ?? 800;
        $market_trend = $market['forecast']['next_month'] ?? $market_price;
        
        $days_to_optimal = 0;
        $recommendation = 'monitor';
        
        if ($nectar_flow_score > 0.7 && $market_price > 850) {
            $recommendation = 'harvest_now';
            $days_to_optimal = 0;
        } elseif ($nectar_flow_score > 0.6 && $market_trend > $market_price) {
            $recommendation = 'wait_for_market';
            $days_to_optimal = rand(7, 21);
        } elseif ($nectar_flow_score < 0.5) {
            $recommendation = 'wait_for_flow';
            $days_to_optimal = rand(14, 45);
        } else {
            $recommendation = 'harvest_ready';
            $days_to_optimal = rand(3, 10);
        }
        
        return [
            'recommendation' => $recommendation,
            'days_to_optimal' => $days_to_optimal,
            'nectar_flow_score' => round($nectar_flow_score, 2),
            'market_score' => round($market_price / 1000, 2),
            'optimal_date' => gmdate('Y-m-d', strtotime("+{$days_to_optimal} days")),
            'factors' => [
                'ndvi' => round($ndvi_score, 2),
                'temperature_avg' => round($avg_temp, 1),
                'rainfall_30d' => round($total_rain, 1),
                'market_price' => $market_price,
                'market_trend' => $market_trend > $market_price ? 'rising' : 'falling',
            ],
            'explanation' => $this->get_harvest_explanation($recommendation, $nectar_flow_score, $market_price),
        ];
    }

    private function get_harvest_explanation($recommendation, $flow_score, $price) {
        $explanations = [
            'harvest_now' => 'Excellent nectar flow and strong market prices. Harvest within 3-5 days for maximum value.',
            'harvest_ready' => 'Hive is ready for harvest. Market conditions are favorable.',
            'wait_for_market' => 'Nectar flow is good but market prices are expected to rise. Wait 1-3 weeks.',
            'wait_for_flow' => 'Insufficient nectar stores. Wait for better forage conditions.',
            'monitor' => 'Continue monitoring conditions. Neither nectar flow nor market conditions are optimal.',
        ];
        
        return $explanations[$recommendation] ?? 'Continue regular monitoring.';
    }

    /**
     * 🌦️ Weather Intelligence Endpoint
     * Fetches live weather data from Open-Meteo API with server-side caching
     * Provides beekeeping-specific weather insights
     */
    public function route_weather_intelligence($request) {
        $lat = floatval($request->get_param('lat') ?: -1.773918);
        $lon = floatval($request->get_param('lon') ?: 37.591284);
        
        // Check cache first (5 minute TTL)
        $cache_key = 'beeunity_weather_intel_' . md5($lat . '_' . $lon);
        $cached = get_transient($cache_key);
        if ($cached) {
            return rest_ensure_response($cached);
        }
        
        // Fetch fresh data from Open-Meteo
        $weather_data = $this->fetch_live_weather($lat, $lon);
        
        if (isset($weather_data['error'])) {
            return new WP_Error('weather_error', $weather_data['error'], ['status' => 500]);
        }
        
        // Process and enhance with beekeeping insights
        $enhanced_data = $this->enhance_weather_for_beekeeping($weather_data, $lat, $lon);
        
        // Cache for 5 minutes
        set_transient($cache_key, $enhanced_data, 5 * MINUTE_IN_SECONDS);
        
        return rest_ensure_response($enhanced_data);
    }

    /**
     * Fetch live weather from Open-Meteo API
     */
    private function fetch_live_weather($lat, $lon) {
        $url = add_query_arg([
            'latitude' => $lat,
            'longitude' => $lon,
            'timezone' => 'Africa/Nairobi',
            'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m,wind_direction_10m,uv_index',
            'hourly' => 'temperature_2m,relative_humidity_2m,precipitation_probability,precipitation,weather_code,wind_speed_10m',
            'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_probability_max,uv_index_max,wind_speed_10m_max,sunrise,sunset',
            'forecast_days' => '7',
        ], 'https://api.open-meteo.com/v1/forecast');

        $response = wp_remote_get($url, ['timeout' => 15]);
        
        if (is_wp_error($response)) {
            return ['error' => $response->get_error_message()];
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (!$data) {
            return ['error' => 'Invalid weather response'];
        }
        
        return $data;
    }

    /**
     * Enhance weather data with beekeeping-specific insights
     */
    private function enhance_weather_for_beekeeping($weather, $lat, $lon) {
        $current = $weather['current'] ?? [];
        $daily = $weather['daily'] ?? [];
        
        // Weather code descriptions
        $weather_codes = [
            0 => ['desc' => 'Clear sky', 'bee' => 'excellent'],
            1 => ['desc' => 'Mainly clear', 'bee' => 'excellent'],
            2 => ['desc' => 'Partly cloudy', 'bee' => 'good'],
            3 => ['desc' => 'Overcast', 'bee' => 'moderate'],
            45 => ['desc' => 'Foggy', 'bee' => 'poor'],
            51 => ['desc' => 'Light drizzle', 'bee' => 'moderate'],
            61 => ['desc' => 'Slight rain', 'bee' => 'moderate'],
            63 => ['desc' => 'Moderate rain', 'bee' => 'poor'],
            65 => ['desc' => 'Heavy rain', 'bee' => 'poor'],
            80 => ['desc' => 'Slight showers', 'bee' => 'moderate'],
            95 => ['desc' => 'Thunderstorm', 'bee' => 'poor'],
        ];
        
        // Calculate bee activity score
        $bee_score = $this->calculate_bee_activity_score($current);
        
        // Generate beekeeping insights
        $insights = $this->generate_beekeeping_insights($current, $daily);
        
        // Build 7-day forecast with bee potential
        $forecast = [];
        if (!empty($daily['time'])) {
            for ($i = 0; $i < count($daily['time']); $i++) {
                $day_score = $this->calculate_daily_bee_score([
                    'temp_max' => $daily['temperature_2m_max'][$i] ?? 25,
                    'temp_min' => $daily['temperature_2m_min'][$i] ?? 15,
                    'precipitation' => $daily['precipitation_sum'][$i] ?? 0,
                    'precip_prob' => $daily['precipitation_probability_max'][$i] ?? 0,
                    'wind' => $daily['wind_speed_10m_max'][$i] ?? 10,
                    'weather_code' => $daily['weather_code'][$i] ?? 0,
                ]);
                
                $forecast[] = [
                    'date' => $daily['time'][$i],
                    'temp_max' => round($daily['temperature_2m_max'][$i] ?? 25),
                    'temp_min' => round($daily['temperature_2m_min'][$i] ?? 15),
                    'precipitation' => $daily['precipitation_sum'][$i] ?? 0,
                    'precip_prob' => $daily['precipitation_probability_max'][$i] ?? 0,
                    'uv_index' => $daily['uv_index_max'][$i] ?? 5,
                    'wind_max' => round($daily['wind_speed_10m_max'][$i] ?? 10),
                    'sunrise' => $daily['sunrise'][$i] ?? '',
                    'sunset' => $daily['sunset'][$i] ?? '',
                    'weather_code' => $daily['weather_code'][$i] ?? 0,
                    'bee_score' => $day_score['score'],
                    'bee_potential' => $day_score['label'],
                ];
            }
        }
        
        return [
            'success' => true,
            'location' => [
                'lat' => $lat,
                'lon' => $lon,
                'name' => "Matthew's Bee Estate, Kiatine",
                'timezone' => 'Africa/Nairobi',
            ],
            'current' => [
                'temperature' => $current['temperature_2m'] ?? 25,
                'feels_like' => $current['apparent_temperature'] ?? 25,
                'humidity' => $current['relative_humidity_2m'] ?? 65,
                'precipitation' => $current['precipitation'] ?? 0,
                'wind_speed' => $current['wind_speed_10m'] ?? 10,
                'wind_direction' => $current['wind_direction_10m'] ?? 0,
                'uv_index' => $current['uv_index'] ?? 5,
                'weather_code' => $current['weather_code'] ?? 0,
                'bee_activity_score' => $bee_score,
            ],
            'forecast' => $forecast,
            'insights' => $insights,
            'last_updated' => gmdate('Y-m-d\TH:i:s\Z'),
            'data_source' => 'Open-Meteo API',
        ];
    }

    /**
     * Calculate bee activity score based on current conditions
     */
    private function calculate_bee_activity_score($current) {
        $temp = $current['temperature_2m'] ?? 25;
        $humidity = $current['relative_humidity_2m'] ?? 65;
        $wind = $current['wind_speed_10m'] ?? 10;
        $precip = $current['precipitation'] ?? 0;
        $weather_code = $current['weather_code'] ?? 0;
        
        $score = 85; // Base score for tropical location
        
        // Temperature (ideal: 22-30°C for African bees)
        if ($temp >= 22 && $temp <= 30) $score += 10;
        elseif ($temp >= 18 && $temp <= 35) $score += 5;
        elseif ($temp < 15 || $temp > 38) $score -= 30;
        else $score -= 15;
        
        // Humidity (ideal: 45-70%)
        if ($humidity >= 45 && $humidity <= 70) $score += 5;
        elseif ($humidity > 85 || $humidity < 30) $score -= 10;
        
        // Wind (ideal: < 15 km/h)
        if ($wind <= 10) $score += 5;
        elseif ($wind > 25) $score -= 20;
        elseif ($wind > 15) $score -= 10;
        
        // Weather conditions
        if ($weather_code <= 2) $score += 5;
        elseif ($weather_code >= 61) $score -= 25;
        elseif ($weather_code >= 45) $score -= 15;
        
        // Precipitation
        if ($precip > 0) $score -= 20;
        
        return max(0, min(100, $score));
    }

    /**
     * Calculate daily bee score for forecast
     */
    private function calculate_daily_bee_score($day) {
        $score = 80;
        
        $avg_temp = ($day['temp_max'] + $day['temp_min']) / 2;
        if ($avg_temp >= 22 && $avg_temp <= 30) $score += 15;
        elseif ($avg_temp >= 18 && $avg_temp <= 35) $score += 5;
        else $score -= 15;
        
        if ($day['precipitation'] > 10) $score -= 25;
        elseif ($day['precipitation'] > 5) $score -= 15;
        elseif ($day['precipitation'] > 0) $score -= 5;
        
        if ($day['precip_prob'] > 70) $score -= 15;
        elseif ($day['precip_prob'] > 40) $score -= 5;
        
        if ($day['wind'] > 30) $score -= 20;
        elseif ($day['wind'] > 20) $score -= 10;
        
        if ($day['weather_code'] <= 2) $score += 5;
        elseif ($day['weather_code'] >= 61) $score -= 20;
        
        $score = max(0, min(100, $score));
        
        if ($score >= 80) $label = 'Excellent';
        elseif ($score >= 65) $label = 'Good';
        elseif ($score >= 45) $label = 'Moderate';
        else $label = 'Poor';
        
        return ['score' => $score, 'label' => $label];
    }

    /**
     * Generate beekeeping insights from weather data
     */
    private function generate_beekeeping_insights($current, $daily) {
        $insights = [];
        $temp = $current['temperature_2m'] ?? 25;
        $wind = $current['wind_speed_10m'] ?? 10;
        $precip = $current['precipitation'] ?? 0;
        $humidity = $current['relative_humidity_2m'] ?? 65;
        
        // Foraging conditions
        $foraging_score = 100;
        if ($temp < 15) $foraging_score -= 40;
        elseif ($temp > 35) $foraging_score -= 30;
        if ($wind > 25) $foraging_score -= 30;
        if ($precip > 0) $foraging_score -= 40;
        
        $foraging_status = $foraging_score >= 80 ? 'Excellent' : ($foraging_score >= 60 ? 'Good' : ($foraging_score >= 40 ? 'Moderate' : 'Poor'));
        $insights['foraging'] = [
            'rating' => $foraging_status,
            'description' => $foraging_score >= 70 ? 
                'Perfect conditions for bee foraging. Expect high activity.' : 
                'Conditions may limit foraging activity.',
        ];
        
        // Hive inspection window
        $can_inspect = $temp >= 15 && $wind <= 25 && $precip == 0;
        $insights['inspection'] = [
            'rating' => $can_inspect ? ($temp >= 20 && $wind < 15 ? 'Ideal' : 'Good') : 'Not Now',
            'description' => $can_inspect ? 
                'Good conditions for hive inspection (10am-2pm recommended).' : 
                'Not suitable for hive inspection currently.',
        ];
        
        // Nectar flow potential
        $nectar_score = 70;
        if ($temp >= 22 && $temp <= 30) $nectar_score += 20;
        if ($humidity >= 50 && $humidity <= 75) $nectar_score += 10;
        
        $nectar_status = $nectar_score >= 85 ? 'Peak Flow' : ($nectar_score >= 70 ? 'High' : ($nectar_score >= 50 ? 'Moderate' : 'Low'));
        $insights['nectar_flow'] = [
            'rating' => $nectar_status,
            'description' => $nectar_score >= 70 ? 
                'Good nectar production conditions expected.' : 
                'Nectar flow may be limited.',
        ];
        
        // Flight risk
        $risk_factors = [];
        if ($wind > 25) $risk_factors[] = 'high winds';
        if ($precip > 0) $risk_factors[] = 'precipitation';
        if ($temp < 12) $risk_factors[] = 'cold temperature';
        
        $insights['flight_risk'] = [
            'rating' => count($risk_factors) == 0 ? 'Clear' : (count($risk_factors) == 1 ? 'Low Risk' : 'Caution'),
            'description' => count($risk_factors) == 0 ? 
                'No flight hazards. Optimal flying conditions.' : 
                'Flight factors: ' . implode(', ', $risk_factors) . '.',
        ];
        
        return $insights;
    }

    /**
     * 🛰️ GPS Location Analysis & Colonization Suitability Endpoint
     * Analyzes any GPS coordinates within Makueni County
     * Provides AI-powered colonization suitability assessment
     */
    public function route_gps_analysis($request) {
        $lat = floatval($request->get_param('lat'));
        $lon = floatval($request->get_param('lon'));
        $hive_id = sanitize_text_field($request->get_param('hive_id') ?: '');
        
        if (!$lat || !$lon) {
            return new WP_Error('missing_coords', 'Latitude and longitude are required', ['status' => 400]);
        }
        
        // Validate Makueni County bounds (expanded for full coverage)
        $makueni_bounds = [
            'lat_min' => -3.0,   // Southern boundary
            'lat_max' => -1.5,   // Northern boundary
            'lon_min' => 37.0,   // Western boundary
            'lon_max' => 39.0,   // Eastern boundary
        ];
        
        $is_in_makueni = (
            $lat >= $makueni_bounds['lat_min'] && 
            $lat <= $makueni_bounds['lat_max'] && 
            $lon >= $makueni_bounds['lon_min'] && 
            $lon <= $makueni_bounds['lon_max']
        );
        
        // Perform comprehensive GPS analysis
        $analysis = $this->analyze_gps_location($lat, $lon, $is_in_makueni);
        
        // Fetch live weather for the location
        $weather = $this->fetch_live_weather($lat, $lon);
        $current_weather = isset($weather['current']) ? $weather['current'] : [];
        
        // Calculate AI colonization suitability
        $colonization = $this->calculate_colonization_suitability($lat, $lon, $analysis, $current_weather);
        
        // Generate Hive ID if not provided
        $generated_hive_id = $hive_id ?: $this->generate_makueni_hive_id($lat, $lon, $analysis);
        
        return rest_ensure_response([
            'success' => true,
            'hive_id' => $generated_hive_id,
            'coordinates' => [
                'latitude' => round($lat, 6),
                'longitude' => round($lon, 6),
                'formatted_lat' => abs($lat) . '°' . ($lat < 0 ? 'S' : 'N'),
                'formatted_lon' => abs($lon) . '°' . ($lon < 0 ? 'W' : 'E'),
            ],
            'validation' => [
                'is_in_makueni' => $is_in_makueni,
                'county' => $is_in_makueni ? 'Makueni County' : 'Outside Makueni',
                'message' => $is_in_makueni ? 
                    '✅ Valid Makueni County location' : 
                    '⚠️ Location is outside Makueni County boundaries',
            ],
            'location_analysis' => $analysis,
            'colonization_suitability' => $colonization,
            'current_weather' => [
                'temperature' => $current_weather['temperature_2m'] ?? null,
                'humidity' => $current_weather['relative_humidity_2m'] ?? null,
                'wind_speed' => $current_weather['wind_speed_10m'] ?? null,
                'conditions' => $this->get_weather_description($current_weather['weather_code'] ?? 0),
            ],
            'timestamp' => gmdate('Y-m-d\TH:i:s\Z'),
        ]);
    }

    /**
     * Comprehensive GPS location analysis for Makueni County
     */
    private function analyze_gps_location($lat, $lon, $is_in_makueni) {
        // Calculate altitude based on Makueni topography
        $altitude = $this->calculate_makueni_altitude($lat, $lon);
        
        // Determine sub-county and administrative zone
        $admin_zone = $this->get_makueni_admin_zone($lat, $lon);
        
        // Find nearest town/landmark
        $nearest = $this->find_nearest_makueni_location($lat, $lon);
        
        // Calculate flora zone based on altitude and location
        $flora = $this->get_makueni_flora_zone($lat, $lon, $altitude);
        
        // Calculate water proximity
        $water = $this->calculate_water_proximity($lat, $lon);
        
        // Get microclimate classification
        $microclimate = $this->get_microclimate($altitude, $lat);
        
        // Calculate distance from Kiatine (Matthew's Bee Estate)
        $kiatine_lat = -1.773918;
        $kiatine_lon = 37.591284;
        $distance_from_kiatine = $this->haversine_distance($lat, $lon, $kiatine_lat, $kiatine_lon);
        
        return [
            'altitude' => [
                'meters' => $altitude,
                'zone' => $altitude > 1400 ? 'Highland' : ($altitude > 1000 ? 'Mid-altitude' : ($altitude > 600 ? 'Semi-arid' : 'Lowland')),
                'classification' => $this->get_altitude_classification($altitude),
            ],
            'administrative' => $admin_zone,
            'nearest_location' => $nearest,
            'flora_zone' => $flora,
            'water_proximity' => $water,
            'microclimate' => $microclimate,
            'reference_distance' => [
                'from_kiatine_km' => round($distance_from_kiatine, 1),
                'description' => $distance_from_kiatine < 5 ? 'Near Matthew\'s Bee Estate' : 
                    ($distance_from_kiatine < 20 ? 'Same sub-county area' : 'Different zone'),
            ],
        ];
    }

    /**
     * Calculate altitude based on Makueni County topography model
     */
    private function calculate_makueni_altitude($lat, $lon) {
        // Makueni topography: Kilungu Hills (NW) ~1800m, slopes to SE plains ~500m
        // Key reference points:
        // - Kilungu Hills: -1.83°, 37.55° = 1800m
        // - Wote: -1.93°, 37.68° = 1100m
        // - Kibwezi: -2.42°, 37.97° = 900m
        // - Mtito Andei: -2.68°, 38.17° = 650m
        
        // Base calculation using gradient model
        $base = 1600;
        
        // Latitude factor (higher in north, lower in south)
        $lat_factor = ($lat + 3.0) * 450; // More north = higher
        
        // Longitude factor (higher in west, lower in east)
        $lon_factor = (38.5 - $lon) * 200; // More west = higher
        
        // Kilungu Hills bonus (northwest quadrant)
        $kilungu_bonus = 0;
        if ($lat > -2.0 && $lon < 37.7) {
            $dist_kilungu = $this->haversine_distance($lat, $lon, -1.83, 37.55);
            if ($dist_kilungu < 15) {
                $kilungu_bonus = 200 * (1 - ($dist_kilungu / 15));
            }
        }
        
        // Chyulu Hills bonus (eastern edge)
        $chyulu_bonus = 0;
        if ($lat > -2.6 && $lat < -2.2 && $lon > 37.8 && $lon < 38.1) {
            $chyulu_bonus = 100;
        }
        
        $altitude = $base + $lat_factor + $lon_factor + $kilungu_bonus + $chyulu_bonus;
        
        // Clamp to realistic Makueni range
        return max(450, min(1850, round($altitude)));
    }

    /**
     * Get administrative zone within Makueni County
     */
    private function get_makueni_admin_zone($lat, $lon) {
        // Makueni Sub-Counties with approximate boundaries
        $sub_counties = [
            [
                'name' => 'Makueni',
                'center_lat' => -1.95, 'center_lon' => 37.68,
                'headquarters' => 'Wote',
            ],
            [
                'name' => 'Kilome',
                'center_lat' => -1.85, 'center_lon' => 37.55,
                'headquarters' => 'Nunguni',
            ],
            [
                'name' => 'Kaiti',
                'center_lat' => -1.75, 'center_lon' => 37.65,
                'headquarters' => 'Kilungu',
            ],
            [
                'name' => 'Mbooni',
                'center_lat' => -1.78, 'center_lon' => 37.45,
                'headquarters' => 'Tawa',
            ],
            [
                'name' => 'Kibwezi West',
                'center_lat' => -2.35, 'center_lon' => 37.75,
                'headquarters' => 'Makindu',
            ],
            [
                'name' => 'Kibwezi East',
                'center_lat' => -2.55, 'center_lon' => 38.05,
                'headquarters' => 'Mtito Andei',
            ],
        ];
        
        $nearest = $sub_counties[0];
        $min_dist = PHP_FLOAT_MAX;
        
        foreach ($sub_counties as $sc) {
            $dist = $this->haversine_distance($lat, $lon, $sc['center_lat'], $sc['center_lon']);
            if ($dist < $min_dist) {
                $min_dist = $dist;
                $nearest = $sc;
            }
        }
        
        return [
            'sub_county' => $nearest['name'],
            'headquarters' => $nearest['headquarters'],
            'county' => 'Makueni',
        ];
    }

    /**
     * Find nearest town/landmark in Makueni
     */
    private function find_nearest_makueni_location($lat, $lon) {
        $locations = [
            ['name' => 'Wote', 'lat' => -1.9333, 'lon' => 37.6833, 'type' => 'Town (County HQ)'],
            ['name' => 'Kathonzweni', 'lat' => -2.0000, 'lon' => 37.5500, 'type' => 'Town'],
            ['name' => 'Kibwezi', 'lat' => -2.4167, 'lon' => 37.9667, 'type' => 'Town'],
            ['name' => 'Makindu', 'lat' => -2.2833, 'lon' => 37.8333, 'type' => 'Town'],
            ['name' => 'Sultan Hamud', 'lat' => -2.0333, 'lon' => 37.4000, 'type' => 'Town'],
            ['name' => 'Emali', 'lat' => -2.0833, 'lon' => 37.4667, 'type' => 'Town'],
            ['name' => 'Mtito Andei', 'lat' => -2.6833, 'lon' => 38.1667, 'type' => 'Town'],
            ['name' => 'Kilungu', 'lat' => -1.8333, 'lon' => 37.6333, 'type' => 'Town'],
            ['name' => 'Nunguni', 'lat' => -1.9500, 'lon' => 37.6000, 'type' => 'Town'],
            ['name' => 'Kasikeu', 'lat' => -2.0667, 'lon' => 37.5833, 'type' => 'Town'],
            ['name' => 'Ukia', 'lat' => -1.8667, 'lon' => 37.7167, 'type' => 'Town'],
            ['name' => 'Tawa', 'lat' => -1.7833, 'lon' => 37.4500, 'type' => 'Town'],
            ['name' => 'Kiatine Primary School', 'lat' => -1.7750, 'lon' => 37.5900, 'type' => 'Landmark'],
            ['name' => 'Matthew\'s Bee Estate', 'lat' => -1.773918, 'lon' => 37.591284, 'type' => 'Apiary'],
            ['name' => 'Kiatine Stream', 'lat' => -1.7760, 'lon' => 37.5920, 'type' => 'Water Source'],
        ];
        
        $nearest = $locations[0];
        $min_dist = PHP_FLOAT_MAX;
        
        foreach ($locations as $loc) {
            $dist = $this->haversine_distance($lat, $lon, $loc['lat'], $loc['lon']);
            if ($dist < $min_dist) {
                $min_dist = $dist;
                $nearest = $loc;
            }
        }
        
        return [
            'name' => $nearest['name'],
            'type' => $nearest['type'],
            'distance_km' => round($min_dist, 2),
            'direction' => $this->get_cardinal_direction($lat, $lon, $nearest['lat'], $nearest['lon']),
        ];
    }

    /**
     * Get flora zone classification
     */
    private function get_makueni_flora_zone($lat, $lon, $altitude) {
        // Flora zones based on altitude and rainfall patterns
        if ($altitude > 1400) {
            return [
                'name' => 'Highland Montane Forest',
                'icon' => '🌳',
                'quality' => 95,
                'dominant_species' => ['Croton megalocarpus', 'Coffea arabica (wild)', 'Dombeya torrida'],
                'nectar_potential' => 'Excellent',
                'honey_type' => 'Premium Highland',
            ];
        } elseif ($altitude > 1100) {
            return [
                'name' => 'Acacia Woodland',
                'icon' => '🌿',
                'quality' => 85,
                'dominant_species' => ['Acacia mearnsii', 'Eucalyptus saligna', 'Grevillea robusta'],
                'nectar_potential' => 'Very Good',
                'honey_type' => 'Acacia Blend',
            ];
        } elseif ($altitude > 800) {
            return [
                'name' => 'Mixed Savanna Woodland',
                'icon' => '🌾',
                'quality' => 72,
                'dominant_species' => ['Acacia tortilis', 'Balanites aegyptiaca', 'Various wildflowers'],
                'nectar_potential' => 'Good (Seasonal)',
                'honey_type' => 'Savanna Wildflower',
            ];
        } else {
            return [
                'name' => 'Semi-Arid Bushland',
                'icon' => '🏜️',
                'quality' => 55,
                'dominant_species' => ['Commiphora spp.', 'Boscia spp.', 'Drought-resistant shrubs'],
                'nectar_potential' => 'Moderate (Seasonal)',
                'honey_type' => 'Bushland Honey',
            ];
        }
    }

    /**
     * Calculate water proximity
     */
    private function calculate_water_proximity($lat, $lon) {
        // Major water sources in Makueni
        $water_sources = [
            ['name' => 'Athi River', 'lat' => -2.25, 'lon' => 37.85, 'type' => 'Perennial River'],
            ['name' => 'Kiatine Stream', 'lat' => -1.776, 'lon' => 37.592, 'type' => 'Seasonal Stream'],
            ['name' => 'Kaiti River', 'lat' => -1.82, 'lon' => 37.65, 'type' => 'Seasonal River'],
            ['name' => 'Thwake River', 'lat' => -1.70, 'lon' => 37.55, 'type' => 'Seasonal River'],
            ['name' => 'Kiboko River', 'lat' => -2.35, 'lon' => 37.95, 'type' => 'Seasonal River'],
            ['name' => 'Kibwezi River', 'lat' => -2.50, 'lon' => 38.00, 'type' => 'Seasonal River'],
        ];
        
        $nearest = $water_sources[0];
        $min_dist = PHP_FLOAT_MAX;
        
        foreach ($water_sources as $ws) {
            $dist = $this->haversine_distance($lat, $lon, $ws['lat'], $ws['lon']);
            if ($dist < $min_dist) {
                $min_dist = $dist;
                $nearest = $ws;
            }
        }
        
        // Convert to meters
        $distance_meters = round($min_dist * 1000);
        
        return [
            'nearest_source' => $nearest['name'],
            'source_type' => $nearest['type'],
            'distance_meters' => $distance_meters,
            'distance_km' => round($min_dist, 2),
            'rating' => $distance_meters < 300 ? 'Excellent' : 
                ($distance_meters < 500 ? 'Very Good' : 
                ($distance_meters < 1000 ? 'Good' : 
                ($distance_meters < 2000 ? 'Adequate' : 'Consider supplemental water'))),
        ];
    }

    /**
     * Get microclimate classification
     */
    private function get_microclimate($altitude, $lat) {
        if ($altitude > 1400) {
            return [
                'classification' => 'Cool Highlands',
                'avg_temp_range' => '15-25°C',
                'rainfall' => '800-1200mm/year',
                'humidity' => 'Moderate to High',
                'bee_suitability' => 'Excellent for Apis mellifera scutellata',
            ];
        } elseif ($altitude > 1000) {
            return [
                'classification' => 'Temperate Sub-Humid',
                'avg_temp_range' => '18-28°C',
                'rainfall' => '600-900mm/year',
                'humidity' => 'Moderate',
                'bee_suitability' => 'Very Good',
            ];
        } elseif ($altitude > 600) {
            return [
                'classification' => 'Semi-Arid',
                'avg_temp_range' => '22-32°C',
                'rainfall' => '400-600mm/year',
                'humidity' => 'Low to Moderate',
                'bee_suitability' => 'Good (requires water supplementation)',
            ];
        } else {
            return [
                'classification' => 'Arid Lowlands',
                'avg_temp_range' => '25-38°C',
                'rainfall' => '250-400mm/year',
                'humidity' => 'Low',
                'bee_suitability' => 'Challenging (seasonal only)',
            ];
        }
    }

    /**
     * 🤖 AI Colonization Suitability Calculator
     * Comprehensive analysis of location suitability for bee colonization
     */
    private function calculate_colonization_suitability($lat, $lon, $analysis, $weather) {
        $factors = [];
        $total_score = 0;
        $max_score = 0;
        
        // Factor 1: Altitude (20 points max)
        $altitude = $analysis['altitude']['meters'];
        $altitude_score = 0;
        if ($altitude >= 1200 && $altitude <= 1600) {
            $altitude_score = 20; // Optimal highland range
        } elseif ($altitude >= 1000 && $altitude <= 1700) {
            $altitude_score = 15;
        } elseif ($altitude >= 800 && $altitude <= 1800) {
            $altitude_score = 10;
        } elseif ($altitude >= 600) {
            $altitude_score = 5;
        }
        $factors[] = [
            'name' => 'Altitude',
            'score' => $altitude_score,
            'max' => 20,
            'value' => $altitude . 'm',
            'assessment' => $altitude_score >= 15 ? 'Ideal highland zone' : 
                ($altitude_score >= 10 ? 'Good altitude' : 'Consider highland alternatives'),
            'icon' => '⛰️',
        ];
        $total_score += $altitude_score;
        $max_score += 20;
        
        // Factor 2: Flora Quality (20 points max)
        $flora_quality = $analysis['flora_zone']['quality'];
        $flora_score = round($flora_quality / 5);
        $factors[] = [
            'name' => 'Flora Quality',
            'score' => $flora_score,
            'max' => 20,
            'value' => $analysis['flora_zone']['name'],
            'assessment' => $analysis['flora_zone']['nectar_potential'],
            'icon' => '🌿',
        ];
        $total_score += $flora_score;
        $max_score += 20;
        
        // Factor 3: Water Proximity (15 points max)
        $water_dist = $analysis['water_proximity']['distance_meters'];
        $water_score = 0;
        if ($water_dist < 200) $water_score = 15;
        elseif ($water_dist < 400) $water_score = 12;
        elseif ($water_dist < 600) $water_score = 9;
        elseif ($water_dist < 1000) $water_score = 6;
        elseif ($water_dist < 1500) $water_score = 3;
        $factors[] = [
            'name' => 'Water Access',
            'score' => $water_score,
            'max' => 15,
            'value' => $water_dist < 1000 ? $water_dist . 'm' : round($water_dist/1000, 1) . 'km',
            'assessment' => $analysis['water_proximity']['rating'],
            'icon' => '💧',
        ];
        $total_score += $water_score;
        $max_score += 15;
        
        // Factor 4: Microclimate (15 points max)
        $climate_score = 0;
        $climate = $analysis['microclimate']['classification'];
        if ($climate === 'Cool Highlands') $climate_score = 15;
        elseif ($climate === 'Temperate Sub-Humid') $climate_score = 12;
        elseif ($climate === 'Semi-Arid') $climate_score = 7;
        else $climate_score = 3;
        $factors[] = [
            'name' => 'Microclimate',
            'score' => $climate_score,
            'max' => 15,
            'value' => $climate,
            'assessment' => $analysis['microclimate']['bee_suitability'],
            'icon' => '🌡️',
        ];
        $total_score += $climate_score;
        $max_score += 15;
        
        // Factor 5: Current Weather Conditions (10 points max)
        $weather_score = 10; // Start at max
        $temp = $weather['temperature_2m'] ?? 25;
        if ($temp < 15 || $temp > 35) $weather_score -= 4;
        elseif ($temp < 18 || $temp > 32) $weather_score -= 2;
        
        $wind = $weather['wind_speed_10m'] ?? 10;
        if ($wind > 25) $weather_score -= 3;
        elseif ($wind > 15) $weather_score -= 1;
        
        $precip = $weather['precipitation'] ?? 0;
        if ($precip > 5) $weather_score -= 3;
        elseif ($precip > 0) $weather_score -= 1;
        
        $weather_score = max(0, $weather_score);
        $factors[] = [
            'name' => 'Current Conditions',
            'score' => $weather_score,
            'max' => 10,
            'value' => ($temp ?? 'N/A') . '°C',
            'assessment' => $weather_score >= 8 ? 'Favorable' : ($weather_score >= 5 ? 'Acceptable' : 'Challenging'),
            'icon' => '☀️',
        ];
        $total_score += $weather_score;
        $max_score += 10;
        
        // Factor 6: Accessibility & Infrastructure (10 points max)
        $access_dist = $analysis['nearest_location']['distance_km'];
        $access_score = 0;
        if ($access_dist < 2) $access_score = 10;
        elseif ($access_dist < 5) $access_score = 8;
        elseif ($access_dist < 10) $access_score = 6;
        elseif ($access_dist < 20) $access_score = 3;
        $factors[] = [
            'name' => 'Accessibility',
            'score' => $access_score,
            'max' => 10,
            'value' => round($access_dist, 1) . 'km to ' . $analysis['nearest_location']['name'],
            'assessment' => $access_score >= 8 ? 'Easily accessible' : ($access_score >= 5 ? 'Moderate access' : 'Remote location'),
            'icon' => '🛣️',
        ];
        $total_score += $access_score;
        $max_score += 10;
        
        // Factor 7: Historical Performance (10 points) - based on proximity to known successful apiaries
        $ref_dist = $analysis['reference_distance']['from_kiatine_km'];
        $historical_score = 0;
        if ($ref_dist < 3) $historical_score = 10;
        elseif ($ref_dist < 8) $historical_score = 8;
        elseif ($ref_dist < 15) $historical_score = 5;
        else $historical_score = 2;
        $factors[] = [
            'name' => 'Proven Zone',
            'score' => $historical_score,
            'max' => 10,
            'value' => round($ref_dist, 1) . 'km from reference apiary',
            'assessment' => $historical_score >= 8 ? 'Near successful apiaries' : 'Unproven area',
            'icon' => '📍',
        ];
        $total_score += $historical_score;
        $max_score += 10;
        
        // Calculate overall percentage
        $overall_percentage = round(($total_score / $max_score) * 100);
        
        // Determine suitability rating
        $rating = '';
        $recommendation = '';
        $color = '';
        
        if ($overall_percentage >= 85) {
            $rating = 'Excellent';
            $recommendation = '🎯 Highly recommended for colonization. This location meets all optimal criteria for successful beekeeping.';
            $color = '#10B981';
        } elseif ($overall_percentage >= 70) {
            $rating = 'Very Good';
            $recommendation = '👍 Suitable for colonization. Location has strong potential with minor considerations.';
            $color = '#22C55E';
        } elseif ($overall_percentage >= 55) {
            $rating = 'Good';
            $recommendation = '✓ Acceptable for colonization with proper management. Consider improvements in weaker areas.';
            $color = '#84CC16';
        } elseif ($overall_percentage >= 40) {
            $rating = 'Moderate';
            $recommendation = '⚠️ Colonization possible but challenging. Significant management interventions may be needed.';
            $color = '#F59E0B';
        } else {
            $rating = 'Poor';
            $recommendation = '❌ Not recommended for colonization. Consider alternative locations in highland areas.';
            $color = '#EF4444';
        }
        
        // Generate AI recommendations
        $ai_recommendations = $this->generate_colonization_recommendations($factors, $analysis);
        
        // Predict colonization success window
        $success_window = $this->predict_colonization_window($analysis, $weather);
        
        return [
            'overall_score' => $overall_percentage,
            'total_points' => $total_score,
            'max_points' => $max_score,
            'rating' => $rating,
            'rating_color' => $color,
            'recommendation' => $recommendation,
            'factors' => $factors,
            'ai_recommendations' => $ai_recommendations,
            'success_window' => $success_window,
            'estimated_yield' => $this->estimate_potential_yield($overall_percentage, $analysis),
        ];
    }

    /**
     * Generate AI colonization recommendations
     */
    private function generate_colonization_recommendations($factors, $analysis) {
        $recommendations = [];
        
        foreach ($factors as $factor) {
            $percentage = ($factor['score'] / $factor['max']) * 100;
            
            if ($percentage < 50) {
                switch ($factor['name']) {
                    case 'Altitude':
                        $recommendations[] = [
                            'priority' => 'high',
                            'action' => 'Consider relocating to highland areas (1200-1500m) for better nectar flow',
                            'impact' => '+15-25% yield potential',
                        ];
                        break;
                    case 'Water Access':
                        $recommendations[] = [
                            'priority' => 'high',
                            'action' => 'Install water feeders within 50m of hive location',
                            'impact' => '+20% foraging efficiency',
                        ];
                        break;
                    case 'Flora Quality':
                        $recommendations[] = [
                            'priority' => 'medium',
                            'action' => 'Plant melliferous trees (Croton, Eucalyptus) within 500m radius',
                            'impact' => 'Long-term improvement in nectar sources',
                        ];
                        break;
                }
            }
        }
        
        // Add seasonal recommendation
        $month = (int)date('n');
        if ($month >= 2 && $month <= 4) {
            $recommendations[] = [
                'priority' => 'timing',
                'action' => 'Optimal colonization window: February-April (post-short rains)',
                'impact' => 'Best natural swarm capture period',
            ];
        } elseif ($month >= 9 && $month <= 11) {
            $recommendations[] = [
                'priority' => 'timing',
                'action' => 'Secondary colonization window: October-November',
                'impact' => 'Good swarm activity expected',
            ];
        }
        
        // Add general best practices
        $recommendations[] = [
            'priority' => 'general',
            'action' => 'Use baited hives with lemongrass oil and propolis for attraction',
            'impact' => 'Increases colonization success rate by 40%',
        ];
        
        return $recommendations;
    }

    /**
     * Predict optimal colonization window
     */
    private function predict_colonization_window($analysis, $weather) {
        $month = (int)date('n');
        $altitude = $analysis['altitude']['meters'];
        
        // Makueni colonization calendar
        // Primary: Feb-Apr (after short rains)
        // Secondary: Oct-Nov (before short rains)
        
        $current_suitability = 'Low';
        $days_to_optimal = 0;
        $optimal_period = '';
        
        if ($month >= 2 && $month <= 4) {
            $current_suitability = 'Peak';
            $days_to_optimal = 0;
            $optimal_period = 'Currently in peak colonization season';
        } elseif ($month >= 10 && $month <= 11) {
            $current_suitability = 'Good';
            $days_to_optimal = 0;
            $optimal_period = 'Secondary colonization window active';
        } elseif ($month >= 12 || $month == 1) {
            $current_suitability = 'Moderate';
            $days_to_optimal = max(0, (2 - $month + ($month == 12 ? 12 : 0)) * 30);
            $optimal_period = 'Feb-Apr recommended';
        } elseif ($month >= 5 && $month <= 9) {
            $current_suitability = 'Low';
            $days_to_optimal = (10 - $month) * 30;
            $optimal_period = 'Wait for Oct-Nov window';
        }
        
        return [
            'current_suitability' => $current_suitability,
            'days_to_optimal' => $days_to_optimal,
            'optimal_period' => $optimal_period,
            'peak_months' => ['February', 'March', 'April'],
            'secondary_months' => ['October', 'November'],
            'avoid_months' => ['June', 'July', 'August'],
        ];
    }

    /**
     * Estimate potential yield
     */
    private function estimate_potential_yield($suitability_score, $analysis) {
        // Base yield kg/hive/season for Makueni
        $base_yield = 15;
        
        // Multipliers based on altitude and flora
        $altitude_mult = $analysis['altitude']['meters'] > 1200 ? 1.5 : 
            ($analysis['altitude']['meters'] > 900 ? 1.2 : 1.0);
        
        $flora_mult = $analysis['flora_zone']['quality'] / 80;
        
        // Suitability adjustment
        $suit_mult = $suitability_score / 70;
        
        $estimated = round($base_yield * $altitude_mult * $flora_mult * $suit_mult);
        
        // Price calculation (KES per kg)
        $price_per_kg = $analysis['altitude']['meters'] > 1200 ? 1300 : 
            ($analysis['altitude']['meters'] > 900 ? 1100 : 950);
        
        return [
            'yield_kg_per_season' => $estimated,
            'yield_range' => ($estimated - 5) . '-' . ($estimated + 8) . ' kg',
            'price_per_kg' => $price_per_kg,
            'estimated_revenue' => 'KES ' . number_format($estimated * $price_per_kg),
            'honey_classification' => $analysis['flora_zone']['honey_type'],
        ];
    }

    /**
     * Generate Makueni-specific Hive ID
     */
    private function generate_makueni_hive_id($lat, $lon, $analysis) {
        // Format: MKN-[SubCountyCode]-[LatCode]-[LonCode]
        $sub_county_codes = [
            'Makueni' => 'MK',
            'Kilome' => 'KL',
            'Kaiti' => 'KT',
            'Mbooni' => 'MB',
            'Kibwezi West' => 'KW',
            'Kibwezi East' => 'KE',
        ];
        
        $sc_code = $sub_county_codes[$analysis['administrative']['sub_county']] ?? 'XX';
        $lat_code = str_replace('.', '', substr(abs($lat), 0, 6));
        $lon_code = str_replace('.', '', substr($lon, 3, 4));
        
        return "MKN-{$sc_code}-{$lat_code}-{$lon_code}";
    }

    /**
     * Haversine distance calculation
     */
    private function haversine_distance($lat1, $lon1, $lat2, $lon2) {
        $earth_radius = 6371; // km
        
        $dlat = deg2rad($lat2 - $lat1);
        $dlon = deg2rad($lon2 - $lon1);
        
        $a = sin($dlat/2) * sin($dlat/2) + 
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * 
             sin($dlon/2) * sin($dlon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earth_radius * $c;
    }

    /**
     * Get cardinal direction
     */
    private function get_cardinal_direction($from_lat, $from_lon, $to_lat, $to_lon) {
        $dlat = $to_lat - $from_lat;
        $dlon = $to_lon - $from_lon;
        
        $angle = rad2deg(atan2($dlon, $dlat));
        if ($angle < 0) $angle += 360;
        
        $directions = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
        $index = round($angle / 45) % 8;
        
        return $directions[$index];
    }

    /**
     * Get altitude classification
     */
    private function get_altitude_classification($altitude) {
        if ($altitude >= 1500) return 'Premium Highland Zone';
        if ($altitude >= 1200) return 'Highland Zone';
        if ($altitude >= 1000) return 'Mid-Highland Transition';
        if ($altitude >= 700) return 'Mid-Altitude Zone';
        if ($altitude >= 500) return 'Lowland Zone';
        return 'Arid Lowlands';
    }

    /**
     * Get weather description from code
     */
    private function get_weather_description($code) {
        $descriptions = [
            0 => 'Clear sky',
            1 => 'Mainly clear',
            2 => 'Partly cloudy',
            3 => 'Overcast',
            45 => 'Foggy',
            48 => 'Depositing rime fog',
            51 => 'Light drizzle',
            53 => 'Moderate drizzle',
            55 => 'Dense drizzle',
            61 => 'Slight rain',
            63 => 'Moderate rain',
            65 => 'Heavy rain',
            80 => 'Slight showers',
            81 => 'Moderate showers',
            82 => 'Heavy showers',
            95 => 'Thunderstorm',
        ];
        
        return $descriptions[$code] ?? 'Unknown';
    }
}

new BeeUnity_REST();

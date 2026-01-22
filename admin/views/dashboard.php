<?php
/**
 * Dashboard View - Full Screen Modern Design
 */

if (!defined('ABSPATH')) exit;

$hives = BEEUNITY_HIVES;
$last_sync = get_option('beeunity_last_sync', 'Never');
?>

<div class="wrap beeunity-dashboard beeunity-fullscreen-dashboard">
    <!-- Full Screen Header -->
    <div class="fullscreen-header">
        <h1 class="dashboard-title"><?php _e('BeeUnity Dashboard', 'beeunity'); ?></h1>
        <div class="header-actions">
            <button class="btn-fullscreen" id="toggle-fullscreen">
                <span class="dashicons dashicons-fullscreen-alt"></span>
            </button>
        </div>
    </div>
    
    <div class="beeunity-header">
        <div class="beeunity-stats">
            <div class="stat-card">
                <h3><?php _e('Total Hives', 'beeunity'); ?></h3>
                <p class="stat-number"><?php echo count($hives); ?></p>
            </div>
            <div class="stat-card">
                <h3><?php _e('Last Data Sync', 'beeunity'); ?></h3>
                <p class="stat-text"><?php echo esc_html($last_sync); ?></p>
            </div>
            <div class="stat-card">
                <h3><?php _e('Active Alerts', 'beeunity'); ?></h3>
                <p class="stat-number alert">0</p>
            </div>
        </div>
    </div>
    
    <div class="beeunity-content">
        <div class="content-left">
            <!-- Hive Health Overview - WORLD CLASS -->
            <div class="beeunity-card hive-health-overview">
                <div class="health-header">
                    <h2><?php _e('Colony Health Intelligence', 'beeunity'); ?></h2>
                    <div class="health-sync-info">
                        <span class="sync-status">
                            <span class="pulse"></span> 
                            <?php _e('Live', 'beeunity'); ?>
                        </span>
                    </div>
                </div>
                
                <!-- Health Summary Dashboard -->
                <div class="health-summary-grid">
                    <!-- Overall Health Score -->
                    <div class="health-metric overall-health">
                        <div class="metric-gauge">
                            <svg viewBox="0 0 200 120" class="gauge-chart">
                                <defs>
                                    <linearGradient id="gaugeGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" style="stop-color:#ef4444;stop-opacity:1" />
                                        <stop offset="50%" style="stop-color:#f59e0b;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#22c55e;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <path d="M 20 100 A 80 80 0 0 1 180 100" stroke="url(#gaugeGradient)" stroke-width="12" fill="none" stroke-linecap="round"/>
                                <path d="M 20 100 A 80 80 0 0 1 180 100" stroke="#e5e7eb" stroke-width="12" fill="none" stroke-linecap="round" opacity="0.2"/>
                                <line x1="100" y1="100" x2="100" y2="30" stroke="#0f172a" stroke-width="3" class="gauge-needle"/>
                            </svg>
                            <div class="gauge-value">
                                <span class="score" id="overall-score">78</span>
                                <span class="score-label">/100</span>
                            </div>
                        </div>
                        <h3><?php _e('Overall Health', 'beeunity'); ?></h3>
                        <div class="status-indicator good">
                            <span class="status-dot"></span>
                            <span class="status-text"><?php _e('Excellent', 'beeunity'); ?></span>
                        </div>
                        <p class="metric-insight"><?php _e('All hives performing within optimal parameters', 'beeunity'); ?></p>
                    </div>

                    <!-- Population Strength -->
                    <div class="health-metric">
                        <div class="metric-icon">
                            <svg class="icon-bee" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" fill="#FCD34D" stroke="#F59E0B" stroke-width="2"/>
                                <ellipse cx="12" cy="12" rx="5" ry="6" fill="#FCD34D"/>
                                <circle cx="8" cy="10" r="1" fill="#000"/>
                                <circle cx="16" cy="10" r="1" fill="#000"/>
                                <path d="M 8 6 Q 10 4 12 4 Q 14 4 16 6" stroke="#666" stroke-width="1" fill="none"/>
                            </svg>
                        </div>
                        <h3><?php _e('Population Strength', 'beeunity'); ?></h3>
                        <div class="metric-value-large" id="population-strength">45,000</div>
                        <div class="metric-comparison">
                            <span class="trend-arrow up">↑</span>
                            <span class="trend-text"><?php _e('12% from last week', 'beeunity'); ?></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 85%; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>
                        </div>
                    </div>

                    <!-- Queen Health Status -->
                    <div class="health-metric">
                        <div class="metric-icon">
                            <svg class="icon-queen" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="5" fill="#EC4899" stroke="#BE185D" stroke-width="2"/>
                                <path d="M 7 13 L 12 20 L 17 13 Z" fill="#EC4899" stroke="#BE185D" stroke-width="2"/>
                                <circle cx="10" cy="6" r="1.5" fill="#FFD700"/>
                                <circle cx="14" cy="6" r="1.5" fill="#FFD700"/>
                            </svg>
                        </div>
                        <h3><?php _e('Queen Status', 'beeunity'); ?></h3>
                        <div class="metric-value-large status-badge-good">
                            <?php _e('Active', 'beeunity'); ?>
                        </div>
                        <p class="metric-detail"><?php _e('Detected in 8 of 9 hives', 'beeunity'); ?></p>
                        <div class="detection-dots">
                            <span class="dot detected" title="Hive 1"></span>
                            <span class="dot detected" title="Hive 2"></span>
                            <span class="dot detected" title="Hive 3"></span>
                            <span class="dot detected" title="Hive 4"></span>
                            <span class="dot detected" title="Hive 5"></span>
                            <span class="dot detected" title="Hive 6"></span>
                            <span class="dot detected" title="Hive 7"></span>
                            <span class="dot detected" title="Hive 8"></span>
                            <span class="dot missing" title="Hive 9"></span>
                        </div>
                    </div>

                    <!-- Disease & Pest Risk -->
                    <div class="health-metric">
                        <div class="metric-icon">
                            <svg class="icon-pest" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" fill="#FEE2E2" stroke="#EF4444" stroke-width="2"/>
                                <circle cx="9" cy="10" r="2" fill="#EF4444"/>
                                <circle cx="15" cy="10" r="2" fill="#EF4444"/>
                                <path d="M 8 14 Q 12 16 16 14" stroke="#EF4444" stroke-width="1.5" fill="none"/>
                            </svg>
                        </div>
                        <h3><?php _e('Pest & Disease Risk', 'beeunity'); ?></h3>
                        <div class="metric-value-large" id="risk-level">LOW</div>
                        <div class="risk-breakdown">
                            <div class="risk-item">
                                <span class="risk-name"><?php _e('Varroa', 'beeunity'); ?></span>
                                <div class="risk-bar low">1%</div>
                            </div>
                            <div class="risk-item">
                                <span class="risk-name"><?php _e('EFB', 'beeunity'); ?></span>
                                <div class="risk-bar low">2%</div>
                            </div>
                            <div class="risk-item">
                                <span class="risk-name"><?php _e('SHB', 'beeunity'); ?></span>
                                <div class="risk-bar low">3%</div>
                            </div>
                        </div>
                    </div>

                    <!-- Nectar & Honey Storage -->
                    <div class="health-metric">
                        <div class="metric-icon">
                            <svg class="icon-honey" viewBox="0 0 24 24">
                                <path d="M 8 6 L 8 18 Q 8 20 10 20 L 14 20 Q 16 20 16 18 L 16 6" fill="#FCD34D" stroke="#F59E0B" stroke-width="1.5"/>
                                <line x1="9" y1="10" x2="15" y2="10" stroke="#F59E0B" stroke-width="1"/>
                                <line x1="9" y1="14" x2="15" y2="14" stroke="#F59E0B" stroke-width="1"/>
                            </svg>
                        </div>
                        <h3><?php _e('Honey Storage', 'beeunity'); ?></h3>
                        <div class="metric-value-large" id="honey-storage">68%</div>
                        <p class="metric-detail"><?php _e('Frames capped and ready', 'beeunity'); ?></p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 68%; background: linear-gradient(90deg, #FCD34D, #F59E0B);"></div>
                        </div>
                    </div>

                    <!-- Environmental Conditions -->
                    <div class="health-metric">
                        <div class="metric-icon">
                            <svg class="icon-weather" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="7" fill="#FCD34D" stroke="#F59E0B" stroke-width="1.5"/>
                                <path d="M 6 15 Q 4 15 4 17 Q 4 18.5 5.5 18.5 L 18.5 18.5 Q 20 18.5 20 17 Q 20 15 18 15" fill="#E0F2FE" stroke="#0EA5E9" stroke-width="1.5"/>
                                <line x1="12" y1="18" x2="12" y2="20" stroke="#0EA5E9" stroke-width="1"/>
                            </svg>
                        </div>
                        <h3><?php _e('Environmental Index', 'beeunity'); ?></h3>
                        <div class="metric-value-large" id="environment-index">OPTIMAL</div>
                        <div class="environment-metrics">
                            <div class="env-metric">
                                <span class="env-label"><?php _e('Temp', 'beeunity'); ?></span>
                                <span class="env-value">24°C</span>
                            </div>
                            <div class="env-metric">
                                <span class="env-label"><?php _e('RH', 'beeunity'); ?></span>
                                <span class="env-value">68%</span>
                            </div>
                            <div class="env-metric">
                                <span class="env-label"><?php _e('Forage', 'beeunity'); ?></span>
                                <span class="env-value">GOOD</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hive-by-Hive Mini Status -->
                <div class="hive-mini-status">
                    <h3><?php _e('Individual Hive Status', 'beeunity'); ?></h3>
                    <div class="hive-status-grid">
                        <?php for ($i = 1; $i <= 9; $i++): ?>
                        <div class="hive-mini-card status-excellent" data-hive-id="<?php echo $i; ?>">
                            <div class="hive-name">H<?php echo $i; ?></div>
                            <div class="hive-score">
                                <span class="hive-health-bar">
                                    <span class="hive-health-fill" style="width: <?php echo (75 + rand(-15, 20)); ?>%;"></span>
                                </span>
                            </div>
                            <div class="hive-status-badge">
                                <svg class="status-icon" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" fill="#22c55e" opacity="0.2" stroke="#22c55e" stroke-width="2"/>
                                    <path d="M 9 12 L 11 14 L 15 10" stroke="#22c55e" stroke-width="2" fill="none" stroke-linecap="round"/>
                                </svg>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Critical Alerts Alert Band -->
                <div class="health-alerts-band">
                    <h3><?php _e('⚠️ Critical Alerts', 'beeunity'); ?></h3>
                    <div class="alerts-container">
                        <div class="alert-item alert-info">
                            <span class="alert-time">2 hours ago</span>
                            <span class="alert-message"><?php _e('Hive 9: Queen not detected - Monitor closely', 'beeunity'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Health Recommendations -->
                <div class="health-recommendations">
                    <h3><?php _e('🎯 Recommended Actions', 'beeunity'); ?></h3>
                    <div class="recommendations-list">
                        <div class="recommendation-item">
                            <span class="rec-priority high">HIGH</span>
                            <span class="rec-text"><?php _e('Introduce new queen to Hive 9 - Current status uncertain', 'beeunity'); ?></span>
                            <a href="#" class="rec-action"><?php _e('View Details', 'beeunity'); ?></a>
                        </div>
                        <div class="recommendation-item">
                            <span class="rec-priority medium">MEDIUM</span>
                            <span class="rec-text"><?php _e('Hive 3: Honey storage at 88% - Consider harvesting in 7-10 days', 'beeunity'); ?></span>
                            <a href="#" class="rec-action"><?php _e('Schedule Harvest', 'beeunity'); ?></a>
                        </div>
                        <div class="recommendation-item">
                            <span class="rec-priority low">LOW</span>
                            <span class="rec-text"><?php _e('Routine maintenance - Check mite traps across all hives', 'beeunity'); ?></span>
                            <a href="#" class="rec-action"><?php _e('Schedule', 'beeunity'); ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hive Map -->
            <div class="beeunity-card">
                <h2><?php _e('Hive Locations - Makueni County', 'beeunity'); ?></h2>
                <div id="beeunity-map" style="height: 500px; width: 100%;"></div>
            </div>
            
            <!-- Recent Predictions -->
            <div class="beeunity-card">
                <h2><?php _e('Recent Predictions', 'beeunity'); ?></h2>
                <div id="recent-predictions">
                    <p><?php _e('Loading predictions...', 'beeunity'); ?></p>
                </div>
            </div>
        </div>
        
        <div class="content-right">
            <!-- Quick Actions -->
            <div class="beeunity-card">
                <h2><?php _e('Quick Actions', 'beeunity'); ?></h2>
                <div class="quick-actions">
                    <button class="button button-primary" id="sync-data-btn">
                        <span class="dashicons dashicons-update"></span>
                        <?php _e('Sync Data Now', 'beeunity'); ?>
                    </button>
                    <button class="button" id="train-models-btn">
                        <span class="dashicons dashicons-analytics"></span>
                        <?php _e('Train ML Models', 'beeunity'); ?>
                    </button>
                    <a href="<?php echo admin_url('admin.php?page=beeunity-predictions'); ?>" class="button">
                        <span class="dashicons dashicons-chart-line"></span>
                        <?php _e('View Predictions', 'beeunity'); ?>
                    </a>
                </div>
            </div>
            
            <!-- Alerts & Notifications -->
            <div class="beeunity-card">
                <h2><?php _e('Alerts & Notifications', 'beeunity'); ?></h2>
                <div id="alerts-list">
                    <p><?php _e('No active alerts', 'beeunity'); ?></p>
                </div>
            </div>
            
            <!-- Weather Overview -->
            <div class="beeunity-card">
                <h2><?php _e('Current Weather - Makueni', 'beeunity'); ?></h2>
                <div id="weather-widget">
                    <p><?php _e('Loading weather...', 'beeunity'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Auto-activate fullscreen mode
    $('body').addClass('fullscreen-active');
    
    // Add fade-in animation to cards
    $('.beeunity-card, .stat-card').addClass('fade-in');
    
    // Initialize map - centered on Hive 6 (Central Beehive Location)
    const map = L.map('beeunity-map').setView([-1.773918, 37.591284], 17);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add hive markers
    const hives = <?php echo json_encode($hives); ?>;
    Object.keys(hives).forEach(function(hiveId) {
        const hive = hives[hiveId];
        const marker = L.marker([hive.lat, hive.lon]).addTo(map);
        marker.bindPopup(`<strong>${hive.name}</strong><br>
            <a href="admin.php?page=beeunity-hives&hive=${hiveId}">View Details</a>`);
    });

    // Key corridors and towns (GPS insights)
    const corridorPoints = [
        { name: 'Kasikeu', lat: -1.94806, lon: 37.38500 },
        { name: 'Wote', lat: -1.7808, lon: 37.6288 },
        { name: 'Kaiti Corridor', lat: -1.75723, lon: 37.70184 },
        { name: 'Kilungu Corridor', lat: -1.80, lon: 37.3667 },
        { name: 'Mbooni Corridor', lat: -1.6666, lon: 37.45 },
        { name: 'Kathonzweni', lat: -1.91375, lon: 37.73188 },
        { name: 'Kibwezi', lat: -2.40935, lon: 37.96631 },
        { name: 'Kiatine', lat: -1.773918, lon: 37.591284 }
    ];

    corridorPoints.forEach(point => {
        const marker = L.circleMarker([point.lat, point.lon], {
            radius: 6,
            color: '#0f172a',
            weight: 2,
            fillColor: '#22c55e',
            fillOpacity: 0.85
        }).addTo(map);

        marker.bindTooltip(point.name, {
            permanent: true,
            direction: 'top',
            offset: [0, -8],
            className: 'beeunity-corridor-label'
        });

        marker.bindPopup(
            `<strong>${point.name}</strong><br>` +
            `Lat: ${point.lat.toFixed(5)}<br>` +
            `Lon: ${point.lon.toFixed(5)}`
        );
    });
    
    // AI-optimized beekeeping points (real NDVI + weather records)
    fetchOptimalPoints();
    
    // Sync data button
    $('#sync-data-btn').on('click', function() {
        $(this).prop('disabled', true).text('<?php _e('Syncing...', 'beeunity'); ?>');
        $(this).addClass('loading');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'beeunity_sync_data',
                nonce: beeunityAdmin.nonce
            },
            success: function(response) {
                if (response.success) {
                    alert('<?php _e('Data synced successfully!', 'beeunity'); ?>');
                    location.reload();
                } else {
                    alert('<?php _e('Error syncing data', 'beeunity'); ?>');
                }
            },
            complete: function() {
                $('#sync-data-btn').removeClass('loading').prop('disabled', false).html('<span class="dashicons dashicons-update"></span><?php _e('Sync Data Now', 'beeunity'); ?>');
            }
        });
    });
    
    // Load current weather
    loadCurrentWeather();
    
    function loadCurrentWeather() {
        // Use first hive location
        const hive = hives[1];
        $.ajax({
            url: `https://api.open-meteo.com/v1/forecast?latitude=${hive.lat}&longitude=${hive.lon}&current=temperature_2m,relative_humidity_2m,precipitation,windspeed_10m&timezone=Africa/Nairobi`,
            success: function(data) {
                if (data.current) {
                    const current = data.current;
                    $('#weather-widget').html(`
                        <div class="weather-info">
                            <p><strong><?php _e('Temperature:', 'beeunity'); ?></strong> ${current.temperature_2m}°C</p>
                            <p><strong><?php _e('Humidity:', 'beeunity'); ?></strong> ${current.relative_humidity_2m}%</p>
                            <p><strong><?php _e('Wind Speed:', 'beeunity'); ?></strong> ${current.windspeed_10m} km/h</p>
                            <p><strong><?php _e('Precipitation:', 'beeunity'); ?></strong> ${current.precipitation} mm</p>
                        </div>
                    `);
                }
            }
        });
    }

    function fetchOptimalPoints() {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'beeunity_get_optimal_points',
                nonce: beeunityAdmin.nonce
            },
            success: function(response) {
                if (!response || !response.success || !Array.isArray(response.data.points)) {
                    return;
                }
                renderOptimalPoints(response.data.points);
            }
        });
    }

    function renderOptimalPoints(points) {
        points.forEach(point => {
            const marker = L.circleMarker([point.lat, point.lon], {
                radius: 8,
                color: point.color,
                weight: 2,
                fillColor: point.color,
                fillOpacity: 0.85
            }).addTo(map);

            marker.bindTooltip(
                `${point.name} • ${point.score}%`,
                { permanent: true, direction: 'right', offset: [10, 0], className: 'beeunity-optimal-label' }
            );

            marker.bindPopup(
                `<strong>${point.name}</strong><br>` +
                `AI Suitability: ${point.score}%<br>` +
                `NDVI: ${point.ndvi} (${point.ndvi_date})<br>` +
                `Temp: ${point.temp}°C • Wind: ${point.wind} km/h<br>` +
                `Humidity: ${point.humidity}% • Rain: ${point.rain} mm<br>` +
                `Weather Date: ${point.weather_date}`
            );
        });
    }
});
</script>

<style>
/* ===============================================
   WORLD-CLASS HIVE HEALTH OVERVIEW STYLES
   =============================================== */
.beeunity-optimal-label {
    background: rgba(15, 23, 42, 0.85);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 4px 8px;
    font-size: 11px;
    font-weight: 600;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.2);
}

.beeunity-optimal-label::before {
    border-right-color: rgba(15, 23, 42, 0.85);
}

.beeunity-corridor-label {
    background: rgba(15, 23, 42, 0.8);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 4px 8px;
    font-size: 11px;
    font-weight: 600;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.2);
}

.beeunity-corridor-label::before {
    border-right-color: rgba(15, 23, 42, 0.8);
}

.hive-health-overview {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08), 0 1px 3px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    position: relative;
}

.health-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 2px solid #e2e8f0;
    background: white;
}

.health-header h2 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -0.5px;
}

.health-sync-info {
    display: flex;
    align-items: center;
    gap: 8px;
}

.sync-status {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: #f0fdf4;
    color: #166534;
    font-weight: 600;
    font-size: 12px;
    border-radius: 20px;
}

.pulse {
    width: 8px;
    height: 8px;
    background: #22c55e;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.2); }
}

/* Health Summary Grid */
.health-summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    padding: 25px;
}

.health-metric {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.health-metric:hover {
    border-color: #cbd5e1;
    box-shadow: 0 8px 16px rgba(15, 23, 42, 0.06);
    transform: translateY(-2px);
}

.health-metric h3 {
    margin: 0 0 10px;
    font-size: 14px;
    font-weight: 600;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.health-metric.overall-health {
    grid-column: 1 / span 1;
    border: 2px solid #3b82f6;
    background: linear-gradient(135deg, #f0f9ff 0%, #f8fafc 100%);
}

.metric-gauge {
    position: relative;
    margin-bottom: 15px;
}

.gauge-chart {
    width: 100%;
    height: 140px;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.05));
}

.gauge-value {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}

.score {
    display: block;
    font-size: 32px;
    font-weight: 700;
    color: #3b82f6;
    line-height: 1;
}

.score-label {
    display: block;
    font-size: 12px;
    color: #94a3b8;
    margin-top: 4px;
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    margin: 10px 0;
}

.status-indicator.good {
    background: #f0fdf4;
    color: #166534;
}

.status-indicator.warning {
    background: #fefce8;
    color: #854d0e;
}

.status-indicator.critical {
    background: #fef2f2;
    color: #991b1b;
}

.status-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: currentColor;
    animation: statusBlink 2s infinite;
}

@keyframes statusBlink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.metric-insight {
    margin: 10px 0 0;
    font-size: 12px;
    color: #64748b;
    line-height: 1.5;
}

.metric-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border-radius: 12px;
}

.metric-icon svg {
    width: 100%;
    height: 100%;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.05));
}

.metric-value-large {
    font-size: 28px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.2;
    margin: 10px 0;
    letter-spacing: -0.5px;
}

.status-badge-good {
    display: inline-block;
    padding: 8px 14px;
    background: #f0fdf4;
    color: #166534;
    border-radius: 8px;
    font-weight: 600;
}

.metric-detail {
    margin: 8px 0;
    font-size: 12px;
    color: #64748b;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background: #e2e8f0;
    border-radius: 4px;
    overflow: hidden;
    margin-top: 10px;
}

.progress-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 0.6s ease;
}

.detection-dots {
    display: flex;
    gap: 6px;
    margin-top: 10px;
    flex-wrap: wrap;
}

.dot {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8px;
    font-weight: 600;
    transition: all 0.3s;
    cursor: pointer;
}

.dot.detected {
    background: #f0fdf4;
    border-color: #22c55e;
    color: #22c55e;
    box-shadow: 0 0 8px rgba(34, 197, 94, 0.2);
}

.dot.missing {
    background: #fef2f2;
    border-color: #f59e0b;
    color: #ea580c;
    box-shadow: 0 0 8px rgba(245, 158, 11, 0.2);
}

.metric-comparison {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    margin: 8px 0;
}

.trend-arrow {
    font-weight: 700;
    font-size: 14px;
}

.trend-arrow.up {
    color: #22c55e;
}

.trend-arrow.down {
    color: #ef4444;
}

.trend-text {
    color: #22c55e;
    font-weight: 600;
}

.risk-breakdown {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
}

.risk-item {
    display: grid;
    grid-template-columns: 60px 1fr;
    gap: 8px;
    align-items: center;
}

.risk-name {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
}

.risk-bar {
    height: 20px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 6px;
    font-size: 10px;
    font-weight: 600;
    color: white;
    background: linear-gradient(90deg, #ef4444, #f87171);
    transition: all 0.3s;
}

.risk-bar.low {
    background: linear-gradient(90deg, #22c55e, #4ade80);
}

.risk-bar.medium {
    background: linear-gradient(90deg, #f59e0b, #fbbf24);
}

.risk-bar.high {
    background: linear-gradient(90deg, #ef4444, #f87171);
}

.environment-metrics {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-top: 12px;
}

.env-metric {
    background: #f8fafc;
    padding: 8px;
    border-radius: 8px;
    text-align: center;
}

.env-label {
    display: block;
    font-size: 10px;
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.env-value {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-top: 3px;
}

.hive-mini-status {
    padding: 25px;
    border-top: 2px solid #e2e8f0;
    background: white;
}

.hive-mini-status h3 {
    margin: 0 0 15px;
    font-size: 14px;
    font-weight: 600;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hive-status-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
    gap: 12px;
}

.hive-mini-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px;
    text-align: center;
    transition: all 0.3s;
    cursor: pointer;
    position: relative;
}

.hive-mini-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    transform: translateY(-2px);
}

.hive-mini-card.status-excellent {
    border-color: #bbf7d0;
    background: #f0fdf4;
}

.hive-name {
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
}

.hive-score {
    margin-bottom: 8px;
}

.hive-health-bar {
    display: block;
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    overflow: hidden;
}

.hive-health-fill {
    display: block;
    height: 100%;
    background: linear-gradient(90deg, #22c55e, #16a34a);
    border-radius: 3px;
    transition: width 0.4s ease;
}

.hive-status-badge {
    position: absolute;
    top: 4px;
    right: 4px;
    width: 16px;
    height: 16px;
}

.status-icon {
    width: 100%;
    height: 100%;
}

.health-alerts-band {
    padding: 20px 25px;
    background: #fffbeb;
    border-top: 1px solid #fde68a;
    border-bottom: 1px solid #fde68a;
}

.health-alerts-band h3 {
    margin: 0 0 12px;
    font-size: 13px;
    font-weight: 600;
    color: #854d0e;
}

.alerts-container {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.alert-item {
    padding: 10px 12px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
}

.alert-item.alert-info {
    background: #fef3c7;
    color: #854d0e;
    border-left: 3px solid #f59e0b;
}

.alert-item.alert-warning {
    background: #fecaca;
    color: #991b1b;
    border-left: 3px solid #ef4444;
}

.alert-time {
    font-weight: 600;
    opacity: 0.8;
}

.alert-message {
    flex: 1;
}

.health-recommendations {
    padding: 25px;
    background: white;
    border-top: 2px solid #e2e8f0;
}

.health-recommendations h3 {
    margin: 0 0 15px;
    font-size: 14px;
    font-weight: 600;
    color: #475569;
}

.recommendations-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.recommendation-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-left: 3px solid #3b82f6;
    border-radius: 8px;
    transition: all 0.3s;
}

.recommendation-item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
}

.rec-priority {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
    flex-shrink: 0;
}

.rec-priority.high {
    background: #fecaca;
    color: #991b1b;
    border-left-color: #ef4444;
}

.rec-priority.medium {
    background: #fde68a;
    color: #854d0e;
    border-left-color: #f59e0b;
}

.rec-priority.low {
    background: #dbeafe;
    color: #0c4a6e;
    border-left-color: #3b82f6;
}

.rec-text {
    flex: 1;
    font-size: 13px;
    color: #475569;
    line-height: 1.4;
}

.rec-action {
    color: #3b82f6;
    font-weight: 600;
    text-decoration: none;
    font-size: 12px;
    white-space: nowrap;
    transition: color 0.2s;
}

.rec-action:hover {
    color: #1d4ed8;
    text-decoration: underline;
}

@media (max-width: 1024px) {
    .health-summary-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .health-summary-grid {
        grid-template-columns: 1fr;
    }
    
    .health-metric.overall-health {
        grid-column: 1;
    }
    
    .hive-status-grid {
        grid-template-columns: repeat(5, 1fr);
    }
    
    .recommendation-item {
        flex-wrap: wrap;
    }
    
    .rec-action {
        width: 100%;
        margin-top: 8px;
    }
}

@media (max-width: 480px) {
    .health-summary-grid {
        gap: 12px;
        padding: 15px;
    }
    
    .hive-status-grid {
        grid-template-columns: repeat(4, 1fr);
    }
    
    .metric-value-large {
        font-size: 24px;
    }
}
</style>

<?php
/**
 * Hives Management View
 */

if (!defined('ABSPATH')) exit;

$hives = BEEUNITY_HIVES;
?>

<div class="wrap beeunity-hives">
    <h1><?php _e('Hive Management', 'beeunity'); ?></h1>
    
    <div class="beeunity-header">
        <p><?php _e('Manage your beehive locations and monitor their health status.', 'beeunity'); ?></p>
    </div>
    
    <div class="beeunity-content">
        <div class="beeunity-card">
            <h2><?php _e('Hive Locations Map', 'beeunity'); ?></h2>
            <div id="hives-map" style="height: 400px; width: 100%;"></div>
        </div>

        <div class="beeunity-card">
            <div class="corridors-header">
                <h2><?php _e('Makueni Bee Corridors (NDVI + Open-Meteo)', 'beeunity'); ?></h2>
                <span class="corridors-status"><?php _e('Live', 'beeunity'); ?></span>
            </div>
            <div id="bee-corridors-map" style="height: 460px; width: 100%;"></div>
        </div>
        
        <div class="beeunity-card">
            <h2><?php _e('Hive List', 'beeunity'); ?></h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Hive ID', 'beeunity'); ?></th>
                        <th><?php _e('Latitude', 'beeunity'); ?></th>
                        <th><?php _e('Longitude', 'beeunity'); ?></th>
                        <th><?php _e('Status', 'beeunity'); ?></th>
                        <th><?php _e('Actions', 'beeunity'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hives as $hive_id => $hive): ?>
                    <tr>
                        <td><strong><?php echo esc_html($hive['name'] ?? 'Hive ' . $hive_id); ?></strong></td>
                        <td><?php echo esc_html($hive['lat']); ?></td>
                        <td><?php echo esc_html($hive['lon']); ?></td>
                        <td>
                            <span class="status-badge status-active">
                                <?php _e('Active', 'beeunity'); ?>
                            </span>
                        </td>
                        <td>
                            <button class="button button-small view-hive-details" data-hive-id="<?php echo esc_attr($hive_id); ?>">
                                <?php _e('View Details', 'beeunity'); ?>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="beeunity-card">
            <h2><?php _e('Hive Health Overview', 'beeunity'); ?></h2>
            <div id="hive-health-chart"></div>
            <p class="description">
                <?php _e('Real-time health metrics based on NDVI, weather conditions, and acoustic monitoring.', 'beeunity'); ?>
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize hives map
    if (typeof L !== 'undefined' && document.getElementById('hives-map')) {
        // Centered on Hive 6 - Central Beehive Location
        const map = L.map('hives-map').setView([-1.773918, 37.591284], 17);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Add markers for each hive
        <?php foreach ($hives as $hive_id => $hive): ?>
        L.marker([<?php echo $hive['lat']; ?>, <?php echo $hive['lon']; ?>])
            .addTo(map)
            .bindPopup('<strong><?php echo esc_js($hive['name'] ?? 'Hive ' . $hive_id); ?></strong><br>Status: Active');
        <?php endforeach; ?>
    }

    // Initialize bee corridors map
    if (typeof L !== 'undefined' && document.getElementById('bee-corridors-map')) {
        const corridorMap = L.map('bee-corridors-map').setView([-1.85, 37.65], 9);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: 'Ac OpenStreetMap contributors'
        }).addTo(corridorMap);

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
            }).addTo(corridorMap);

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

        if (typeof jQuery !== 'undefined') {
            jQuery.ajax({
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
                    response.data.points.forEach(point => {
                        const marker = L.circleMarker([point.lat, point.lon], {
                            radius: 8,
                            color: point.color,
                            weight: 2,
                            fillColor: point.color,
                            fillOpacity: 0.85
                        }).addTo(corridorMap);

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
        }
    }
    
    // View details button handler
    document.querySelectorAll('.view-hive-details').forEach(button => {
        button.addEventListener('click', function() {
            const hiveId = this.dataset.hiveId;
            alert('Viewing details for ' + hiveId + '\n\nThis feature will show:\n- Acoustic analysis\n- CV detection results\n- Weather trends\n- Market insights\n- Harvest timing');
        });
    });
});
</script>

<style>
.beeunity-hives .beeunity-header {
    margin-bottom: 20px;
}

.beeunity-hives .beeunity-card {
    background: #fff;
    border: 1px solid #ccd0d4;
    box-shadow: 0 1px 1px rgba(0,0,0,.04);
    padding: 20px;
    margin-bottom: 20px;
}

.beeunity-hives .beeunity-card h2 {
    margin-top: 0;
    font-size: 18px;
    font-weight: 600;
}

.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.status-active {
    background: #d1fae5;
    color: #065f46;
}

.button-small {
    height: auto;
    padding: 4px 10px;
    font-size: 12px;
}

#hives-map {
    border-radius: 8px;
    overflow: hidden;
}

#bee-corridors-map {
    border-radius: 10px;
    overflow: hidden;
}

.corridors-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}

.corridors-status {
    background: #dcfce7;
    color: #166534;
    font-weight: 700;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 999px;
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
</style>

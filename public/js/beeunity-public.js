/**
 * BeeUnity Public JavaScript
 */

(function($) {
    'use strict';
    
    const BeeUnityPublic = {
        
        init: function() {
            this.initializeShortcodes();
        },
        
        initializeShortcodes: function() {
            // Load hive status if present
            $('.beeunity-hive-status').each(function() {
                const $container = $(this);
                const hiveId = $container.find('[id^="hive-status-"]').attr('id').split('-').pop();
                BeeUnityPublic.loadHiveStatus(hiveId, $container);
            });

            // Load predictions if present, and set up auto-refresh
            $('.beeunity-predictions').each(function() {
                const $container = $(this);
                const hiveId = $container.find('[id^="predictions-chart-"]').attr('id').split('-').pop();
                function refreshPredictions() {
                    BeeUnityPublic.loadPredictions(hiveId, $container);
                }
                refreshPredictions();
                setInterval(refreshPredictions, 60000); // Refresh every 60 seconds
            });

            // Load weather if present
            $('.beeunity-weather').each(function() {
                BeeUnityPublic.loadWeather($(this));
            });
        },
        
        loadHiveStatus: function(hiveId, $container) {
            $.ajax({
                url: beeunityPublic.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'beeunity_get_hive_data',
                    nonce: beeunityPublic.nonce,
                    hive_id: hiveId
                },
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        let html = '<div class="hive-data">';
                        html += '<p><strong>Latest Weather:</strong></p>';
                        
                        if (data.hive_data.weather.length > 0) {
                            const latest = data.hive_data.weather[data.hive_data.weather.length - 1];
                            html += `<p>Temperature: ${latest.temperature_avg}°C</p>`;
                            html += `<p>Humidity: ${latest.humidity}%</p>`;
                            html += `<p>Precipitation: ${latest.precipitation}mm</p>`;
                        }
                        
                        html += '</div>';
                        $container.find('[id^="hive-status-"]').html(html);
                    }
                }
            });
        },
        
        loadPredictions: function(hiveId, $container) {
            $.ajax({
                url: beeunityPublic.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'beeunity_fetch_predictions',
                    nonce: beeunityPublic.nonce,
                    hive_id: hiveId,
                    type: 'colonization',
                    days: 30
                },
                success: function(response) {
                    if (response.success && response.data.predictions) {
                        BeeUnityPublic.renderPredictionChart(
                            response.data.predictions,
                            $container.find('canvas')
                        );
                    }
                }
            });
        },
        
        loadWeather: function($container) {
            const lat = -1.773;
            const lon = 37.591;
            
            $.get(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,relative_humidity_2m,precipitation,windspeed_10m&timezone=Africa/Nairobi`, 
            function(data) {
                if (data.current) {
                    const current = data.current;
                    let html = '<div class="weather-data">';
                    html += `<p><strong>Temperature:</strong> ${current.temperature_2m}°C</p>`;
                    html += `<p><strong>Humidity:</strong> ${current.relative_humidity_2m}%</p>`;
                    html += `<p><strong>Wind Speed:</strong> ${current.windspeed_10m} km/h</p>`;
                    html += `<p><strong>Precipitation:</strong> ${current.precipitation} mm</p>`;
                    html += '</div>';
                    
                    $container.find('#weather-info').html(html);
                }
            });
        },
        
        renderPredictionChart: function(predictions, $canvas) {
            if (!$canvas.length || !window.Chart) return;
            
            const dates = predictions.map(p => p.date);
            const scores = predictions.map(p => p.score * 100);
            
            new Chart($canvas[0], {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Colonization Score (%)',
                        data: scores,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Colonization Predictions - Next 30 Days'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        }
    };
    
    // Initialize on document ready
    $(document).ready(function() {
        BeeUnityPublic.init();
    });
    
})(jQuery);

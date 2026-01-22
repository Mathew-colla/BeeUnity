/**
 * BeeUnity Admin JavaScript - Full Screen Dashboard Support
 */

(function($) {
    'use strict';
    
    const BeeUnityAdmin = {
        
        init: function() {
            this.bindEvents();
            this.initializeComponents();
            this.initializeFullScreen();
        },
        
        bindEvents: function() {
            $(document).on('click', '.load-hive-data', this.loadHiveData);
            $(document).on('click', '.run-prediction', this.runPrediction);
            $(document).on('click', '.detect-diseases', this.detectDiseases);
            $(document).on('change', '#hive-selector', this.onHiveChange);
            $(document).on('click', '#toggle-fullscreen', this.toggleFullScreen);
        },
        
        initializeComponents: function() {
            // Initialize date pickers
            if ($.fn.datepicker) {
                $('.beeunity-datepicker').datepicker({
                    dateFormat: 'yy-mm-dd'
                });
            }
            
            // Initialize tooltips
            if ($.fn.tooltip) {
                $('[data-tooltip]').tooltip();
            }
        },
        
        initializeFullScreen: function() {
            // Auto-activate fullscreen mode for dashboard
            if ($('.beeunity-fullscreen-dashboard').length) {
                $('body').addClass('fullscreen-active');
            }
        },
        
        toggleFullScreen: function(e) {
            e.preventDefault();
            $('body').toggleClass('fullscreen-active');
            
            const $btn = $(this);
            const isFullscreen = $('body').hasClass('fullscreen-active');
            
            if (isFullscreen) {
                $btn.find('.dashicons').removeClass('dashicons-fullscreen-alt').addClass('dashicons-fullscreen-exit-alt');
            } else {
                $btn.find('.dashicons').removeClass('dashicons-fullscreen-exit-alt').addClass('dashicons-fullscreen-alt');
            }
        },
        
        loadHiveData: function(e) {
            e.preventDefault();
            
            const $btn = $(this);
            const hiveId = $btn.data('hive-id');
            
            $btn.prop('disabled', true).text(beeunityAdmin.i18n.loading);
            
            $.ajax({
                url: beeunityAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'beeunity_get_hive_data',
                    nonce: beeunityAdmin.nonce,
                    hive_id: hiveId,
                    start_date: $('#start-date').val(),
                    end_date: $('#end-date').val()
                },
                success: function(response) {
                    if (response.success) {
                        BeeUnityAdmin.displayHiveData(response.data);
                    } else {
                        alert(response.data.message || beeunityAdmin.i18n.error);
                    }
                },
                error: function() {
                    alert(beeunityAdmin.i18n.error);
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Load Data');
                }
            });
        },
        
        runPrediction: function(e) {
            e.preventDefault();
            
            const $btn = $(this);
            const hiveId = $btn.data('hive-id');
            const type = $btn.data('type');
            
            $btn.prop('disabled', true).text(beeunityAdmin.i18n.loading);
            
            $.ajax({
                url: beeunityAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'beeunity_fetch_predictions',
                    nonce: beeunityAdmin.nonce,
                    hive_id: hiveId,
                    type: type,
                    days: $('#days-ahead').val() || 30
                },
                success: function(response) {
                    if (response.success) {
                        BeeUnityAdmin.displayPredictions(response.data, type);
                    } else {
                        alert(response.data.message || beeunityAdmin.i18n.error);
                    }
                },
                error: function() {
                    alert(beeunityAdmin.i18n.error);
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Run Prediction');
                }
            });
        },
        
        detectDiseases: function(e) {
            e.preventDefault();
            
            const $btn = $(this);
            const hiveId = $btn.data('hive-id');
            
            $btn.prop('disabled', true).text(beeunityAdmin.i18n.loading);
            
            $.ajax({
                url: beeunityAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'beeunity_detect_diseases',
                    nonce: beeunityAdmin.nonce,
                    hive_id: hiveId
                },
                success: function(response) {
                    if (response.success) {
                        BeeUnityAdmin.displayDiseaseRisks(response.data.risks);
                    } else {
                        alert(response.data.message || beeunityAdmin.i18n.error);
                    }
                },
                error: function() {
                    alert(beeunityAdmin.i18n.error);
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Detect Diseases');
                }
            });
        },
        
        displayHiveData: function(data) {
            // Display weather chart
            if (data.hive_data.weather.length > 0) {
                this.createWeatherChart(data.hive_data.weather);
            }
            
            // Display NDVI chart
            if (data.hive_data.ndvi.length > 0) {
                this.createNDVIChart(data.hive_data.ndvi);
            }
        },
        
        displayPredictions: function(data, type) {
            const $container = $('#predictions-display');
            $container.empty();
            
            if (type === 'colonization' && data.predictions) {
                data.predictions.forEach(function(pred) {
                    const scorePercent = (pred.score * 100).toFixed(1);
                    const confidencePercent = (pred.confidence * 100).toFixed(1);
                    
                    $container.append(`
                        <div class="prediction-card">
                            <h4>${pred.date}</h4>
                            <div class="prediction-value">${scorePercent}%</div>
                            <p>${pred.recommendation}</p>
                            <div class="confidence-bar">
                                <div class="confidence-fill" style="width: ${confidencePercent}%"></div>
                            </div>
                            <small>Confidence: ${confidencePercent}%</small>
                        </div>
                    `);
                });
            } else if (type === 'yield' && data.predicted_yield) {
                $container.append(`
                    <div class="prediction-card">
                        <h4>Predicted Yield</h4>
                        <div class="prediction-value">${data.predicted_yield} ${data.unit}</div>
                        <p>Harvest Date: ${data.harvest_date}</p>
                        <div class="confidence-bar">
                            <div class="confidence-fill" style="width: ${(data.confidence * 100).toFixed(1)}%"></div>
                        </div>
                        <small>Confidence: ${(data.confidence * 100).toFixed(1)}%</small>
                    </div>
                `);
                
                if (data.recommendations) {
                    let recHtml = '<ul class="recommendation-list">';
                    data.recommendations.forEach(function(rec) {
                        recHtml += `<li class="${rec.priority}-priority">${rec.message}</li>`;
                    });
                    recHtml += '</ul>';
                    $container.append(recHtml);
                }
            }
        },
        
        displayDiseaseRisks: function(risks) {
            const $container = $('#disease-risks');
            $container.empty();
            
            risks.forEach(function(risk) {
                const riskPercent = (risk.risk_level * 100).toFixed(1);
                let riskClass = 'low';
                if (risk.risk_level > 0.7) riskClass = 'high';
                else if (risk.risk_level > 0.4) riskClass = 'medium';
                
                let recHtml = '';
                if (risk.recommendations) {
                    recHtml = '<ul>';
                    risk.recommendations.forEach(function(rec) {
                        recHtml += `<li>${rec}</li>`;
                    });
                    recHtml += '</ul>';
                }
                
                $container.append(`
                    <div class="risk-card ${riskClass}-risk">
                        <h4>${risk.name} <span class="risk-level ${riskClass}">${riskClass} risk</span></h4>
                        <p>Risk Level: ${riskPercent}%</p>
                        <p>Type: ${risk.type}</p>
                        ${recHtml}
                    </div>
                `);
            });
        },
        
        createWeatherChart: function(weatherData) {
            const ctx = document.getElementById('weather-chart');
            if (!ctx) return;
            
            const dates = weatherData.map(d => d.date_recorded);
            const temps = weatherData.map(d => d.temperature_avg);
            const precip = weatherData.map(d => d.precipitation);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Temperature (°C)',
                        data: temps,
                        borderColor: 'rgb(255, 99, 132)',
                        yAxisID: 'y',
                    }, {
                        label: 'Precipitation (mm)',
                        data: precip,
                        borderColor: 'rgb(54, 162, 235)',
                        yAxisID: 'y1',
                    }]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false,
                            },
                        },
                    }
                }
            });
        },
        
        createNDVIChart: function(ndviData) {
            const ctx = document.getElementById('ndvi-chart');
            if (!ctx) return;
            
            const dates = ndviData.map(d => d.date_recorded);
            const ndvi = ndviData.map(d => d.ndvi_value);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'NDVI',
                        data: ndvi,
                        borderColor: 'rgb(75, 192, 192)',
                        fill: true,
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 1
                        }
                    }
                }
            });
        },
        
        onHiveChange: function() {
            const hiveId = $(this).val();
            // Update displays based on selected hive
            $('.current-hive-id').text(hiveId);
        }
    };
    
    // Initialize on document ready
    $(document).ready(function() {
        BeeUnityAdmin.init();
    });
    
})(jQuery);

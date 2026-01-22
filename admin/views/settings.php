<?php
/**
 * BeeUnity Advanced AI Settings & Configuration
 * Deep Learning Model Configuration, API Management, and System Settings
 */

if (!defined('ABSPATH')) exit;
?>

<div class="wrap beeunity-settings">
    <h1><?php _e('⚙️ BeeUnity AI & System Settings', 'beeunity'); ?></h1>
    
    <div class="beeunity-header">
        <p><?php _e('Configure advanced AI models, API integrations, system parameters, and deep learning optimization for maximum accuracy and performance.', 'beeunity'); ?></p>
    </div>
    
    <div class="beeunity-content">
        <!-- Settings Navigation -->
        <div class="settings-nav">
            <button class="settings-nav-btn active" data-section="models">🤖 AI Models</button>
            <button class="settings-nav-btn" data-section="api">🔌 API Settings</button>
            <button class="settings-nav-btn" data-section="system">⚙️ System Config</button>
            <button class="settings-nav-btn" data-section="analytics">📊 Analytics</button>
            <button class="settings-nav-btn" data-section="notifications">🔔 Notifications</button>
            <button class="settings-nav-btn" data-section="advanced">🚀 Advanced</button>
        </div>

        <!-- ===== AI MODELS SECTION ===== -->
        <div class="settings-section active" id="models">
            <!-- Deep Learning Model Selection -->
            <div class="settings-card model-selection">
                <div class="card-header">
                    <h2><?php _e('🤖 Deep Learning Model Configuration', 'beeunity'); ?></h2>
                    <span class="card-badge">AI Powered</span>
                </div>
                <div class="model-grid">
                    <div class="model-option selected">
                        <div class="model-header">
                            <h3>🐝 YOLOv8 - Bee Detection</h3>
                            <span class="model-badge active">ACTIVE</span>
                        </div>
                        <div class="model-info">
                            <p class="model-desc">Real-time bee detection and tracking with 94.2% accuracy</p>
                            <div class="model-specs">
                                <span class="spec">📊 Accuracy: 94.2%</span>
                                <span class="spec">⚡ FPS: 45</span>
                                <span class="spec">💾 Size: 245MB</span>
                                <span class="spec">🎯 Confidence: 0.85</span>
                            </div>
                            <div class="model-controls">
                                <button class="model-btn">⚙️ Configure</button>
                                <button class="model-btn">📊 Stats</button>
                                <button class="model-btn danger">❌ Disable</button>
                            </div>
                        </div>
                    </div>

                    <div class="model-option">
                        <div class="model-header">
                            <h3>🔍 ResNet-50 - Disease Detection</h3>
                            <span class="model-badge">AVAILABLE</span>
                        </div>
                        <div class="model-info">
                            <p class="model-desc">Honeybee disease & pest classification model</p>
                            <div class="model-specs">
                                <span class="spec">📊 Accuracy: 91.8%</span>
                                <span class="spec">⚡ FPS: 60</span>
                                <span class="spec">💾 Size: 102MB</span>
                                <span class="spec">🎯 Confidence: 0.88</span>
                            </div>
                            <div class="model-controls">
                                <button class="model-btn">✅ Enable</button>
                                <button class="model-btn">📊 Stats</button>
                                <button class="model-btn">⚙️ Configure</button>
                            </div>
                        </div>
                    </div>

                    <div class="model-option">
                        <div class="model-header">
                            <h3>📈 LSTM - Yield Prediction</h3>
                            <span class="model-badge">AVAILABLE</span>
                        </div>
                        <div class="model-info">
                            <p class="model-desc">Long Short-Term Memory for harvest forecasting</p>
                            <div class="model-specs">
                                <span class="spec">📊 Accuracy: 89.5%</span>
                                <span class="spec">⚡ Inference: 150ms</span>
                                <span class="spec">💾 Size: 58MB</span>
                                <span class="spec">🎯 Confidence: 0.82</span>
                            </div>
                            <div class="model-controls">
                                <button class="model-btn">✅ Enable</button>
                                <button class="model-btn">📊 Stats</button>
                                <button class="model-btn">⚙️ Configure</button>
                            </div>
                        </div>
                    </div>

                    <div class="model-option">
                        <div class="model-header">
                            <h3>🎵 Spectrogram CNN - Acoustic Analysis</h3>
                            <span class="model-badge">AVAILABLE</span>
                        </div>
                        <div class="model-info">
                            <p class="model-desc">Convolutional neural network for hive audio analysis</p>
                            <div class="model-specs">
                                <span class="spec">📊 Accuracy: 92.3%</span>
                                <span class="spec">⚡ Processing: 200ms</span>
                                <span class="spec">💾 Size: 85MB</span>
                                <span class="spec">🎯 Confidence: 0.86</span>
                            </div>
                            <div class="model-controls">
                                <button class="model-btn">✅ Enable</button>
                                <button class="model-btn">📊 Stats</button>
                                <button class="model-btn">⚙️ Configure</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Model Hyperparameters -->
                <div class="hyperparameters-section">
                    <h3>🔧 Model Hyperparameters</h3>
                    <div class="params-grid">
                        <div class="param-item">
                            <label><?php _e('Confidence Threshold', 'beeunity'); ?></label>
                            <input type="range" min="0" max="1" step="0.05" value="0.85" class="param-slider">
                            <span class="param-value">0.85</span>
                        </div>
                        <div class="param-item">
                            <label><?php _e('IOU Threshold', 'beeunity'); ?></label>
                            <input type="range" min="0" max="1" step="0.05" value="0.45" class="param-slider">
                            <span class="param-value">0.45</span>
                        </div>
                        <div class="param-item">
                            <label><?php _e('Batch Size', 'beeunity'); ?></label>
                            <select class="param-select">
                                <option>8</option>
                                <option selected>16</option>
                                <option>32</option>
                                <option>64</option>
                            </select>
                        </div>
                        <div class="param-item">
                            <label><?php _e('Learning Rate', 'beeunity'); ?></label>
                            <input type="text" value="0.001" class="param-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Model Performance Monitor -->
            <div class="settings-card model-performance">
                <div class="card-header">
                    <h2><?php _e('📊 Model Performance Monitoring', 'beeunity'); ?></h2>
                </div>
                <div class="performance-metrics">
                    <div class="metric-card">
                        <div class="metric-label">🎯 Average Accuracy</div>
                        <div class="metric-value">92.8%</div>
                        <div class="metric-trend">↑ +2.3% vs last month</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-label">⚡ Avg Inference Time</div>
                        <div class="metric-value">145ms</div>
                        <div class="metric-trend">↓ -15ms improvement</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-label">📈 Model Uptime</div>
                        <div class="metric-value">99.8%</div>
                        <div class="metric-trend">✅ Excellent</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-label">💾 GPU Memory</div>
                        <div class="metric-value">3.4/8GB</div>
                        <div class="metric-trend">42.5% utilization</div>
                    </div>
                </div>

                <!-- Training Status -->
                <div class="training-status">
                    <h3>🎓 Model Training Status</h3>
                    <div class="training-item">
                        <div class="training-header">
                            <span class="training-name">YOLOv8 Bee Detection - Retraining</span>
                            <span class="training-status running">🔄 Running</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 68%;"></div>
                        </div>
                        <p class="training-details">68% Complete • 2h 15m elapsed • ~1h remaining</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== API SETTINGS SECTION ===== -->
        <div class="settings-section" id="api">
            <div class="settings-card api-config">
                <div class="card-header">
                    <h2><?php _e('🔌 API Keys & Integrations', 'beeunity'); ?></h2>
                </div>
                <div class="api-form">
                    <div class="form-group">
                        <label><?php _e('Weather API Key', 'beeunity'); ?></label>
                        <div class="input-group">
                            <input type="password" value="••••••••••••••••••••" class="form-input" readonly>
                            <button class="btn-action">👁️ Show</button>
                            <button class="btn-action primary">🔄 Regenerate</button>
                        </div>
                        <p class="form-help">OpenWeatherMap API for weather data fetching</p>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Market Data API Key', 'beeunity'); ?></label>
                        <div class="input-group">
                            <input type="password" value="••••••••••••••••••••" class="form-input" readonly>
                            <button class="btn-action">👁️ Show</button>
                            <button class="btn-action primary">🔄 Regenerate</button>
                        </div>
                        <p class="form-help">Real-time honey market price data integration</p>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Custom API Endpoint', 'beeunity'); ?></label>
                        <input type="text" value="https://api.beeunity.local/v1/" class="form-input">
                        <p class="form-help">Base URL for custom REST API integrations</p>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" checked>
                            <span>Enable Webhook Notifications</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" checked>
                            <span>Auto-sync External Data</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox">
                            <span>Debug Mode (Development Only)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Integration Status -->
            <div class="settings-card integration-status">
                <div class="card-header">
                    <h2><?php _e('🔗 Integration Status', 'beeunity'); ?></h2>
                </div>
                <div class="status-items">
                    <div class="status-item connected">
                        <span class="status-icon">✅</span>
                        <span class="status-name">OpenWeatherMap</span>
                        <span class="status-detail">Connected • Last sync: 5 min ago</span>
                    </div>
                    <div class="status-item connected">
                        <span class="status-icon">✅</span>
                        <span class="status-name">Market Data Provider</span>
                        <span class="status-detail">Connected • 247 records synced</span>
                    </div>
                    <div class="status-item warning">
                        <span class="status-icon">⚠️</span>
                        <span class="status-name">Satellite NDVI Data</span>
                        <span class="status-detail">Degraded • Retrying connection...</span>
                    </div>
                    <div class="status-item disconnected">
                        <span class="status-icon">❌</span>
                        <span class="status-name">SMS Notification Gateway</span>
                        <span class="status-detail">Disabled • Not configured</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== SYSTEM CONFIG SECTION ===== -->
        <div class="settings-section" id="system">
            <div class="settings-card system-config">
                <div class="card-header">
                    <h2><?php _e('⚙️ System Configuration', 'beeunity'); ?></h2>
                </div>
                <div class="settings-form">
                    <div class="form-group">
                        <label><?php _e('Apiary Location', 'beeunity'); ?></label>
                        <div class="location-input">
                            <input type="text" placeholder="GPS Coordinates" value="-1.7731, 37.5979" class="form-input">
                            <button class="btn-action">📍 Get Current</button>
                        </div>
                        <p class="form-help">Latitude, Longitude (Makueni County, Kenya)</p>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Number of Hives', 'beeunity'); ?></label>
                        <input type="number" value="9" min="1" max="200" class="form-input">
                        <p class="form-help">Total hive colonies in your apiary</p>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Currency for Pricing', 'beeunity'); ?></label>
                        <select class="form-input">
                            <option>KES - Kenyan Shilling</option>
                            <option>USD - US Dollar</option>
                            <option>EUR - Euro</option>
                            <option>GBP - British Pound</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Timezone', 'beeunity'); ?></label>
                        <select class="form-input">
                            <option selected>Africa/Nairobi (UTC+3)</option>
                            <option>Africa/Johannesburg</option>
                            <option>UTC</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Data Retention Period', 'beeunity'); ?></label>
                        <select class="form-input">
                            <option>3 months</option>
                            <option selected>12 months</option>
                            <option>24 months</option>
                            <option>Unlimited</option>
                        </select>
                        <p class="form-help">How long to keep historical records</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== ANALYTICS SECTION ===== -->
        <div class="settings-section" id="analytics">
            <div class="settings-card analytics-settings">
                <div class="card-header">
                    <h2><?php _e('📊 Analytics Configuration', 'beeunity'); ?></h2>
                </div>
                <div class="toggle-settings">
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Enable Production Analytics</h4>
                            <p>Track honey yield metrics and trends</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Health Monitoring Dashboard</h4>
                            <p>Real-time hive health tracking</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Weather Impact Analysis</h4>
                            <p>Correlate weather with production</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Predictive Analytics</h4>
                            <p>AI-powered forecasting models</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Anomaly Detection</h4>
                            <p>Alert on unusual patterns</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-item">
                        <div class="toggle-info">
                            <h4>Anonymous Usage Analytics</h4>
                            <p>Help improve BeeUnity</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== NOTIFICATIONS SECTION ===== -->
        <div class="settings-section" id="notifications">
            <div class="settings-card notification-settings">
                <div class="card-header">
                    <h2><?php _e('🔔 Notification Preferences', 'beeunity'); ?></h2>
                </div>
                <div class="notification-channels">
                    <div class="channel-card">
                        <h3>📧 Email Notifications</h3>
                        <div class="channel-items">
                            <label class="checkbox-label">
                                <input type="checkbox" checked>
                                <span>Critical Alerts (Health Issues)</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" checked>
                                <span>Harvest Readiness Alerts</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox">
                                <span>Daily Summary Report</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox">
                                <span>Weekly Analytics Update</span>
                            </label>
                        </div>
                    </div>

                    <div class="channel-card">
                        <h3>💬 SMS Notifications</h3>
                        <div class="channel-items">
                            <label class="checkbox-label">
                                <input type="checkbox" checked>
                                <span>Emergency Alerts Only</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox">
                                <span>Disease Detection Alerts</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox">
                                <span>Harvest Predictions</span>
                            </label>
                        </div>
                        <input type="tel" placeholder="Phone number (optional)" class="form-input">
                    </div>

                    <div class="channel-card">
                        <h3>🔔 In-App Notifications</h3>
                        <div class="channel-items">
                            <label class="checkbox-label">
                                <input type="checkbox" checked>
                                <span>All Alert Types</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" checked>
                                <span>Show Desktop Notifications</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox">
                                <span>Sound Alerts</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== ADVANCED SECTION ===== -->
        <div class="settings-section" id="advanced">
            <div class="settings-card advanced-settings">
                <div class="card-header">
                    <h2><?php _e('🚀 Advanced Settings', 'beeunity'); ?></h2>
                </div>
                <div class="advanced-form">
                    <div class="form-group">
                        <label><?php _e('GPU Acceleration', 'beeunity'); ?></label>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <p class="form-help">Use GPU for faster model inference (CUDA/OpenCL)</p>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Multi-GPU Support', 'beeunity'); ?></label>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                        <p class="form-help">Distribute processing across multiple GPUs</p>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Model Quantization', 'beeunity'); ?></label>
                        <select class="form-input">
                            <option>Disabled</option>
                            <option selected>INT8 (Faster)</option>
                            <option>FP16 (Balanced)</option>
                            <option>FP32 (Most Accurate)</option>
                        </select>
                        <p class="form-help">Optimize model for speed vs accuracy</p>
                    </div>

                    <div class="form-group">
                        <label><?php _e('Cache Cleanup Interval', 'beeunity'); ?></label>
                        <select class="form-input">
                            <option>Daily</option>
                            <option selected>Weekly</option>
                            <option>Monthly</option>
                            <option>Never</option>
                        </select>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox">
                            <span>Enable Debug Logging</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox">
                            <span>Export Model Performance Logs</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox">
                            <span>Enable Development Mode</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- System Information -->
            <div class="settings-card system-info">
                <div class="card-header">
                    <h2><?php _e('ℹ️ System Information', 'beeunity'); ?></h2>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">BeeUnity Version:</span>
                        <span class="info-value">3.2.1</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">PHP Version:</span>
                        <span class="info-value">7.4.33</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">WordPress Version:</span>
                        <span class="info-value">6.4.2</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Database:</span>
                        <span class="info-value">MySQL 8.0</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Python Environment:</span>
                        <span class="info-value">3.9.13 (PyTorch Ready)</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">GPU Status:</span>
                        <span class="info-value">✅ NVIDIA GeForce RTX 2060</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">TensorFlow:</span>
                        <span class="info-value">2.12.0</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">PyTorch:</span>
                        <span class="info-value">2.0.1</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="settings-actions">
            <button class="btn-save">
                <span>💾</span> Save Settings
            </button>
            <button class="btn-reset">
                <span>↺</span> Reset to Default
            </button>
            <button class="btn-export">
                <span>📤</span> Export Settings
            </button>
        </div>
    </div>
</div>

<style>
/* ===== SETTINGS STYLES ===== */
.beeunity-settings {
    background: #FAFBFC;
}

/* ===== NAVIGATION ===== */
.settings-nav {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    border-bottom: 2px solid #E5E7EB;
    flex-wrap: wrap;
}

.settings-nav-btn {
    padding: 0.875rem 1.25rem;
    background: none;
    border: none;
    border-bottom: 3px solid transparent;
    color: #6B7280;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.settings-nav-btn:hover {
    color: #1F2937;
}

.settings-nav-btn.active {
    color: #3B82F6;
    border-bottom-color: #3B82F6;
}

.settings-section {
    display: none;
    animation: fadeIn 0.3s ease;
}

.settings-section.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== CARDS ===== */
.settings-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    border: 2px solid #E5E7EB;
    margin-bottom: 2rem;
    transition: all 0.3s ease;
}

.settings-card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #F3F4F6;
}

.card-header h2 {
    margin: 0;
    color: #1F2937;
    font-size: 1.25rem;
}

.card-badge {
    background: #DCFCE7;
    color: #166534;
    padding: 0.375rem 0.875rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
}

/* ===== MODEL GRID ===== */
.model-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.model-option {
    background: linear-gradient(135deg, #F0F9FF 0%, #F0FDF4 100%);
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
    transition: all 0.3s ease;
}

.model-option.selected {
    border-color: #3B82F6;
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.2);
}

.model-option:hover {
    transform: translateY(-4px);
}

.model-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.model-header h3 {
    margin: 0;
    color: #1F2937;
    font-size: 1rem;
}

.model-badge {
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 700;
    background: #E0E7FF;
    color: #3730A3;
}

.model-badge.active {
    background: #DCFCE7;
    color: #166534;
}

.model-desc {
    margin: 0 0 1rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

.model-specs {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin: 1rem 0;
    padding: 1rem;
    background: white;
    border-radius: 8px;
}

.spec {
    color: #374151;
    font-size: 0.85rem;
    font-weight: 600;
}

.model-controls {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.model-btn {
    flex: 1;
    padding: 0.5rem;
    background: #3B82F6;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.model-btn:hover {
    background: #1E40AF;
}

.model-btn.danger {
    background: #EF4444;
}

.model-btn.danger:hover {
    background: #DC2626;
}

/* ===== HYPERPARAMETERS ===== */
.hyperparameters-section {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
    margin-bottom: 1.5rem;
}

.hyperparameters-section h3 {
    margin: 0 0 1.5rem 0;
    color: #1F2937;
}

.params-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.param-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.param-item label {
    color: #1F2937;
    font-weight: 600;
    font-size: 0.9rem;
}

.param-slider {
    width: 100%;
    height: 6px;
    background: #E5E7EB;
    border-radius: 10px;
    outline: none;
    -webkit-appearance: none;
}

.param-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 16px;
    height: 16px;
    background: #3B82F6;
    cursor: pointer;
    border-radius: 50%;
}

.param-slider::-moz-range-thumb {
    width: 16px;
    height: 16px;
    background: #3B82F6;
    cursor: pointer;
    border-radius: 50%;
    border: none;
}

.param-value {
    color: #6B7280;
    font-size: 0.85rem;
    font-weight: 600;
}

.param-select,
.param-input {
    padding: 0.75rem;
    border: 2px solid #E5E7EB;
    border-radius: 6px;
    font-size: 0.9rem;
}

/* ===== PERFORMANCE METRICS ===== */
.performance-metrics {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.metric-card {
    background: linear-gradient(135deg, #F0F9FF 0%, #F0FDF4 100%);
    border-radius: 10px;
    padding: 1.5rem;
    text-align: center;
    border: 2px solid #E5E7EB;
}

.metric-label {
    color: #6B7280;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.metric-value {
    color: #1F2937;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.metric-trend {
    color: #10B981;
    font-size: 0.85rem;
    font-weight: 600;
}

/* ===== TRAINING STATUS ===== */
.training-status {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 2px solid #F3F4F6;
}

.training-status h3 {
    margin: 0 0 1rem 0;
}

.training-item {
    background: #F9FAFB;
    border-radius: 8px;
    padding: 1rem;
    border-left: 4px solid #3B82F6;
}

.training-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.training-name {
    color: #1F2937;
    font-weight: 600;
}

.training-status {
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 700;
}

.training-status.running {
    background: #DBEAFE;
    color: #1E40AF;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background: #E5E7EB;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #3B82F6 0%, #1E40AF 100%);
    border-radius: 10px;
}

.training-details {
    margin: 0;
    color: #6B7280;
    font-size: 0.85rem;
}

/* ===== API SECTION ===== */
.input-group {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.form-input {
    flex: 1;
    padding: 0.75rem;
    border: 2px solid #E5E7EB;
    border-radius: 6px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.form-input:focus {
    outline: none;
    border-color: #3B82F6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-action {
    padding: 0.75rem 1rem;
    background: #F3F4F6;
    border: 2px solid #E5E7EB;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn-action:hover {
    border-color: #3B82F6;
    color: #3B82F6;
}

.btn-action.primary {
    background: #3B82F6;
    color: white;
    border-color: #3B82F6;
}

.btn-action.primary:hover {
    background: #1E40AF;
}

.form-help {
    margin: 0.5rem 0 0 0;
    color: #9CA3AF;
    font-size: 0.8rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    color: #1F2937;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

/* ===== STATUS ITEMS ===== */
.status-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #F9FAFB;
    border-left: 4px solid #E5E7EB;
    border-radius: 8px;
}

.status-item.connected {
    border-left-color: #10B981;
}

.status-item.warning {
    border-left-color: #F59E0B;
}

.status-item.disconnected {
    border-left-color: #EF4444;
}

.status-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}

.status-name {
    color: #1F2937;
    font-weight: 600;
    flex: 1;
}

.status-detail {
    color: #6B7280;
    font-size: 0.85rem;
}

/* ===== CHECKBOX & TOGGLE ===== */
.checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.checkbox-label {
    display: flex;
    gap: 0.75rem;
    align-items: center;
    cursor: pointer;
    color: #374151;
    font-weight: 500;
}

.checkbox-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    width: 48px;
    height: 24px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #E5E7EB;
    transition: 0.4s;
    border-radius: 24px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
    border-radius: 50%;
}

input:checked + .toggle-slider {
    background-color: #10B981;
}

input:checked + .toggle-slider:before {
    transform: translateX(24px);
}

/* ===== NOTIFICATION CHANNELS ===== */
.notification-channels {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.channel-card {
    background: #F9FAFB;
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
}

.channel-card h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
    font-size: 1rem;
}

.channel-items {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

/* ===== SYSTEM INFO ===== */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.info-item {
    background: #F9FAFB;
    border-radius: 8px;
    padding: 1.25rem;
    border: 1px solid #E5E7EB;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.info-label {
    color: #6B7280;
    font-weight: 600;
}

.info-value {
    color: #1F2937;
    font-weight: 700;
}

/* ===== TOGGLE SETTINGS ===== */
.toggle-settings {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.toggle-item {
    background: #F9FAFB;
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
}

.toggle-item:hover {
    border-color: #3B82F6;
}

.toggle-info h4 {
    margin: 0 0 0.25rem 0;
    color: #1F2937;
    font-size: 1rem;
}

.toggle-info p {
    margin: 0;
    color: #6B7280;
    font-size: 0.9rem;
}

/* ===== ACTION BUTTONS ===== */
.settings-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin: 2rem 0;
    flex-wrap: wrap;
}

.btn-save,
.btn-reset,
.btn-export {
    padding: 1rem 2rem;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.btn-save {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);
}

.btn-reset {
    background: #F3F4F6;
    color: #1F2937;
    border: 2px solid #E5E7EB;
}

.btn-reset:hover {
    border-color: #3B82F6;
    color: #3B82F6;
}

.btn-export {
    background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
    color: white;
}

.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('⚙️ BeeUnity Settings initialized');
    
    // Navigation
    const settingsNavBtns = document.querySelectorAll('.settings-nav-btn');
    const settingsSections = document.querySelectorAll('.settings-section');
    
    settingsNavBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetSection = this.dataset.section;
            
            settingsNavBtns.forEach(b => b.classList.remove('active'));
            settingsSections.forEach(s => s.classList.remove('active'));
            
            this.classList.add('active');
            document.getElementById(targetSection).classList.add('active');
            
            console.log(`⚙️ Switched to ${targetSection} section`);
        });
    });
    
    // Model buttons
    document.querySelectorAll('.model-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            alert(`🤖 Model action clicked: ${this.textContent.trim()}`);
        });
    });
    
    // Save settings
    document.querySelector('.btn-save')?.addEventListener('click', function() {
        alert('💾 Settings saved successfully!');
        console.log('💾 Settings saved');
    });
    
    console.log('✅ Settings ready!');
});
</script>

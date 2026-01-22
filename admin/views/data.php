<?php
/**
 * BeeUnity Data Management & Analytics Center
 * Advanced data visualization, export/import, and insights platform
 */

if (!defined('ABSPATH')) exit;

$hives = BEEUNITY_HIVES;
?>

<div class="wrap beeunity-data">
    <h1><?php _e('📊 BeeUnity Data Intelligence Center', 'beeunity'); ?></h1>
    
    <div class="beeunity-header">
        <p><?php _e('Comprehensive data management, advanced analytics, real-time insights, and predictive intelligence for your apiary operations.', 'beeunity'); ?></p>
    </div>
    
    <div class="beeunity-content">
        <!-- Data Navigation Tabs -->
        <div class="data-tabs">
            <button class="data-tab-button active" data-tab="overview">📈 Overview</button>
            <button class="data-tab-button" data-tab="export">📤 Export Data</button>
            <button class="data-tab-button" data-tab="import">📥 Import Data</button>
            <button class="data-tab-button" data-tab="visualization">🎨 Visualizations</button>
            <button class="data-tab-button" data-tab="insights">💡 AI Insights</button>
            <button class="data-tab-button" data-tab="backup">💾 Backup & Restore</button>
        </div>

        <!-- ===== OVERVIEW TAB ===== -->
        <div class="data-tab-content active" id="overview">
            <!-- Data Health Dashboard -->
            <div class="data-health-grid">
                <div class="health-card total-records">
                    <div class="health-icon">📋</div>
                    <div class="health-info">
                        <p class="health-label"><?php _e('Total Records', 'beeunity'); ?></p>
                        <p class="health-value" id="total-records">2,847</p>
                        <p class="health-detail">All data types</p>
                    </div>
                </div>
                <div class="health-card data-quality">
                    <div class="health-icon">✅</div>
                    <div class="health-info">
                        <p class="health-label"><?php _e('Data Quality Score', 'beeunity'); ?></p>
                        <p class="health-value" id="quality-score">94.2%</p>
                        <p class="health-detail">Excellent</p>
                    </div>
                </div>
                <div class="health-card storage">
                    <div class="health-icon">💾</div>
                    <div class="health-info">
                        <p class="health-label"><?php _e('Storage Used', 'beeunity'); ?></p>
                        <p class="health-value" id="storage-used">2.4 MB</p>
                        <p class="health-detail">/ 50 MB available</p>
                    </div>
                </div>
                <div class="health-card last-backup">
                    <div class="health-icon">🔄</div>
                    <div class="health-info">
                        <p class="health-label"><?php _e('Last Backup', 'beeunity'); ?></p>
                        <p class="health-value" id="last-backup">Today</p>
                        <p class="health-detail">1 hour ago</p>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="beeunity-card overview-stats">
                <div class="card-header">
                    <h2><?php _e('📊 Data Summary by Type', 'beeunity'); ?></h2>
                </div>
                <div class="stats-summary-grid">
                    <div class="summary-item">
                        <span class="summary-icon">🐝</span>
                        <span class="summary-label">Hive Records</span>
                        <span class="summary-value">856</span>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 85%;"></div>
                        </div>
                    </div>
                    <div class="summary-item">
                        <span class="summary-icon">🌡️</span>
                        <span class="summary-label">Weather Data</span>
                        <span class="summary-value">1,205</span>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 92%;"></div>
                        </div>
                    </div>
                    <div class="summary-item">
                        <span class="summary-icon">🍯</span>
                        <span class="summary-label">Harvest Records</span>
                        <span class="summary-value">432</span>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 78%;"></div>
                        </div>
                    </div>
                    <div class="summary-item">
                        <span class="summary-icon">💰</span>
                        <span class="summary-label">Market Data</span>
                        <span class="summary-value">354</span>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 72%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Timeline -->
            <div class="beeunity-card timeline-card">
                <div class="card-header">
                    <h2><?php _e('📅 Data Collection Timeline', 'beeunity'); ?></h2>
                </div>
                <div class="data-timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot success"></div>
                        <div class="timeline-content">
                            <h4>Jan 10, 2026 - Today</h4>
                            <p>12 new hive inspections recorded</p>
                            <p class="timeline-meta">✅ All data validated</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot success"></div>
                        <div class="timeline-content">
                            <h4>Jan 8-9, 2026</h4>
                            <p>Weekend: 48 weather data points collected</p>
                            <p class="timeline-meta">✅ Complete dataset</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot warning"></div>
                        <div class="timeline-content">
                            <h4>Jan 7, 2026</h4>
                            <p>Market data sync - 3 price updates</p>
                            <p class="timeline-meta">⚠️ 1 entry needs review</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot success"></div>
                        <div class="timeline-content">
                            <h4>Jan 1-6, 2026</h4>
                            <p>Weekly harvest planning: 156 records</p>
                            <p class="timeline-meta">✅ Monthly baseline established</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== EXPORT TAB ===== -->
        <div class="data-tab-content" id="export">
            <div class="beeunity-card export-card">
                <div class="card-header">
                    <h2><?php _e('📤 Export Your Data', 'beeunity'); ?></h2>
                    <p class="card-subtitle">Download data in multiple formats for analysis and backup</p>
                </div>
                <div class="export-options">
                    <div class="export-section">
                        <h3>📊 Select Data to Export</h3>
                        <div class="export-checkboxes">
                            <label class="checkbox-item">
                                <input type="checkbox" name="export-hive" checked>
                                <span class="checkbox-label">🐝 Hive Data (856 records)</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="export-weather" checked>
                                <span class="checkbox-label">🌡️ Weather Data (1,205 records)</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="export-harvest" checked>
                                <span class="checkbox-label">🍯 Harvest Records (432 records)</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="export-market" checked>
                                <span class="checkbox-label">💰 Market Data (354 records)</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="export-acoustic">
                                <span class="checkbox-label">🎵 Acoustic Analysis (128 records)</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="export-cv">
                                <span class="checkbox-label">🔍 CV Detection Data (245 records)</span>
                            </label>
                        </div>
                    </div>

                    <div class="export-section">
                        <h3>📁 Choose Export Format</h3>
                        <div class="format-options">
                            <button class="format-btn" data-format="csv">
                                <span class="format-icon">📄</span>
                                <span class="format-name">CSV</span>
                                <span class="format-desc">Excel compatible</span>
                            </button>
                            <button class="format-btn" data-format="json">
                                <span class="format-icon">{ }</span>
                                <span class="format-name">JSON</span>
                                <span class="format-desc">Developer friendly</span>
                            </button>
                            <button class="format-btn" data-format="xlsx">
                                <span class="format-icon">📊</span>
                                <span class="format-name">Excel</span>
                                <span class="format-desc">XLSX format</span>
                            </button>
                            <button class="format-btn" data-format="pdf">
                                <span class="format-icon">📋</span>
                                <span class="format-name">PDF Report</span>
                                <span class="format-desc">Professional report</span>
                            </button>
                        </div>
                    </div>

                    <div class="export-section">
                        <h3>📅 Date Range</h3>
                        <div class="date-range">
                            <input type="date" id="export-from" value="2025-10-01" class="date-input">
                            <span class="date-separator">→</span>
                            <input type="date" id="export-to" value="2026-01-12" class="date-input">
                        </div>
                    </div>

                    <button class="btn-export-full" id="export-btn">
                        <span>📤</span> Export Selected Data
                    </button>
                </div>

                <!-- Recent Exports -->
                <div class="recent-exports">
                    <h3>📋 Recent Exports</h3>
                    <div class="export-list">
                        <div class="export-item">
                            <span class="export-icon">📄</span>
                            <span class="export-name">Hive_Data_2026-01-10.csv</span>
                            <span class="export-size">245 KB</span>
                            <button class="export-action">⬇️ Download</button>
                        </div>
                        <div class="export-item">
                            <span class="export-icon">📊</span>
                            <span class="export-name">Complete_Report_2025.xlsx</span>
                            <span class="export-size">1.2 MB</span>
                            <button class="export-action">⬇️ Download</button>
                        </div>
                        <div class="export-item">
                            <span class="export-icon">{ }</span>
                            <span class="export-name">Market_Analysis.json</span>
                            <span class="export-size">156 KB</span>
                            <button class="export-action">⬇️ Download</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== IMPORT TAB ===== -->
        <div class="data-tab-content" id="import">
            <div class="beeunity-card import-card">
                <div class="card-header">
                    <h2><?php _e('📥 Import Data', 'beeunity'); ?></h2>
                    <p class="card-subtitle">Upload data from external sources to expand your dataset</p>
                </div>
                <div class="import-section">
                    <div class="upload-area" id="upload-area">
                        <div class="upload-icon">📁</div>
                        <h3>Drag & drop files here</h3>
                        <p>or click to browse</p>
                        <input type="file" id="file-input" multiple accept=".csv,.json,.xlsx" style="display: none;">
                    </div>

                    <div class="import-info">
                        <h3>✅ Supported Formats</h3>
                        <ul>
                            <li>📄 CSV - Comma-separated values</li>
                            <li>📊 XLSX - Excel spreadsheet</li>
                            <li>{ } JSON - JavaScript Object Notation</li>
                        </ul>

                        <h3>⚠️ Import Guidelines</h3>
                        <ul>
                            <li>Maximum file size: 50 MB</li>
                            <li>Data will be validated before import</li>
                            <li>Duplicates will be detected and handled</li>
                            <li>Original data is preserved (import adds/updates)</li>
                        </ul>
                    </div>

                    <button class="btn-import-full" id="import-btn">
                        <span>📥</span> Import Data File
                    </button>
                </div>

                <!-- Import History -->
                <div class="import-history">
                    <h3>📋 Import History</h3>
                    <div class="history-list">
                        <div class="history-item success">
                            <span class="history-date">Jan 8, 2026</span>
                            <span class="history-file">Weather_Data_Weekly.csv</span>
                            <span class="history-status">✅ Success</span>
                            <span class="history-count">245 records imported</span>
                        </div>
                        <div class="history-item success">
                            <span class="history-date">Jan 5, 2026</span>
                            <span class="history-file">Harvest_Records.xlsx</span>
                            <span class="history-status">✅ Success</span>
                            <span class="history-count">156 records imported</span>
                        </div>
                        <div class="history-item warning">
                            <span class="history-date">Jan 1, 2026</span>
                            <span class="history-file">Market_Data.csv</span>
                            <span class="history-status">⚠️ Partial</span>
                            <span class="history-count">89 of 92 records imported</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== VISUALIZATION TAB ===== -->
        <div class="data-tab-content" id="visualization">
            <div class="beeunity-card visualization-card">
                <div class="card-header">
                    <h2><?php _e('🎨 Data Visualizations', 'beeunity'); ?></h2>
                </div>
                <div class="visualization-grid">
                    <!-- Production Over Time -->
                    <div class="viz-card">
                        <h3>🍯 Honey Production Over Time</h3>
                        <div class="chart-container">
                            <div class="mini-chart">
                                <div class="bar" style="height: 40%;"></div>
                                <div class="bar" style="height: 65%;"></div>
                                <div class="bar" style="height: 50%;"></div>
                                <div class="bar" style="height: 80%;"></div>
                                <div class="bar" style="height: 90%;"></div>
                                <div class="bar" style="height: 100%;"></div>
                                <div class="bar" style="height: 85%;"></div>
                                <div class="bar" style="height: 75%;"></div>
                            </div>
                            <p class="chart-note">Last 8 months trend</p>
                        </div>
                    </div>

                    <!-- Hive Health Distribution -->
                    <div class="viz-card">
                        <h3>🐝 Hive Health Distribution</h3>
                        <div class="pie-chart">
                            <div class="pie-segment excellent"></div>
                            <div class="pie-segment good"></div>
                            <div class="pie-segment fair"></div>
                            <div class="pie-segment poor"></div>
                        </div>
                        <div class="pie-legend">
                            <span>🟢 Excellent: 67%</span>
                            <span>🟡 Good: 23%</span>
                            <span>🟠 Fair: 8%</span>
                            <span>🔴 Poor: 2%</span>
                        </div>
                    </div>

                    <!-- Weather Patterns -->
                    <div class="viz-card">
                        <h3>🌡️ Temperature Patterns</h3>
                        <div class="heat-map">
                            <div class="heat-row">
                                <span class="heat-cell" style="background: #60A5FA;"></span>
                                <span class="heat-cell" style="background: #93C5FD;"></span>
                                <span class="heat-cell" style="background: #BFDBFE;"></span>
                                <span class="heat-cell" style="background: #93C5FD;"></span>
                            </div>
                            <div class="heat-row">
                                <span class="heat-cell" style="background: #34D399;"></span>
                                <span class="heat-cell" style="background: #6EE7B7;"></span>
                                <span class="heat-cell" style="background: #A7F3D0;"></span>
                                <span class="heat-cell" style="background: #6EE7B7;"></span>
                            </div>
                            <div class="heat-row">
                                <span class="heat-cell" style="background: #FBBF24;"></span>
                                <span class="heat-cell" style="background: #FCD34D;"></span>
                                <span class="heat-cell" style="background: #FDE68A;"></span>
                                <span class="heat-cell" style="background: #FCD34D;"></span>
                            </div>
                        </div>
                        <p class="chart-note">Cool → Normal → Warm</p>
                    </div>

                    <!-- Market Price Trends -->
                    <div class="viz-card">
                        <h3>💰 Market Price Trends</h3>
                        <div class="trend-chart">
                            <svg viewBox="0 0 300 100" class="trend-svg">
                                <polyline points="0,80 50,60 100,70 150,40 200,30 250,50 300,25" />
                                <circle cx="0" cy="80" r="3" />
                                <circle cx="300" cy="25" r="3" />
                            </svg>
                        </div>
                        <p class="chart-note">Uptrend: +25% over 6 months</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== AI INSIGHTS TAB ===== -->
        <div class="data-tab-content" id="insights">
            <div class="beeunity-card insights-card">
                <div class="card-header">
                    <h2><?php _e('💡 AI-Powered Data Insights', 'beeunity'); ?></h2>
                </div>
                <div class="insights-grid">
                    <div class="insight-item high-priority">
                        <div class="insight-icon">⚡</div>
                        <div class="insight-content">
                            <h4>Peak Production Window Identified</h4>
                            <p>Your data shows maximum honey production occurs Jan-Feb. Plan accordingly for increased super management.</p>
                            <p class="insight-action">→ View harvest calendar</p>
                        </div>
                    </div>

                    <div class="insight-item medium-priority">
                        <div class="insight-icon">📊</div>
                        <div class="insight-content">
                            <h4>Market Price Correlation</h4>
                            <p>AI analysis reveals 87% correlation between rainfall and honey quality. Monitor weather patterns closely.</p>
                            <p class="insight-action">→ View weather forecast</p>
                        </div>
                    </div>

                    <div class="insight-item high-priority">
                        <div class="insight-icon">🎯</div>
                        <div class="insight-content">
                            <h4>Optimization Opportunity</h4>
                            <p>Hive #3 shows 12% lower productivity. Data suggests potential space congestion during peak flow.</p>
                            <p class="insight-action">→ View hive details</p>
                        </div>
                    </div>

                    <div class="insight-item medium-priority">
                        <div class="insight-icon">💰</div>
                        <div class="insight-content">
                            <h4>Revenue Forecast Updated</h4>
                            <p>Based on current data trends, projected annual revenue: 285,000 KES (+12% vs last year).</p>
                            <p class="insight-action">→ View detailed forecast</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== BACKUP & RESTORE TAB ===== -->
        <div class="data-tab-content" id="backup">
            <div class="beeunity-card backup-card">
                <div class="card-header">
                    <h2><?php _e('💾 Data Backup & Restore', 'beeunity'); ?></h2>
                </div>
                <div class="backup-sections">
                    <div class="backup-section create">
                        <h3>📤 Create Backup</h3>
                        <p class="section-desc">Create a complete backup of all your BeeUnity data for safekeeping</p>
                        <div class="backup-info">
                            <div class="info-item">
                                <span class="info-label">Last Backup:</span>
                                <span class="info-value">Today at 1:45 PM</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Backup Size:</span>
                                <span class="info-value">2.4 MB</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Auto-Backup:</span>
                                <span class="info-value">✅ Enabled (Daily)</span>
                            </div>
                        </div>
                        <button class="btn-backup">
                            <span>💾</span> Create Backup Now
                        </button>
                    </div>

                    <div class="backup-section restore">
                        <h3>📥 Restore from Backup</h3>
                        <p class="section-desc">Restore your data from a previous backup point</p>
                        <div class="backup-list">
                            <div class="backup-item">
                                <span class="backup-date">Jan 12, 2026 - 1:45 PM</span>
                                <span class="backup-status">✅ Latest</span>
                                <button class="btn-restore">Restore</button>
                            </div>
                            <div class="backup-item">
                                <span class="backup-date">Jan 11, 2026 - 11:30 PM</span>
                                <span class="backup-status">✅ Available</span>
                                <button class="btn-restore">Restore</button>
                            </div>
                            <div class="backup-item">
                                <span class="backup-date">Jan 10, 2026 - 10:15 PM</span>
                                <span class="backup-status">✅ Available</span>
                                <button class="btn-restore">Restore</button>
                            </div>
                            <div class="backup-item">
                                <span class="backup-date">Jan 9, 2026 - 9:00 PM</span>
                                <span class="backup-status">✅ Available</span>
                                <button class="btn-restore">Restore</button>
                            </div>
                        </div>
                    </div>

                    <div class="backup-section schedule">
                        <h3>⏰ Backup Schedule</h3>
                        <p class="section-desc">Configure automatic backup settings</p>
                        <div class="schedule-options">
                            <label class="radio-item">
                                <input type="radio" name="backup-frequency" value="daily" checked>
                                <span>🔵 Daily Backups</span>
                            </label>
                            <label class="radio-item">
                                <input type="radio" name="backup-frequency" value="weekly">
                                <span>🔵 Weekly Backups</span>
                            </label>
                            <label class="radio-item">
                                <input type="radio" name="backup-frequency" value="monthly">
                                <span>🔵 Monthly Backups</span>
                            </label>
                        </div>
                        <button class="btn-save-schedule">
                            <span>💾</span> Save Schedule
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== DATA MANAGEMENT STYLES ===== */
.beeunity-data {
    background: #FAFBFC;
}

/* ===== DATA TABS ===== */
.data-tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    border-bottom: 2px solid #E5E7EB;
    flex-wrap: wrap;
}

.data-tab-button {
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

.data-tab-button:hover {
    color: #1F2937;
}

.data-tab-button.active {
    color: #3B82F6;
    border-bottom-color: #3B82F6;
}

.data-tab-content {
    display: none;
    animation: fadeIn 0.3s ease;
}

.data-tab-content.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== DATA HEALTH GRID ===== */
.data-health-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem;
    margin-bottom: 2rem;
}

.health-card {
    background: linear-gradient(135deg, #F0F9FF 0%, #F0FDF4 100%);
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E0E7FF;
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    transition: all 0.3s ease;
}

.health-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.health-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.health-info {
    flex: 1;
}

.health-label {
    margin: 0;
    color: #6B7280;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.health-value {
    margin: 0.5rem 0 0.25rem 0;
    color: #1F2937;
    font-size: 1.5rem;
    font-weight: 700;
}

.health-detail {
    margin: 0;
    color: #9CA3AF;
    font-size: 0.8rem;
}

/* ===== STATS SUMMARY ===== */
.stats-summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.summary-item {
    background: white;
    border-radius: 8px;
    padding: 1.25rem;
    border: 2px solid #E5E7EB;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.summary-icon {
    font-size: 1.75rem;
}

.summary-label {
    color: #6B7280;
    font-weight: 600;
    font-size: 0.9rem;
}

.summary-value {
    color: #1F2937;
    font-size: 1.75rem;
    font-weight: 700;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background: #E5E7EB;
    border-radius: 10px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #10B981 0%, #3B82F6 100%);
    border-radius: 10px;
}

/* ===== TIMELINE ===== */
.data-timeline {
    position: relative;
    padding: 1.5rem 0;
}

.timeline-item {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 2rem;
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 11px;
    top: 40px;
    width: 2px;
    height: calc(100% + 10px);
    background: #E5E7EB;
}

.timeline-dot {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    flex-shrink: 0;
    border: 3px solid white;
    box-shadow: 0 0 0 2px #E5E7EB;
}

.timeline-dot.success {
    background: #10B981;
    box-shadow: 0 0 0 2px #10B981;
}

.timeline-dot.warning {
    background: #F59E0B;
    box-shadow: 0 0 0 2px #F59E0B;
}

.timeline-content h4 {
    margin: 0 0 0.25rem 0;
    color: #1F2937;
    font-weight: 700;
}

.timeline-content p {
    margin: 0.25rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

.timeline-meta {
    font-size: 0.85rem;
    color: #9CA3AF;
    margin-top: 0.25rem;
}

/* ===== EXPORT SECTION ===== */
.export-options {
    padding: 1.5rem 0;
}

.export-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #F3F4F6;
}

.export-section:last-of-type {
    border-bottom: none;
}

.export-section h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
    font-weight: 700;
}

.export-checkboxes {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.checkbox-item {
    display: flex;
    gap: 0.75rem;
    align-items: center;
    cursor: pointer;
    padding: 0.75rem;
    border-radius: 6px;
    transition: background 0.2s ease;
}

.checkbox-item:hover {
    background: #F3F4F6;
}

.checkbox-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.checkbox-label {
    color: #374151;
    font-weight: 500;
}

.format-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 1rem;
}

.format-btn {
    background: white;
    border: 2px solid #E5E7EB;
    border-radius: 8px;
    padding: 1.25rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    align-items: center;
}

.format-btn:hover {
    border-color: #3B82F6;
    background: #F0F9FF;
    transform: translateY(-2px);
}

.format-icon {
    font-size: 1.75rem;
}

.format-name {
    font-weight: 700;
    color: #1F2937;
}

.format-desc {
    font-size: 0.75rem;
    color: #9CA3AF;
}

.date-range {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.date-input {
    flex: 1;
    padding: 0.75rem;
    border: 2px solid #E5E7EB;
    border-radius: 6px;
    font-size: 0.95rem;
    min-width: 150px;
}

.date-separator {
    color: #9CA3AF;
    font-weight: 700;
}

.btn-export-full,
.btn-import-full {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    gap: 0.5rem;
    align-items: center;
    justify-content: center;
    margin-top: 1.5rem;
}

.btn-export-full:hover,
.btn-import-full:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
}

/* ===== RECENT EXPORTS ===== */
.recent-exports {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid #F3F4F6;
}

.recent-exports h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
}

.export-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.export-item {
    background: #F9FAFB;
    border-radius: 8px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border: 1px solid #E5E7EB;
}

.export-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}

.export-name {
    flex: 1;
    color: #1F2937;
    font-weight: 600;
}

.export-size {
    color: #9CA3AF;
    font-size: 0.9rem;
    min-width: 80px;
}

.export-action {
    background: #10B981;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s ease;
}

.export-action:hover {
    background: #059669;
}

/* ===== IMPORT SECTION ===== */
.import-section {
    padding: 1.5rem 0;
}

.upload-area {
    border: 3px dashed #3B82F6;
    border-radius: 12px;
    padding: 3rem 2rem;
    text-align: center;
    background: #F0F9FF;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 2rem;
}

.upload-area:hover {
    background: #E0F2FE;
    border-color: #1E40AF;
}

.upload-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.upload-area h3 {
    margin: 0.5rem 0;
    color: #1F2937;
}

.upload-area p {
    margin: 0;
    color: #6B7280;
    font-size: 0.95rem;
}

.import-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.import-info h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
    font-size: 1rem;
    font-weight: 700;
}

.import-info ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.import-info li {
    padding: 0.5rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

/* ===== IMPORT HISTORY ===== */
.import-history {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid #F3F4F6;
}

.import-history h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
}

.history-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.history-item {
    background: white;
    border-radius: 8px;
    padding: 1rem;
    border-left: 4px solid #E5E7EB;
    display: grid;
    grid-template-columns: 100px 1fr 100px 150px;
    gap: 1rem;
    align-items: center;
}

.history-item.success {
    border-left-color: #10B981;
}

.history-item.warning {
    border-left-color: #F59E0B;
}

.history-date,
.history-file,
.history-status,
.history-count {
    color: #6B7280;
    font-size: 0.9rem;
}

.history-file {
    color: #1F2937;
    font-weight: 600;
}

.history-status {
    font-weight: 700;
}

/* ===== VISUALIZATION ===== */
.visualization-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.viz-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
    transition: all 0.3s ease;
}

.viz-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.viz-card h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
    font-size: 1rem;
    font-weight: 700;
}

.chart-container {
    margin: 1rem 0;
}

.mini-chart {
    display: flex;
    align-items: flex-end;
    gap: 0.75rem;
    height: 140px;
    margin-bottom: 1rem;
}

.bar {
    flex: 1;
    background: linear-gradient(180deg, #3B82F6 0%, #1E40AF 100%);
    border-radius: 6px 6px 0 0;
    transition: all 0.3s ease;
}

.bar:hover {
    opacity: 0.8;
}

.chart-note,
.chart-label {
    margin: 0;
    color: #9CA3AF;
    font-size: 0.85rem;
    text-align: center;
}

.pie-chart {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin: 1.5rem 0;
    height: 120px;
}

.pie-segment {
    width: 60px;
    height: 60px;
    border-radius: 50%;
}

.pie-segment.excellent {
    background: #10B981;
}

.pie-segment.good {
    background: #FCD34D;
}

.pie-segment.fair {
    background: #F97316;
}

.pie-segment.poor {
    background: #EF4444;
}

.pie-legend {
    display: grid;
    gap: 0.5rem;
    margin-top: 1rem;
    font-size: 0.9rem;
    color: #6B7280;
}

.heat-map {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin: 1rem 0;
}

.heat-row {
    display: flex;
    gap: 0.5rem;
}

.heat-cell {
    flex: 1;
    height: 40px;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.heat-cell:hover {
    transform: scale(1.1);
}

.trend-chart {
    margin: 1rem 0;
    padding: 1rem;
    background: #F9FAFB;
    border-radius: 8px;
}

.trend-svg {
    width: 100%;
    height: 100px;
    stroke: #3B82F6;
    stroke-width: 2;
    fill: none;
}

.trend-svg polyline {
    stroke: url(#gradient);
}

.trend-svg circle {
    fill: #3B82F6;
}

/* ===== INSIGHTS ===== */
.insights-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.insight-item {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    border-left: 4px solid #E5E7EB;
    display: flex;
    gap: 1.25rem;
    transition: all 0.3s ease;
}

.insight-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.insight-item.high-priority {
    border-left-color: #EF4444;
    background: linear-gradient(90deg, rgba(239, 68, 68, 0.05) 0%, transparent 100%);
}

.insight-item.medium-priority {
    border-left-color: #F59E0B;
    background: linear-gradient(90deg, rgba(245, 158, 11, 0.05) 0%, transparent 100%);
}

.insight-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.insight-content {
    flex: 1;
}

.insight-content h4 {
    margin: 0 0 0.5rem 0;
    color: #1F2937;
    font-size: 1rem;
}

.insight-content p {
    margin: 0.5rem 0;
    color: #6B7280;
    font-size: 0.95rem;
}

.insight-action {
    color: #3B82F6;
    font-weight: 600;
    text-decoration: underline;
    cursor: pointer;
    margin-top: 0.5rem;
}

/* ===== BACKUP ===== */
.backup-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.backup-section {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
}

.backup-section h3 {
    margin: 0 0 0.5rem 0;
    color: #1F2937;
    font-size: 1rem;
    font-weight: 700;
}

.section-desc {
    margin: 0 0 1rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

.backup-info {
    background: #F9FAFB;
    border-radius: 8px;
    padding: 1rem;
    margin: 1rem 0;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #E5E7EB;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    color: #6B7280;
    font-weight: 600;
}

.info-value {
    color: #1F2937;
    font-weight: 700;
}

.btn-backup,
.btn-save-schedule {
    width: 100%;
    padding: 0.875rem;
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    gap: 0.5rem;
    align-items: center;
    justify-content: center;
}

.btn-backup:hover,
.btn-save-schedule:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(16, 185, 129, 0.3);
}

.backup-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin: 1rem 0;
}

.backup-item {
    background: #F9FAFB;
    border-radius: 8px;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #E5E7EB;
}

.backup-date {
    color: #1F2937;
    font-weight: 600;
    flex: 1;
}

.backup-status {
    color: #10B981;
    font-weight: 700;
    margin: 0 1rem;
}

.btn-restore {
    background: #3B82F6;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn-restore:hover {
    background: #1E40AF;
}

.schedule-options {
    background: #F9FAFB;
    border-radius: 8px;
    padding: 1rem;
    margin: 1rem 0;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.radio-item {
    display: flex;
    gap: 0.75rem;
    align-items: center;
    cursor: pointer;
    padding: 0.5rem;
}

.radio-item input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.card-subtitle {
    margin: 0.5rem 0 0 0;
    color: #6B7280;
    font-size: 0.9rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('📊 Data Management Center initialized');
    
    // Tab switching
    const dataTabButtons = document.querySelectorAll('.data-tab-button');
    const dataTabContents = document.querySelectorAll('.data-tab-content');
    
    dataTabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            dataTabButtons.forEach(b => b.classList.remove('active'));
            dataTabContents.forEach(c => c.classList.remove('active'));
            
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
            
            console.log(`📊 Switched to ${targetTab} tab`);
        });
    });
    
    // Export functionality
    document.getElementById('export-btn')?.addEventListener('click', function() {
        alert('📤 Export initiated! Your data is being prepared...');
        console.log('📤 Export triggered');
    });
    
    // Import functionality
    const uploadArea = document.getElementById('upload-area');
    const fileInput = document.getElementById('file-input');
    
    if (uploadArea && fileInput) {
        uploadArea.addEventListener('click', () => fileInput.click());
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#1E40AF';
            uploadArea.style.background = '#E0F2FE';
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.style.borderColor = '#3B82F6';
            uploadArea.style.background = '#F0F9FF';
        });
        
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const fileName = this.files[0].name;
                alert(`📥 File "${fileName}" selected for import!`);
                console.log(`📥 File selected: ${fileName}`);
            }
        });
    }
    
    // Backup functionality
    document.querySelector('.btn-backup')?.addEventListener('click', function() {
        alert('💾 Backup created successfully!');
        console.log('💾 Backup created');
    });
    
    console.log('✅ Data Management Center ready!');
});
</script>

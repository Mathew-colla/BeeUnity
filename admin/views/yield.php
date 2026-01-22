<?php
/**
 * Honey Yield Optimizer & Harvest Intelligence
 * Advanced production forecasting, optimization, and yield analytics
 */

if (!defined('ABSPATH')) exit;

$hives = BEEUNITY_HIVES;
?>

<div class="wrap beeunity-yield">
    <h1><?php _e('🍯 Honey Yield Optimizer Pro', 'beeunity'); ?></h1>
    
    <div class="beeunity-header">
        <p><?php _e('AI-powered yield forecasting, production optimization, and harvest intelligence system for maximum honey output.', 'beeunity'); ?></p>
    </div>
    
    <div class="beeunity-content">
        <!-- Header Stats Dashboard -->
        <div class="yield-stats-header">
            <div class="stat-card stat-annual">
                <div class="stat-icon">🍯</div>
                <div class="stat-content">
                    <p class="stat-label"><?php _e('Annual Target Yield', 'beeunity'); ?></p>
                    <p class="stat-value" id="annual-target">--</p>
                    <p class="stat-unit">kg/year</p>
                </div>
            </div>
            <div class="stat-card stat-projected">
                <div class="stat-icon">📈</div>
                <div class="stat-content">
                    <p class="stat-label"><?php _e('Projected Yield', 'beeunity'); ?></p>
                    <p class="stat-value" id="projected-yield">--</p>
                    <p class="stat-unit">kg (This Season)</p>
                </div>
            </div>
            <div class="stat-card stat-efficiency">
                <div class="stat-icon">⚡</div>
                <div class="stat-content">
                    <p class="stat-label"><?php _e('Efficiency Score', 'beeunity'); ?></p>
                    <p class="stat-value" id="efficiency-score">--</p>
                    <p class="stat-unit">%</p>
                </div>
            </div>
            <div class="stat-card stat-revenue">
                <div class="stat-icon">💰</div>
                <div class="stat-content">
                    <p class="stat-label"><?php _e('Estimated Revenue', 'beeunity'); ?></p>
                    <p class="stat-value" id="estimated-revenue">--</p>
                    <p class="stat-unit">KES (Market Rate)</p>
                </div>
            </div>
        </div>

        <!-- Hive Selector & Analysis -->
        <div class="beeunity-card card-hive-analysis">
            <div class="card-header yield-header">
                <h2><?php _e('🔬 Individual Hive Yield Analysis', 'beeunity'); ?></h2>
                <span class="card-badge">Detailed Forecasting</span>
            </div>
            <div class="selector-section">
                <select id="yield-hive-selector" class="premium-select">
                    <?php foreach ($hives as $hive_id => $hive): ?>
                    <option value="<?php echo esc_attr($hive['name'] ?? 'Hive ' . $hive_id); ?>" 
                            data-hive-id="<?php echo esc_attr($hive_id); ?>"
                            data-lat="<?php echo esc_attr($hive['lat']); ?>" 
                            data-lon="<?php echo esc_attr($hive['lon']); ?>">
                        <?php echo esc_html($hive['name'] ?? 'Hive ' . $hive_id); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <button id="analyze-yield-btn" class="btn-load-premium">
                    <span class="btn-icon">📊</span>
                    <?php _e('Analyze Yield', 'beeunity'); ?>
                </button>
            </div>
            <div id="hive-yield-analysis">
                <div class="prediction-placeholder">
                    <svg class="placeholder-icon" viewBox="0 0 24 24">
                        <path d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/>
                    </svg>
                    <p><?php _e('Select a hive to view detailed yield analytics...', 'beeunity'); ?></p>
                </div>
            </div>
        </div>

        <!-- Yield Factors Breakdown -->
        <div class="beeunity-card card-factors">
            <div class="card-header factors-header">
                <h2><?php _e('🎯 Yield Optimization Factors', 'beeunity'); ?></h2>
                <span class="card-badge">Performance Drivers</span>
            </div>
            <div class="factors-grid">
                <!-- Colony Strength Factor -->
                <div class="factor-card strength">
                    <div class="factor-header">
                        <h3>👥 Colony Population Strength</h3>
                        <span class="factor-icon">🐝</span>
                    </div>
                    <div class="factor-content">
                        <div class="factor-description">
                            <p><strong>Impact on Yield:</strong> +25-30% for strong colonies</p>
                            <p><strong>Optimal Population:</strong> 40,000-60,000 bees</p>
                            <p><strong>Peak Season:</strong> December - February</p>
                        </div>
                        <div class="optimization-tips">
                            <h4>🚀 Optimization Strategies:</h4>
                            <ul>
                                <li>✅ Split weak colonies in spring</li>
                                <li>✅ Combine small units before flow</li>
                                <li>✅ Requeen with production-focused genetics</li>
                                <li>✅ Monitor brood patterns monthly</li>
                                <li>✅ Supplemental feeding before main flow</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Nectar Flow Factor -->
                <div class="factor-card nectar">
                    <div class="factor-header">
                        <h3>🌼 Nectar Flow Availability</h3>
                        <span class="factor-icon">🌻</span>
                    </div>
                    <div class="factor-content">
                        <div class="factor-description">
                            <p><strong>Impact on Yield:</strong> +40-50% during peak flow</p>
                            <p><strong>Flow Duration:</strong> 6-8 weeks optimal</p>
                            <p><strong>Critical Timing:</strong> Colony strength alignment</p>
                        </div>
                        <div class="optimization-tips">
                            <h4>🚀 Optimization Strategies:</h4>
                            <ul>
                                <li>✅ Plant flowering crops nearby</li>
                                <li>✅ Monitor NDVI vegetation index</li>
                                <li>✅ Time splits for peak flow</li>
                                <li>✅ Scout for wildflower blooms</li>
                                <li>✅ Manage competition (other apiaries)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Weather Factor -->
                <div class="factor-card weather">
                    <div class="factor-header">
                        <h3>☀️ Weather & Climate Conditions</h3>
                        <span class="factor-icon">🌤️</span>
                    </div>
                    <div class="factor-content">
                        <div class="factor-description">
                            <p><strong>Optimal Temp:</strong> 18-30°C</p>
                            <p><strong>Humidity:</strong> 40-60% ideal</p>
                            <p><strong>Rain Impact:</strong> 2mm+ stops foraging</p>
                        </div>
                        <div class="optimization-tips">
                            <h4>🚀 Optimization Strategies:</h4>
                            <ul>
                                <li>✅ Provide shade in extreme heat</li>
                                <li>✅ Ensure water sources nearby</li>
                                <li>✅ Ventilate hives in humidity</li>
                                <li>✅ Winter wrapping in cold periods</li>
                                <li>✅ Monitor temperature trends</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Space Management Factor -->
                <div class="factor-card space">
                    <div class="factor-header">
                        <h3>📦 Comb Space & Equipment</h3>
                        <span class="factor-icon">🏠</span>
                    </div>
                    <div class="factor-content">
                        <div class="factor-description">
                            <p><strong>Space Impact:</strong> +35% yield with proper expansion</p>
                            <p><strong>Congestion Loss:</strong> -40% without space management</p>
                            <p><strong>Optimal Ratio:</strong> 1 super per 50k bees</p>
                        </div>
                        <div class="optimization-tips">
                            <h4>🚀 Optimization Strategies:</h4>
                            <ul>
                                <li>✅ Add supers before congestion</li>
                                <li>✅ Provide drawn comb when possible</li>
                                <li>✅ Reduce entrances for heat control</li>
                                <li>✅ Manage burr comb regularly</li>
                                <li>✅ Keep equipment in good condition</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Disease & Pest Factor -->
                <div class="factor-card health">
                    <div class="factor-header">
                        <h3>🦂 Disease & Pest Management</h3>
                        <span class="factor-icon">🛡️</span>
                    </div>
                    <div class="factor-content">
                        <div class="factor-description">
                            <p><strong>Health Impact:</strong> Varroa reduces yield 20-40%</p>
                            <p><strong>Colony Loss:</strong> Prevention > Treatment</p>
                            <p><strong>Treatment Timing:</strong> Before population surge</p>
                        </div>
                        <div class="optimization-tips">
                            <h4>🚀 Optimization Strategies:</h4>
                            <ul>
                                <li>✅ Monthly mite monitoring</li>
                                <li>✅ Preventive treatments (spring/fall)</li>
                                <li>✅ Remove drone brood frames</li>
                                <li>✅ Requeen with mite-resistant genetics</li>
                                <li>✅ Screen bottom boards installed</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Genetics & Queen Factor -->
                <div class="factor-card genetics">
                    <div class="factor-header">
                        <h3>👑 Queen Quality & Genetics</h3>
                        <span class="factor-icon">⭐</span>
                    </div>
                    <div class="factor-content">
                        <div class="factor-description">
                            <p><strong>Genetic Impact:</strong> +30% from superior genetics</p>
                            <p><strong>Queen Age:</strong> Peak performance at 2-3 years</p>
                            <p><strong>Replace Every:</strong> 2-3 years for consistency</p>
                        </div>
                        <div class="optimization-tips">
                            <h4>🚀 Optimization Strategies:</h4>
                            <ul>
                                <li>✅ Source from tested production lines</li>
                                <li>✅ Annual requeening schedule</li>
                                <li>✅ Select for honey production traits</li>
                                <li>✅ Maintain genetic diversity</li>
                                <li>✅ Track hive performance records</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Yield Prediction Calendar -->
        <div class="beeunity-card card-calendar">
            <div class="card-header calendar-header">
                <h2><?php _e('📅 Annual Yield Calendar & Milestones', 'beeunity'); ?></h2>
                <span class="card-badge">Production Timeline</span>
            </div>
            <div class="yield-calendar">
                <div class="month-block jan">
                    <h3>January 🌞</h3>
                    <div class="month-content">
                        <p class="season-name">Summer - Peak Flow</p>
                        <ul class="tasks">
                            <li>🎯 Maximum nectar availability</li>
                            <li>📊 Expected yield: 60-80kg</li>
                            <li>✅ Add honey supers weekly</li>
                            <li>✅ Monitor swarming tendency</li>
                            <li>💰 Revenue: 48-64k KES</li>
                        </ul>
                    </div>
                </div>

                <div class="month-block feb">
                    <h3>February ☀️</h3>
                    <div class="month-content">
                        <p class="season-name">Peak Production Month</p>
                        <ul class="tasks">
                            <li>🎯 Highest yield month</li>
                            <li>📊 Expected yield: 70-90kg</li>
                            <li>✅ Continuous super rotation</li>
                            <li>✅ Manage bee space carefully</li>
                            <li>💰 Revenue: 56-72k KES</li>
                        </ul>
                    </div>
                </div>

                <div class="month-block mar">
                    <h3>March 🌸</h3>
                    <div class="month-content">
                        <p class="season-name">Spring - Secondary Flow</p>
                        <ul class="tasks">
                            <li>🎯 Transition to spring flow</li>
                            <li>📊 Expected yield: 40-60kg</li>
                            <li>✅ Begin brood expansion</li>
                            <li>✅ Prepare for winter</li>
                            <li>💰 Revenue: 32-48k KES</li>
                        </ul>
                    </div>
                </div>

                <div class="month-block apr">
                    <h3>April 🌺</h3>
                    <div class="month-content">
                        <p class="season-name">Maintenance Period</p>
                        <ul class="tasks">
                            <li>🎯 Reduced activity</li>
                            <li>📊 Expected yield: 20-30kg</li>
                            <li>✅ Equipment maintenance</li>
                            <li>✅ Monitor food stores</li>
                            <li>💰 Revenue: 16-24k KES</li>
                        </ul>
                    </div>
                </div>

                <div class="month-block may">
                    <h3>May 🌤️</h3>
                    <div class="month-content">
                        <p class="season-name">Dry Season - Minimal Yield</p>
                        <ul class="tasks">
                            <li>🎯 Low nectar flow</li>
                            <li>📊 Expected yield: 10-20kg</li>
                            <li>✅ Supplemental feeding</li>
                            <li>✅ Water management</li>
                            <li>💰 Revenue: 8-16k KES</li>
                        </ul>
                    </div>
                </div>

                <div class="month-block jun-aug">
                    <h3>Jun - Aug 🌧️</h3>
                    <div class="month-content">
                        <p class="season-name">Winter - Build Up Phase</p>
                        <ul class="tasks">
                            <li>🎯 Brood rearing period</li>
                            <li>📊 No honey harvest</li>
                            <li>✅ Prepare for spring</li>
                            <li>✅ Mite treatments</li>
                            <li>💰 Reinvestment needed</li>
                        </ul>
                    </div>
                </div>

                <div class="month-block sep-dec">
                    <h3>Sep - Dec 🍂</h3>
                    <div class="month-content">
                        <p class="season-name">Pre-Peak Buildup</p>
                        <ul class="tasks">
                            <li>🎯 Colony strength increase</li>
                            <li>📊 Light harvest: 20-40kg</li>
                            <li>✅ Monitor all parameters</li>
                            <li>✅ Prepare for January peak</li>
                            <li>💰 Revenue: 16-32k KES</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Yield Optimization Recommendations -->
        <div class="beeunity-card card-recommendations">
            <div class="card-header rec-header">
                <h2><?php _e('💡 AI Yield Optimization Recommendations', 'beeunity'); ?></h2>
                <span class="card-badge">Smart Insights</span>
            </div>
            <div id="yield-recommendations">
                <div class="recommendation-item high-priority">
                    <div class="rec-icon">⚡</div>
                    <div class="rec-content">
                        <h4>Analyze Your Hives</h4>
                        <p>Select a hive above and click "Analyze Yield" to receive personalized recommendations based on current conditions.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Calculator -->
        <div class="beeunity-card card-revenue">
            <div class="card-header revenue-header">
                <h2><?php _e('💰 Honey Revenue Calculator', 'beeunity'); ?></h2>
                <span class="card-badge">Financial Planning</span>
            </div>
            <div class="revenue-calculator">
                <div class="calculator-section">
                    <label><?php _e('Expected Annual Yield (kg):', 'beeunity'); ?></label>
                    <input type="number" id="yield-input" value="250" min="0" max="5000" step="10" class="calc-input">
                    <span class="calc-unit">kg</span>
                </div>
                <div class="calculator-section">
                    <label><?php _e('Market Price per kg:', 'beeunity'); ?></label>
                    <input type="number" id="price-input" value="800" min="0" max="5000" step="50" class="calc-input">
                    <span class="calc-unit">KES</span>
                </div>
                <div class="calculator-result">
                    <div class="result-item">
                        <span class="result-label"><?php _e('Total Revenue:', 'beeunity'); ?></span>
                        <span class="result-value" id="total-revenue">200,000 KES</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label"><?php _e('Value per Hive:', 'beeunity'); ?></span>
                        <span class="result-value" id="per-hive-revenue">22,222 KES</span>
                    </div>
                </div>
                <button id="export-report" class="btn-export">
                    <span>📊</span> <?php _e('Export Analysis Report', 'beeunity'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== YIELD OPTIMIZER STYLES ===== */
.beeunity-yield {
    background: #FAFBFC;
}

/* ===== HEADER STATS ===== */
.yield-stats-header {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: linear-gradient(135deg, #F0F9FF 0%, #F0FDF4 100%);
    border-radius: 12px;
    padding: 1.5rem;
    border: 2px solid #E0E7FF;
    display: flex;
    gap: 1.25rem;
    align-items: flex-start;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.stat-card.stat-annual {
    border-left: 4px solid #EF4444;
}

.stat-card.stat-projected {
    border-left: 4px solid #10B981;
}

.stat-card.stat-efficiency {
    border-left: 4px solid #3B82F6;
}

.stat-card.stat-revenue {
    border-left: 4px solid #F59E0B;
}

.stat-icon {
    font-size: 2.5rem;
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-label {
    margin: 0 0 0.25rem 0;
    color: #6B7280;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
}

.stat-value {
    margin: 0.5rem 0 0.25rem 0;
    color: #1F2937;
    font-size: 1.75rem;
    font-weight: 700;
}

.stat-unit {
    color: #9CA3AF;
    font-size: 0.8rem;
}

/* ===== HIVE ANALYSIS ===== */
.selector-section {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.premium-select {
    flex: 1;
    padding: 0.875rem 1.25rem;
    background: white;
    border: 2px solid #E5E7EB;
    border-radius: 8px;
    font-size: 1rem;
    color: #1F2937;
    cursor: pointer;
    transition: all 0.3s ease;
}

.premium-select:hover,
.premium-select:focus {
    border-color: #3B82F6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-load-premium {
    background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
    color: white;
    border: none;
    padding: 0.875rem 1.75rem;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    gap: 0.5rem;
    align-items: center;
    white-space: nowrap;
}

.btn-load-premium:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
}

.btn-icon {
    font-size: 1.25rem;
}

/* ===== FACTORS GRID ===== */
.factors-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.factor-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #E5E7EB;
    transition: all 0.3s ease;
}

.factor-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
}

.factor-header {
    padding: 1.25rem;
    background: linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%);
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #E5E7EB;
}

.factor-header h3 {
    margin: 0;
    font-size: 1rem;
    color: #1F2937;
}

.factor-icon {
    font-size: 1.5rem;
}

.factor-content {
    padding: 1.25rem;
}

.factor-description {
    margin-bottom: 1rem;
}

.factor-description p {
    margin: 0.5rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

.optimization-tips {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid #F3F4F6;
}

.optimization-tips h4 {
    margin: 0 0 0.75rem 0;
    color: #1F2937;
    font-size: 0.95rem;
}

.optimization-tips ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.optimization-tips li {
    padding: 0.4rem 0;
    color: #374151;
    font-size: 0.9rem;
    display: flex;
    gap: 0.5rem;
}

/* ===== YIELD CALENDAR ===== */
.yield-calendar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.25rem;
    margin-top: 1.5rem;
}

.month-block {
    background: white;
    border-radius: 10px;
    border: 2px solid #E5E7EB;
    overflow: hidden;
    transition: all 0.3s ease;
}

.month-block:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.month-block h3 {
    margin: 0;
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
    color: white;
    font-size: 1.1rem;
}

.month-block.jan h3 { background: linear-gradient(135deg, #FCD34D 0%, #F59E0B 100%); }
.month-block.feb h3 { background: linear-gradient(135deg, #FECACA 0%, #F87171 100%); }
.month-block.mar h3 { background: linear-gradient(135deg, #A78BFA 0%, #7C3AED 100%); }
.month-block.apr h3 { background: linear-gradient(135deg, #86EFAC 0%, #22C55E 100%); }
.month-block.may h3 { background: linear-gradient(135deg, #BFDBFE 0%, #3B82F6 100%); }
.month-block.jun-aug h3 { background: linear-gradient(135deg, #94E6FB 0%, #06B6D4 100%); }
.month-block.sep-dec h3 { background: linear-gradient(135deg, #FCA5A5 0%, #F97316 100%); }

.month-content {
    padding: 1.25rem;
}

.season-name {
    margin: 0 0 1rem 0;
    color: #9CA3AF;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
}

.tasks {
    list-style: none;
    padding: 0;
    margin: 0;
}

.tasks li {
    padding: 0.5rem 0;
    color: #374151;
    font-size: 0.9rem;
    border-bottom: 1px solid #F3F4F6;
}

.tasks li:last-child {
    border-bottom: none;
}

/* ===== RECOMMENDATIONS ===== */
.recommendation-item {
    background: #F0FDF4;
    border: 2px solid #86EFAC;
    border-left: 4px solid #22C55E;
    border-radius: 8px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    display: flex;
    gap: 1.25rem;
    align-items: flex-start;
}

.recommendation-item.high-priority {
    background: #FEF2F2;
    border-color: #FECACA;
    border-left-color: #EF4444;
}

.rec-icon {
    font-size: 1.75rem;
    flex-shrink: 0;
}

.rec-content {
    flex: 1;
}

.rec-content h4 {
    margin: 0 0 0.5rem 0;
    color: #1F2937;
    font-size: 1rem;
}

.rec-content p {
    margin: 0;
    color: #6B7280;
    font-size: 0.95rem;
}

/* ===== REVENUE CALCULATOR ===== */
.revenue-calculator {
    background: linear-gradient(135deg, #F0F9FF 0%, #F0FDF4 100%);
    border-radius: 10px;
    padding: 2rem;
    margin-top: 1.5rem;
}

.calculator-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.calculator-section label {
    flex: 0 0 200px;
    font-weight: 600;
    color: #1F2937;
}

.calc-input {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 2px solid #E5E7EB;
    border-radius: 6px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.calc-input:focus {
    outline: none;
    border-color: #3B82F6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.calc-unit {
    color: #6B7280;
    font-weight: 600;
    min-width: 60px;
}

.calculator-result {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    margin-top: 1.5rem;
    border: 2px solid #E5E7EB;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.result-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.result-label {
    color: #6B7280;
    font-size: 0.9rem;
    font-weight: 600;
}

.result-value {
    color: #1F2937;
    font-size: 1.5rem;
    font-weight: 700;
}

.btn-export {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
    border: none;
    padding: 0.875rem 1.5rem;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    gap: 0.5rem;
    align-items: center;
    justify-content: center;
    width: 100%;
    margin-top: 1rem;
}

.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);
}

.prediction-placeholder {
    text-align: center;
    padding: 2rem;
    background: #F9FAFB;
    border-radius: 8px;
}

.placeholder-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 1rem;
    opacity: 0.4;
}

.hive-analysis-detail {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    border: 1px solid #E5E7EB;
}

.analysis-metric {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #F3F4F6;
}

.analysis-metric:last-child {
    border-bottom: none;
}

.metric-name {
    color: #6B7280;
    font-weight: 600;
}

.metric-value {
    color: #1F2937;
    font-size: 1.1rem;
    font-weight: 700;
}

.metric-bar {
    width: 100px;
    height: 8px;
    background: #E5E7EB;
    border-radius: 10px;
    overflow: hidden;
    margin-left: 1rem;
}

.metric-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #10B981 0%, #3B82F6 100%);
    width: 0%;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🍯 Yield Optimizer initialized');
    
    const analyzeBtn = document.getElementById('analyze-yield-btn');
    const hiveSelector = document.getElementById('yield-hive-selector');
    const yieldInput = document.getElementById('yield-input');
    const priceInput = document.getElementById('price-input');
    
    if (!analyzeBtn || !hiveSelector) {
        console.error('❌ Required elements not found');
        return;
    }
    
    // Revenue calculator
    function updateRevenue() {
        const yield_kg = parseFloat(yieldInput.value) || 0;
        const price_kes = parseFloat(priceInput.value) || 800;
        const total = yield_kg * price_kes;
        const per_hive = total / 9; // 9 hives
        
        document.getElementById('total-revenue').textContent = 
            new Intl.NumberFormat('en-KE', { style: 'currency', currency: 'KES' }).format(total).replace('KES', '') + ' KES';
        document.getElementById('per-hive-revenue').textContent = 
            new Intl.NumberFormat('en-KE', { style: 'currency', currency: 'KES' }).format(per_hive).replace('KES', '') + ' KES';
    }
    
    yieldInput.addEventListener('change', updateRevenue);
    priceInput.addEventListener('change', updateRevenue);
    updateRevenue();
    
    // Analyze hive yield
    analyzeBtn.addEventListener('click', async function(e) {
        e.preventDefault();
        console.log('📊 Analyzing hive yield...');
        
        const selectedOption = hiveSelector.options[hiveSelector.selectedIndex];
        const hiveId = selectedOption.dataset.hiveId;
        const lat = selectedOption.dataset.lat;
        const lon = selectedOption.dataset.lon;
        
        analyzeBtn.disabled = true;
        analyzeBtn.textContent = '⏳ Analyzing...';
        
        try {
            const apiBase = '<?php echo rest_url('beeunity/v1'); ?>';
            
            // Fetch harvest timing and market data for yield analysis
            const [harvest, market] = await Promise.all([
                fetch(`${apiBase}/harvest-timing?lat=${lat}&lon=${lon}`).then(r => r.json()).catch(() => ({})),
                fetch(`${apiBase}/market?market=Nairobi`).then(r => r.json()).catch(() => ({}))
            ]);
            
            console.log('📊 Yield analysis complete');
            displayYieldAnalysis(harvest, market);
            displayRecommendations(harvest);
            
        } catch (error) {
            console.error('❌ Analysis error:', error);
        } finally {
            analyzeBtn.disabled = false;
            analyzeBtn.textContent = '📊 Analyze Yield';
        }
    });
    
    function displayYieldAnalysis(harvest, market) {
        const container = document.getElementById('hive-yield-analysis');
        
        const nectar_score = parseFloat(harvest?.nectar_flow_score || 0.65);
        const market_score = parseFloat(harvest?.market_score || 0.75);
        const base_yield = 250; // kg per year baseline
        
        const projected = Math.round(base_yield * nectar_score * market_score);
        const efficiency = Math.round((nectar_score + market_score) / 2 * 100);
        const revenue = projected * (parseFloat(market?.current_price) || 800);
        
        document.getElementById('projected-yield').textContent = projected + ' kg';
        document.getElementById('efficiency-score').textContent = efficiency + '%';
        document.getElementById('estimated-revenue').textContent = 
            (revenue / 1000).toFixed(0) + 'k KES';
        
        container.innerHTML = `
            <div class="hive-analysis-detail">
                <div class="analysis-metric">
                    <span class="metric-name">📈 Nectar Flow Score</span>
                    <span class="metric-value">${(nectar_score * 100).toFixed(0)}%</span>
                    <div class="metric-bar">
                        <div class="metric-bar-fill" style="width: ${nectar_score * 100}%"></div>
                    </div>
                </div>
                <div class="analysis-metric">
                    <span class="metric-name">💰 Market Score</span>
                    <span class="metric-value">${(market_score * 100).toFixed(0)}%</span>
                    <div class="metric-bar">
                        <div class="metric-bar-fill" style="width: ${market_score * 100}%"></div>
                    </div>
                </div>
                <div class="analysis-metric">
                    <span class="metric-name">🎯 Projected Yield (Annual)</span>
                    <span class="metric-value">${projected} kg</span>
                </div>
                <div class="analysis-metric">
                    <span class="metric-name">💰 Estimated Revenue</span>
                    <span class="metric-value">${(revenue / 1000).toFixed(1)}k KES</span>
                </div>
                <div class="analysis-metric">
                    <span class="metric-name">⚡ Efficiency Rating</span>
                    <span class="metric-value">${efficiency}%</span>
                    <div class="metric-bar">
                        <div class="metric-bar-fill" style="width: ${efficiency}%"></div>
                    </div>
                </div>
            </div>
        `;
    }
    
    function displayRecommendations(harvest) {
        const container = document.getElementById('yield-recommendations');
        const recommendations = [];
        
        if ((harvest?.nectar_flow_score || 0) < 0.6) {
            recommendations.push({
                priority: 'high',
                text: '🌼 Low nectar availability detected - consider planting more flowering crops nearby'
            });
        }
        
        if ((harvest?.market_score || 0) < 0.7) {
            recommendations.push({
                priority: 'high',
                text: '📊 Market conditions suboptimal - consider adjusting harvest timing'
            });
        }
        
        if ((harvest?.nectar_flow_score || 0) > 0.75 && (harvest?.market_score || 0) > 0.75) {
            recommendations.push({
                priority: 'medium',
                text: '⭐ Excellent conditions - maximize production by adding supers early'
            });
        }
        
        if (recommendations.length === 0) {
            recommendations.push({
                priority: 'medium',
                text: '✅ Current conditions are favorable - maintain regular monitoring'
            });
        }
        
        container.innerHTML = recommendations.map(rec => `
            <div class="recommendation-item ${rec.priority}-priority">
                <div class="rec-icon">${rec.priority === 'high' ? '⚠️' : '💡'}</div>
                <div class="rec-content">
                    <p>${rec.text}</p>
                </div>
            </div>
        `).join('');
    }
});
</script>

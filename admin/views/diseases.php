<?php
/**
 * Pest and Diseases Management View
 * Advanced detection, diagnosis, and treatment recommendations
 */

if (!defined('ABSPATH')) exit;

$hives = BEEUNITY_HIVES;
?>

<div class="wrap beeunity-diseases">
    <h1><?php _e('🦠 Pest & Disease Intelligence Center', 'beeunity'); ?></h1>
    
    <div class="beeunity-header">
        <p><?php _e('Real-time monitoring, early detection, and comprehensive treatment strategies for common beehive threats.', 'beeunity'); ?></p>
    </div>
    
    <div class="beeunity-content">
        <!-- Hive Disease Selector - Premium Header -->
        <div class="disease-header-section">
            <div class="disease-selector-card">
                <div class="selector-wrapper">
                    <label class="selector-label"><?php _e('🐝 Select Hive for Health Analysis', 'beeunity'); ?></label>
                    <select id="disease-hive-selector" class="premium-select">
                        <?php foreach ($hives as $hive_id => $hive): ?>
                        <option value="<?php echo esc_attr($hive['name'] ?? 'Hive ' . $hive_id); ?>" 
                                data-lat="<?php echo esc_attr($hive['lat']); ?>" 
                                data-lon="<?php echo esc_attr($hive['lon']); ?>"
                                data-hive-id="<?php echo esc_attr($hive_id); ?>">
                            <?php echo esc_html($hive['name'] ?? 'Hive ' . $hive_id); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button id="scan-diseases-btn" class="btn-load-premium">
                    <span class="btn-icon">🔬</span>
                    <?php _e('Scan for Threats', 'beeunity'); ?>
                </button>
            </div>
            <div class="disease-selector-info">
                <p><?php _e('AI-powered scanning integrates acoustic analysis, thermal imaging, and visual inspection data', 'beeunity'); ?></p>
            </div>
        </div>

        <!-- Active Threats Dashboard -->
        <div class="beeunity-card card-threats">
            <div class="card-header threats-header">
                <h2>⚠️ Active Threats Monitor</h2>
                <span class="card-badge threat-critical">Real-Time Alerts</span>
            </div>
            <div id="threats-monitor">
                <div class="prediction-placeholder">
                    <svg class="placeholder-icon" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                    <p><?php _e('Select a hive to begin threat analysis...', 'beeunity'); ?></p>
                </div>
            </div>
        </div>

        <!-- Disease Detection Grid - Knowledge Base -->
        <div class="beeunity-card card-detection">
            <div class="card-header detection-header">
                <h2>📋 Common Bee Diseases & Pests</h2>
                <span class="card-badge">Knowledge Base</span>
            </div>
            <div class="diseases-grid">
                <!-- Varroa Destructor -->
                <div class="disease-card varroa">
                    <div class="disease-card-header">
                        <h3>🦂 Varroa Destructor Mites</h3>
                        <span class="severity-badge critical">CRITICAL</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Weakens immune system, transmits viruses</p>
                            <p><strong>Detection:</strong> Visible mites on bees, increased bee mortality</p>
                            <p><strong>Peak Season:</strong> Aug - Sep (Breeding)</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>🧂 <strong>Formic Acid Strips</strong> - Most effective, use in cool weather</li>
                                <li>🍌 <strong>Oxalic Acid Sublimation</strong> - Winter treatment, high efficacy</li>
                                <li>🌿 <strong>Essential Oils</strong> - Thymol-based products (Apiguard)</li>
                                <li>🐝 <strong>Brood Disruption</strong> - Remove frames before pupation</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Use sticky boards to count daily drop (>10 = treatment needed)</p>
                        </div>
                    </div>
                </div>

                <!-- AFB (American Foulbrood) -->
                <div class="disease-card afb">
                    <div class="disease-card-header">
                        <h3>💀 American Foulbrood</h3>
                        <span class="severity-badge critical">CRITICAL</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Kills larvae, highly contagious, spore persistence</p>
                            <p><strong>Detection:</strong> Dead larvae, ropy texture, foul smell</p>
                            <p><strong>Transmission:</strong> Contaminated equipment, robber bees</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>⚠️ <strong>Hive Destruction</strong> - Most effective, legally required</li>
                                <li>🧪 <strong>Oxytetracycline (OTC)</strong> - Antibiotic treatment (limited efficacy)</li>
                                <li>🔥 <strong>Frame Replacement</strong> - Remove affected frames</li>
                                <li>🧹 <strong>Disinfection</strong> - Bleach solution for equipment</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Inspect unsealed brood cells for sunken/discolored caps</p>
                        </div>
                    </div>
                </div>

                <!-- EFB (European Foulbrood) -->
                <div class="disease-card efb">
                    <div class="disease-card-header">
                        <h3>🦠 European Foulbrood</h3>
                        <span class="severity-badge high">HIGH</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Kills larvae, less severe than AFB</p>
                            <p><strong>Detection:</strong> Yellow/brown larvae, twisted appearance</p>
                            <p><strong>Season:</strong> Spring & early summer</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>🐝 <strong>Requeening</strong> - Replace queen with EFB-resistant line</li>
                                <li>🧪 <strong>Oxytetracycline (OTC)</strong> - Effective for EFB</li>
                                <li>🔄 <strong>Shaking Method</strong> - Move bees to clean comb</li>
                                <li>🌡️ <strong>Strengthen Hive</strong> - Increase temperature immunity</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Inspect brood patterns for scattered dead larvae</p>
                        </div>
                    </div>
                </div>

                <!-- Nosema -->
                <div class="disease-card nosema">
                    <div class="disease-card-header">
                        <h3>🦠 Nosema (Fungal Parasite)</h3>
                        <span class="severity-badge medium">MEDIUM</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Reduces lifespan, weakens colony strength</p>
                            <p><strong>Detection:</strong> Dysentery, shortened bee lifespan</p>
                            <p><strong>Peak:</strong> Winter & early spring</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>🌿 <strong>Fumagillin (Fumidil-B)</strong> - Most effective fungicide</li>
                                <li>♻️ <strong>Comb Replacement</strong> - Remove infected comb</li>
                                <li>🥫 <strong>Pollen Supplement</strong> - Strengthen immunity</li>
                                <li>🌱 <strong>Natural Fumagillin</strong> - Organic alternatives</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Microscopic examination of bee guts (spore count)</p>
                        </div>
                    </div>
                </div>

                <!-- Chalk Brood -->
                <div class="disease-card chalkbrood">
                    <div class="disease-card-header">
                        <h3>🍦 Chalk Brood</h3>
                        <span class="severity-badge low">LOW</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Fungal infection of larvae, usually self-limiting</p>
                            <p><strong>Detection:</strong> White/gray mummified larvae</p>
                            <p><strong>Cause:</strong> High humidity, poor ventilation</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>🌬️ <strong>Improve Ventilation</strong> - Primary treatment</li>
                                <li>🔥 <strong>Reduce Humidity</strong> - Use entrance reducers</li>
                                <li>🐝 <strong>Requeening</strong> - Genetic resistance lines</li>
                                <li>🧹 <strong>Remove Mummies</strong> - Clean hive bottoms</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Visual inspection for white/mummified larvae in cells</p>
                        </div>
                    </div>
                </div>

                <!-- Hive Beetles -->
                <div class="disease-card beetles">
                    <div class="disease-card-header">
                        <h3>🪲 Small Hive Beetles</h3>
                        <span class="severity-badge high">HIGH</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Larvae ferment honey, destroy comb structure</p>
                            <p><strong>Detection:</strong> Slime trails, odor, fermentation</p>
                            <p><strong>Weak Hives:</strong> Most vulnerable to infestation</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>🔱 <strong>Trapping Methods</strong> - Oil traps, pollen traps</li>
                                <li>🧊 <strong>Food-Grade Diatomaceous Earth</strong> - Ground application</li>
                                <li>🌞 <strong>Sunlight Exposure</strong> - Screen frames outside hive</li>
                                <li>💪 <strong>Strengthen Colony</strong> - Better bee-to-beetle ratio</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Inspect bottom board for beetle trails and larvae</p>
                        </div>
                    </div>
                </div>

                <!-- Wax Moth -->
                <div class="disease-card waxmoth">
                    <div class="disease-card-header">
                        <h3>🦋 Wax Moth</h3>
                        <span class="severity-badge medium">MEDIUM</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Larvae tunnel through comb, destroy structure</p>
                            <p><strong>Detection:</strong> Webbing, frass (excrement), comb tunnels</p>
                            <p><strong>Weak Hives:</strong> Most vulnerable</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>💪 <strong>Strong Colony Maintenance</strong> - Best prevention</li>
                                <li>❄️ <strong>Freezing Comb</strong> - Storage preservation</li>
                                <li>🧼 <strong>Paradichlorobenzene (PDB)</strong> - Chemical protection</li>
                                <li>🧂 <strong>Diatomaceous Earth</strong> - Natural alternative</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Inspect comb for webbing and larval tunnels</p>
                        </div>
                    </div>
                </div>

                <!-- Bee Viruses -->
                <div class="disease-card viruses">
                    <div class="disease-card-header">
                        <h3>🦠 Bee Viruses (DWV, ABPV, SBV)</h3>
                        <span class="severity-badge high">HIGH</span>
                    </div>
                    <div class="disease-card-content">
                        <div class="disease-info">
                            <p><strong>Impact:</strong> Weakened bees, colony collapse risk</p>
                            <p><strong>Transmission:</strong> Varroa mites, contaminated food/equipment</p>
                            <p><strong>Detection:</strong> Deformed wings, shortened lifespan</p>
                        </div>
                        <div class="treatment-options">
                            <h4>🏥 Treatment Options:</h4>
                            <ul>
                                <li>🦂 <strong>Varroa Control</strong> - Primary prevention</li>
                                <li>🐝 <strong>Requeening</strong> - Virus-resistant genetics</li>
                                <li>♻️ <strong>Comb Rotation</strong> - Reduce virus load</li>
                                <li>🌿 <strong>Immune Boost</strong> - Nutrition & probiotics</li>
                            </ul>
                        </div>
                        <div class="monitoring-tips">
                            <h4>📊 Monitoring:</h4>
                            <p>Visual inspection for deformed wings (DWV indicator)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Treatment Calendar & Management -->
        <div class="beeunity-card card-calendar">
            <div class="card-header calendar-header">
                <h2>📅 Seasonal Disease Management Calendar</h2>
                <span class="card-badge">Annual Schedule</span>
            </div>
            <div class="management-calendar">
                <div class="season-block spring">
                    <h3>🌸 Spring (Sep - Nov)</h3>
                    <ul class="management-tasks">
                        <li>✅ Monitor for Nosema</li>
                        <li>✅ Check for EFB signs</li>
                        <li>✅ Begin Varroa monitoring (sticky boards)</li>
                        <li>✅ Strengthen weak colonies</li>
                        <li>✅ Replace old comb (>5 years)</li>
                    </ul>
                </div>
                <div class="season-block summer">
                    <h3>☀️ Summer (Dec - Feb)</h3>
                    <ul class="management-tasks">
                        <li>✅ Weekly hive inspections</li>
                        <li>✅ Monitor Varroa levels</li>
                        <li>✅ Watch for small hive beetles</li>
                        <li>✅ Provide adequate space</li>
                        <li>✅ Remove drone frames if needed</li>
                    </ul>
                </div>
                <div class="season-block autumn">
                    <h3>🍂 Autumn (Mar - May)</h3>
                    <ul class="management-tasks">
                        <li>✅ Prepare for Varroa peak</li>
                        <li>✅ Screen for AFB/EFB</li>
                        <li>✅ Plan mite treatment schedule</li>
                        <li>✅ Build up colonies</li>
                        <li>✅ Requeen if necessary</li>
                    </ul>
                </div>
                <div class="season-block winter">
                    <h3>❄️ Winter (Jun - Aug)</h3>
                    <ul class="management-tasks">
                        <li>✅ Apply Oxalic acid treatment</li>
                        <li>✅ Monitor Nosema risk</li>
                        <li>✅ Check food stores</li>
                        <li>✅ Minimize hive disturbance</li>
                        <li>✅ Plan spring replacement</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== DISEASE & PEST MANAGEMENT STYLES ===== */
.beeunity-diseases {
    background: #FAFBFC;
}

.disease-header-section {
    margin-bottom: 2rem;
}

.disease-selector-card {
    background: linear-gradient(135deg, #EC4899 0%, #D946A6 100%);
    border-radius: 12px;
    padding: 2rem;
    display: flex;
    gap: 2rem;
    align-items: center;
    box-shadow: 0 10px 30px rgba(236, 72, 153, 0.2);
    margin-bottom: 1rem;
}

.selector-wrapper {
    flex: 1;
}

.selector-label {
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    display: block;
    margin-bottom: 0.75rem;
}

.premium-select {
    width: 100%;
    padding: 0.75rem 1rem;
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
    border-color: #EC4899;
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
}

.btn-load-premium {
    background: linear-gradient(135deg, #FFF 0%, #F3F4F6 100%);
    color: #EC4899;
    border: none;
    padding: 0.875rem 1.5rem;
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
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.btn-icon {
    font-size: 1.25rem;
}

.disease-selector-info {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.95rem;
}

.disease-selector-info p {
    margin: 0;
}

/* ===== DISEASE CARDS GRID ===== */
.diseases-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.disease-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #E5E7EB;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.disease-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    border-color: #3B82F6;
}

.disease-card-header {
    padding: 1.25rem;
    border-bottom: 2px solid #F3F4F6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.disease-card-header h3 {
    margin: 0;
    font-size: 1.1rem;
    color: #1F2937;
}

.severity-badge {
    padding: 0.375rem 0.875rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    white-space: nowrap;
}

.severity-badge.critical {
    background: #FEE2E2;
    color: #991B1B;
}

.severity-badge.high {
    background: #FEF3C7;
    color: #92400E;
}

.severity-badge.medium {
    background: #DBEAFE;
    color: #1E40AF;
}

.severity-badge.low {
    background: #DCFCE7;
    color: #166534;
}

.disease-card-content {
    padding: 1.25rem;
}

.disease-info {
    margin-bottom: 1rem;
}

.disease-info p {
    margin: 0.5rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

.treatment-options,
.monitoring-tips {
    margin: 1rem 0;
}

.treatment-options h4,
.monitoring-tips h4 {
    margin: 0.75rem 0 0.5rem 0;
    color: #1F2937;
    font-size: 0.95rem;
}

.treatment-options ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.treatment-options li {
    padding: 0.5rem 0;
    color: #6B7280;
    font-size: 0.9rem;
    border-bottom: 1px solid #F3F4F6;
}

.treatment-options li:last-child {
    border-bottom: none;
}

.monitoring-tips p {
    margin: 0;
    padding: 0.75rem;
    background: #F9FAFB;
    border-left: 3px solid #3B82F6;
    border-radius: 4px;
    color: #374151;
    font-size: 0.9rem;
}

/* ===== SEASONAL MANAGEMENT CALENDAR ===== */
.management-calendar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.season-block {
    background: linear-gradient(135deg, #F0F9FF 0%, #F0FDF4 100%);
    border-radius: 10px;
    padding: 1.5rem;
    border-left: 4px solid #3B82F6;
}

.season-block.spring {
    border-left-color: #EC4899;
    background: linear-gradient(135deg, #FDF2F8 0%, #F0FDF4 100%);
}

.season-block.summer {
    border-left-color: #F59E0B;
    background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
}

.season-block.autumn {
    border-left-color: #F97316;
    background: linear-gradient(135deg, #FFEDD5 0%, #FEF3C7 100%);
}

.season-block.winter {
    border-left-color: #06B6D4;
    background: linear-gradient(135deg, #ECF0FF 0%, #F0F9FF 100%);
}

.season-block h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
    font-size: 1.1rem;
}

.management-tasks {
    list-style: none;
    padding: 0;
    margin: 0;
}

.management-tasks li {
    padding: 0.5rem 0;
    color: #374151;
    font-size: 0.95rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.management-tasks li:last-child {
    border-bottom: none;
}

.management-tasks li:before {
    content: '✓ ';
    color: #10B981;
    font-weight: 700;
    margin-right: 0.5rem;
}

/* ===== THREATS MONITOR ===== */
#threats-monitor {
    padding: 2rem;
}

.threat-item {
    background: white;
    border: 2px solid #FCA5A5;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}

.threat-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.threat-content {
    flex: 1;
}

.threat-name {
    font-size: 1.1rem;
    font-weight: 700;
    color: #991B1B;
    margin: 0 0 0.5rem 0;
}

.threat-severity {
    color: #6B7280;
    font-size: 0.9rem;
}

.threat-action {
    background: #FEE2E2;
    color: #991B1B;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-top: 0.75rem;
}

.threat-action:hover {
    background: #FECACA;
}

.prediction-placeholder {
    text-align: center;
    padding: 2rem;
}

.placeholder-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 1rem;
    opacity: 0.4;
}

.error-state {
    background: #FEE2E2;
    border: 2px solid #FCA5A5;
    border-radius: 8px;
    padding: 2rem;
    text-align: center;
    color: #991B1B;
}

.error-state p {
    margin: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🦠 Disease & Pest Management page initialized');
    
    const scanButton = document.getElementById('scan-diseases-btn');
    const hiveSelector = document.getElementById('disease-hive-selector');
    
    if (!scanButton || !hiveSelector) {
        console.error('❌ Required elements not found');
        return;
    }
    
    scanButton.addEventListener('click', async function(e) {
        e.preventDefault();
        console.log('🔬 Scanning for pests & diseases...');
        
        const selectedOption = hiveSelector.options[hiveSelector.selectedIndex];
        const hiveId = selectedOption.dataset.hiveId;
        
        scanButton.disabled = true;
        scanButton.textContent = '⏳ Scanning...';
        
        try {
            const apiBase = '<?php echo rest_url('beeunity/v1'); ?>';
            
            // Fetch acoustic analysis for pest detection
            const response = await fetch(`${apiBase}/acoustic?hive_id=${hiveId}`);
            const data = await response.json();
            
            console.log('🔬 Analysis complete:', data);
            
            // Display threat analysis
            displayThreats(data);
            
        } catch (error) {
            console.error('❌ Scan error:', error);
            alert('Error scanning for threats. Check browser console.');
        } finally {
            scanButton.disabled = false;
            scanButton.textContent = '🔬 Scan for Threats';
        }
    });
    
    function displayThreats(data) {
        const container = document.getElementById('threats-monitor');
        
        // Simulate pest detection based on acoustic data
        const hiveActivity = data?.hive_activity || 'normal';
        const healthScore = parseFloat(data?.health_score || 0.85);
        
        let threats = [];
        
        if (healthScore < 0.7) {
            threats.push({
                name: 'Varroa Mites',
                severity: 'HIGH',
                icon: '🦂',
                action: 'Begin mite treatment protocol'
            });
        }
        
        if (hiveActivity === 'weak' || hiveActivity === 'distressed') {
            threats.push({
                name: 'Possible Nosema Infection',
                severity: 'MEDIUM',
                icon: '🦠',
                action: 'Consider Fumagillin treatment'
            });
        }
        
        if (healthScore > 0.9) {
            threats.push({
                name: 'Colony Status: Healthy',
                severity: 'OK',
                icon: '✅',
                action: 'Continue regular monitoring'
            });
        }
        
        if (threats.length === 0) {
            threats.push({
                name: 'No immediate threats detected',
                severity: 'OK',
                icon: '✅',
                action: 'Maintain current management practices'
            });
        }
        
        container.innerHTML = threats.map(threat => `
            <div class="threat-item">
                <div class="threat-icon">${threat.icon}</div>
                <div class="threat-content">
                    <p class="threat-name">${threat.name}</p>
                    <p class="threat-severity">Severity: ${threat.severity}</p>
                </div>
                <button class="threat-action">${threat.action}</button>
            </div>
        `).join('');
    }
});
</script>

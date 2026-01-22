<?php
/**
 * BeeUnity Data Input Form Handler
 * Frontend form for data submission and management
 */

if (!defined('ABSPATH')) exit;

class BeeUnity_Data_Input_Form {

    public function __construct() {
        add_shortcode('beeunity_data_form', array($this, 'render_form'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }

    public function enqueue_styles() {
        wp_enqueue_style('beeunity-form', plugins_url('../admin/views/css/data-form.css', __FILE__));
    }

    public function render_form() {
        ob_start();
        ?>
        <div class="beeunity-data-form-wrapper">
            <div class="form-container">
                <div class="form-header">
                    <h1>📊 BeeUnity Data Entry System</h1>
                    <p>Submit and manage your apiary data with our intelligent form system</p>
                </div>

                <div class="form-tabs">
                    <button class="form-tab-btn active" data-tab="hive-health">🐝 Hive Health</button>
                    <button class="form-tab-btn" data-tab="harvest">🍯 Harvest Data</button>
                    <button class="form-tab-btn" data-tab="disease">🦠 Disease Reports</button>
                    <button class="form-tab-btn" data-tab="weather">☀️ Weather Observation</button>
                    <button class="form-tab-btn" data-tab="treatment">💊 Treatment Logs</button>
                    <button class="form-tab-btn" data-tab="inspection">🔍 Inspection Notes</button>
                </div>

                <!-- Hive Health Form -->
                <div class="form-content active" id="hive-health">
                    <form class="data-form" data-form-type="hive-health">
                        <div class="form-section">
                            <h2>🐝 Hive Health Assessment</h2>
                            <p>Record the current health status of your hive</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Select Hive *</label>
                                    <select name="hive_id" required>
                                        <option value="">Choose a hive...</option>
                                        <option value="hive-001">Hive 001 - North Field</option>
                                        <option value="hive-002">Hive 002 - West Ridge</option>
                                        <option value="hive-003">Hive 003 - South Grove</option>
                                        <option value="hive-004">Hive 004 - East Meadow</option>
                                        <option value="hive-005">Hive 005 - Center Plot</option>
                                        <option value="hive-006">Hive 006 - North Field</option>
                                        <option value="hive-007">Hive 007 - West Ridge</option>
                                        <option value="hive-008">Hive 008 - South Grove</option>
                                        <option value="hive-009">Hive 009 - East Meadow</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Assessment Date *</label>
                                    <input type="date" name="assessment_date" required>
                                </div>

                                <div class="form-group">
                                    <label>Health Status *</label>
                                    <select name="health_status" required>
                                        <option value="">Select status...</option>
                                        <option value="excellent">✅ Excellent</option>
                                        <option value="good">👍 Good</option>
                                        <option value="fair">⚠️ Fair</option>
                                        <option value="poor">❌ Poor</option>
                                        <option value="critical">🚨 Critical</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Queen Status *</label>
                                    <select name="queen_status" required>
                                        <option value="">Select status...</option>
                                        <option value="present-laying">🐝 Present & Laying</option>
                                        <option value="present-not-laying">🐝 Present, Not Laying</option>
                                        <option value="absent">❌ Absent</option>
                                        <option value="superseded">🔄 Superseded</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Brood Pattern *</label>
                                    <select name="brood_pattern" required>
                                        <option value="">Select pattern...</option>
                                        <option value="solid">🟩 Solid (Perfect)</option>
                                        <option value="good">👍 Good (Some gaps)</option>
                                        <option value="spotty">🔲 Spotty</option>
                                        <option value="minimal">➖ Minimal</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Frame Coverage (%) *</label>
                                    <input type="number" name="frame_coverage" min="0" max="100" required placeholder="Enter percentage">
                                </div>

                                <div class="form-group">
                                    <label>Food Reserves *</label>
                                    <select name="food_reserves" required>
                                        <option value="">Select level...</option>
                                        <option value="abundant">📦 Abundant</option>
                                        <option value="sufficient">✅ Sufficient</option>
                                        <option value="low">⚠️ Low</option>
                                        <option value="critical">🚨 Critical</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Bee Behavior *</label>
                                    <select name="bee_behavior" required>
                                        <option value="">Select behavior...</option>
                                        <option value="calm">😌 Calm</option>
                                        <option value="normal">👍 Normal</option>
                                        <option value="defensive">😤 Defensive</option>
                                        <option value="aggressive">😠 Aggressive</option>
                                    </select>
                                </div>

                                <div class="form-group full-width">
                                    <label>Observations</label>
                                    <textarea name="observations" placeholder="Add any additional observations..." rows="4"></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <span>💾</span> Submit Health Report
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Harvest Data Form -->
                <div class="form-content" id="harvest">
                    <form class="data-form" data-form-type="harvest">
                        <div class="form-section">
                            <h2>🍯 Honey Harvest Data</h2>
                            <p>Record harvest and production metrics</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Select Hive *</label>
                                    <select name="hive_id" required>
                                        <option value="">Choose a hive...</option>
                                        <option value="hive-001">Hive 001 - North Field</option>
                                        <option value="hive-002">Hive 002 - West Ridge</option>
                                        <option value="hive-003">Hive 003 - South Grove</option>
                                        <option value="hive-004">Hive 004 - East Meadow</option>
                                        <option value="hive-005">Hive 005 - Center Plot</option>
                                        <option value="hive-006">Hive 006 - North Field</option>
                                        <option value="hive-007">Hive 007 - West Ridge</option>
                                        <option value="hive-008">Hive 008 - South Grove</option>
                                        <option value="hive-009">Hive 009 - East Meadow</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Harvest Date *</label>
                                    <input type="date" name="harvest_date" required>
                                </div>

                                <div class="form-group">
                                    <label>Honey Weight (kg) *</label>
                                    <input type="number" name="honey_weight" min="0" step="0.1" required placeholder="Enter weight in kg">
                                </div>

                                <div class="form-group">
                                    <label>Pollen Weight (kg) *</label>
                                    <input type="number" name="pollen_weight" min="0" step="0.1" required placeholder="Enter weight in kg">
                                </div>

                                <div class="form-group">
                                    <label>Honey Quality *</label>
                                    <select name="honey_quality" required>
                                        <option value="">Select quality...</option>
                                        <option value="premium">⭐⭐⭐⭐⭐ Premium</option>
                                        <option value="excellent">⭐⭐⭐⭐ Excellent</option>
                                        <option value="good">⭐⭐⭐ Good</option>
                                        <option value="fair">⭐⭐ Fair</option>
                                        <option value="poor">⭐ Poor</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Moisture Content (%) *</label>
                                    <input type="number" name="moisture_content" min="0" max="100" step="0.1" required placeholder="Typical: 17-18%">
                                </div>

                                <div class="form-group">
                                    <label>Price per kg (KES) *</label>
                                    <input type="number" name="price_per_kg" min="0" step="10" required placeholder="Enter price">
                                </div>

                                <div class="form-group">
                                    <label>Frames Used *</label>
                                    <input type="number" name="frames_used" min="0" max="20" required placeholder="Number of frames">
                                </div>

                                <div class="form-group full-width">
                                    <label>Harvest Notes</label>
                                    <textarea name="harvest_notes" placeholder="Add harvest details, conditions, etc..." rows="4"></textarea>
                                </div>
                            </div>

                            <div class="calculation-box">
                                <h4>💰 Harvest Revenue Calculation</h4>
                                <p>Honey Revenue: <strong id="honey-revenue">KES 0</strong></p>
                                <p>Total Revenue: <strong id="total-revenue">KES 0</strong></p>
                            </div>

                            <button type="submit" class="btn-submit">
                                <span>💾</span> Submit Harvest Data
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Disease Report Form -->
                <div class="form-content" id="disease">
                    <form class="data-form" data-form-type="disease">
                        <div class="form-section">
                            <h2>🦠 Disease & Pest Report</h2>
                            <p>Report observed diseases or pest infestations</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Select Hive *</label>
                                    <select name="hive_id" required>
                                        <option value="">Choose a hive...</option>
                                        <option value="hive-001">Hive 001 - North Field</option>
                                        <option value="hive-002">Hive 002 - West Ridge</option>
                                        <option value="hive-003">Hive 003 - South Grove</option>
                                        <option value="hive-004">Hive 004 - East Meadow</option>
                                        <option value="hive-005">Hive 005 - Center Plot</option>
                                        <option value="hive-006">Hive 006 - North Field</option>
                                        <option value="hive-007">Hive 007 - West Ridge</option>
                                        <option value="hive-008">Hive 008 - South Grove</option>
                                        <option value="hive-009">Hive 009 - East Meadow</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Report Date *</label>
                                    <input type="date" name="report_date" required>
                                </div>

                                <div class="form-group">
                                    <label>Disease/Pest Detected *</label>
                                    <select name="disease_type" required onchange="updateTreatment()">
                                        <option value="">Select disease/pest...</option>
                                        <option value="varroa">🐛 Varroa Mites</option>
                                        <option value="afb">🔴 American Foulbrood (AFB)</option>
                                        <option value="efb">🟠 European Foulbrood (EFB)</option>
                                        <option value="nosema">🟡 Nosema</option>
                                        <option value="chalkbrood">🟤 Chalkbrood</option>
                                        <option value="beetles">🪲 Small Hive Beetles</option>
                                        <option value="wax-moth">🦋 Wax Moth</option>
                                        <option value="viruses">🦠 Viruses</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Severity Level *</label>
                                    <select name="severity" required>
                                        <option value="">Select severity...</option>
                                        <option value="low">🟢 Low</option>
                                        <option value="moderate">🟡 Moderate</option>
                                        <option value="high">🔴 High</option>
                                        <option value="severe">🔴 Severe/Critical</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Infestation Rate (%) *</label>
                                    <input type="number" name="infestation_rate" min="0" max="100" step="0.1" required placeholder="Percentage">
                                </div>

                                <div class="form-group">
                                    <label>Recommended Treatment</label>
                                    <input type="text" name="treatment_recommended" readonly placeholder="Will auto-populate" id="treatment-recommended">
                                </div>

                                <div class="form-group full-width">
                                    <label>Detailed Observations *</label>
                                    <textarea name="detailed_observations" placeholder="Describe symptoms, affected areas, etc..." rows="5" required></textarea>
                                </div>

                                <div class="form-group full-width">
                                    <label>Photos/Evidence</label>
                                    <input type="file" name="disease_photos" multiple accept="image/*">
                                    <p class="form-help">Upload photos of the disease/pest (optional)</p>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit danger">
                                <span>⚠️</span> Submit Disease Report
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Weather Observation Form -->
                <div class="form-content" id="weather">
                    <form class="data-form" data-form-type="weather">
                        <div class="form-section">
                            <h2>☀️ Weather & Environmental Conditions</h2>
                            <p>Record daily weather observations affecting your apiary</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Observation Date *</label>
                                    <input type="date" name="observation_date" required>
                                </div>

                                <div class="form-group">
                                    <label>Temperature (°C) *</label>
                                    <input type="number" name="temperature" step="0.1" required placeholder="Enter temperature">
                                </div>

                                <div class="form-group">
                                    <label>Humidity (%) *</label>
                                    <input type="number" name="humidity" min="0" max="100" step="0.1" required placeholder="Enter humidity">
                                </div>

                                <div class="form-group">
                                    <label>Wind Speed (km/h) *</label>
                                    <input type="number" name="wind_speed" min="0" step="0.1" required placeholder="Enter wind speed">
                                </div>

                                <div class="form-group">
                                    <label>Rainfall (mm) *</label>
                                    <input type="number" name="rainfall" min="0" step="0.1" required placeholder="Enter rainfall">
                                </div>

                                <div class="form-group">
                                    <label>Weather Condition *</label>
                                    <select name="weather_condition" required>
                                        <option value="">Select condition...</option>
                                        <option value="sunny">☀️ Sunny</option>
                                        <option value="cloudy">☁️ Cloudy</option>
                                        <option value="rainy">🌧️ Rainy</option>
                                        <option value="stormy">⛈️ Stormy</option>
                                        <option value="foggy">🌫️ Foggy</option>
                                        <option value="windy">💨 Windy</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Bee Foraging Activity *</label>
                                    <select name="foraging_activity" required>
                                        <option value="">Select activity...</option>
                                        <option value="excellent">⭐⭐⭐⭐⭐ Excellent</option>
                                        <option value="good">⭐⭐⭐⭐ Good</option>
                                        <option value="moderate">⭐⭐⭐ Moderate</option>
                                        <option value="poor">⭐⭐ Poor</option>
                                        <option value="none">⭐ None</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Nectar Flow Status *</label>
                                    <select name="nectar_flow" required>
                                        <option value="">Select status...</option>
                                        <option value="excellent">🌸 Excellent (Heavy)</option>
                                        <option value="good">🌸 Good</option>
                                        <option value="moderate">🌱 Moderate</option>
                                        <option value="light">🌿 Light</option>
                                        <option value="dearth">❌ Dearth</option>
                                    </select>
                                </div>

                                <div class="form-group full-width">
                                    <label>Environmental Notes</label>
                                    <textarea name="environmental_notes" placeholder="Add any relevant observations..." rows="4"></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <span>💾</span> Submit Weather Data
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Treatment Log Form -->
                <div class="form-content" id="treatment">
                    <form class="data-form" data-form-type="treatment">
                        <div class="form-section">
                            <h2>💊 Treatment & Medication Log</h2>
                            <p>Record all treatments applied to your hives</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Select Hive *</label>
                                    <select name="hive_id" required>
                                        <option value="">Choose a hive...</option>
                                        <option value="hive-001">Hive 001 - North Field</option>
                                        <option value="hive-002">Hive 002 - West Ridge</option>
                                        <option value="hive-003">Hive 003 - South Grove</option>
                                        <option value="hive-004">Hive 004 - East Meadow</option>
                                        <option value="hive-005">Hive 005 - Center Plot</option>
                                        <option value="hive-006">Hive 006 - North Field</option>
                                        <option value="hive-007">Hive 007 - West Ridge</option>
                                        <option value="hive-008">Hive 008 - South Grove</option>
                                        <option value="hive-009">Hive 009 - East Meadow</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Treatment Date *</label>
                                    <input type="date" name="treatment_date" required>
                                </div>

                                <div class="form-group">
                                    <label>Treatment Type *</label>
                                    <select name="treatment_type" required>
                                        <option value="">Select type...</option>
                                        <option value="chemical">🧪 Chemical</option>
                                        <option value="organic">🌿 Organic</option>
                                        <option value="mechanical">🔧 Mechanical</option>
                                        <option value="biological">🧬 Biological</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Medication Name *</label>
                                    <input type="text" name="medication_name" required placeholder="Enter medication name">
                                </div>

                                <div class="form-group">
                                    <label>Dosage *</label>
                                    <input type="text" name="dosage" required placeholder="Enter dosage (e.g., 2 strips, 100ml, etc)">
                                </div>

                                <div class="form-group">
                                    <label>Target Disease/Pest *</label>
                                    <select name="target_issue" required>
                                        <option value="">Select target...</option>
                                        <option value="varroa">🐛 Varroa Mites</option>
                                        <option value="afb">🔴 American Foulbrood</option>
                                        <option value="efb">🟠 European Foulbrood</option>
                                        <option value="nosema">🟡 Nosema</option>
                                        <option value="other">❓ Other</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Duration (Days) *</label>
                                    <input type="number" name="duration_days" min="1" required placeholder="How many days">
                                </div>

                                <div class="form-group">
                                    <label>Cost (KES) *</label>
                                    <input type="number" name="treatment_cost" min="0" step="10" required placeholder="Enter cost">
                                </div>

                                <div class="form-group">
                                    <label>Withdrawal Period (Days)</label>
                                    <input type="number" name="withdrawal_period" min="0" placeholder="Days before harvest">
                                    <p class="form-help">Minimum days to wait before harvesting honey</p>
                                </div>

                                <div class="form-group full-width">
                                    <label>Treatment Notes</label>
                                    <textarea name="treatment_notes" placeholder="Add any observations about treatment effectiveness..." rows="4"></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <span>💾</span> Log Treatment
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Inspection Notes Form -->
                <div class="form-content" id="inspection">
                    <form class="data-form" data-form-type="inspection">
                        <div class="form-section">
                            <h2>🔍 Detailed Inspection Notes</h2>
                            <p>Record comprehensive hive inspection findings</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Select Hive *</label>
                                    <select name="hive_id" required>
                                        <option value="">Choose a hive...</option>
                                        <option value="hive-001">Hive 001 - North Field</option>
                                        <option value="hive-002">Hive 002 - West Ridge</option>
                                        <option value="hive-003">Hive 003 - South Grove</option>
                                        <option value="hive-004">Hive 004 - East Meadow</option>
                                        <option value="hive-005">Hive 005 - Center Plot</option>
                                        <option value="hive-006">Hive 006 - North Field</option>
                                        <option value="hive-007">Hive 007 - West Ridge</option>
                                        <option value="hive-008">Hive 008 - South Grove</option>
                                        <option value="hive-009">Hive 009 - East Meadow</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Inspection Date *</label>
                                    <input type="date" name="inspection_date" required>
                                </div>

                                <div class="form-group">
                                    <label>Duration (Minutes) *</label>
                                    <input type="number" name="inspection_duration" min="5" required placeholder="How long did inspection take">
                                </div>

                                <div class="form-group">
                                    <label>Total Frames Inspected *</label>
                                    <input type="number" name="frames_inspected" min="0" max="20" required placeholder="Number of frames">
                                </div>

                                <div class="form-group">
                                    <label>Overall Assessment *</label>
                                    <select name="overall_assessment" required>
                                        <option value="">Select assessment...</option>
                                        <option value="excellent">✅ Excellent</option>
                                        <option value="good">👍 Good</option>
                                        <option value="fair">⚠️ Fair</option>
                                        <option value="poor">❌ Poor</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Inspector Name *</label>
                                    <input type="text" name="inspector_name" required placeholder="Your name">
                                </div>

                                <div class="form-group full-width">
                                    <label>Detailed Findings *</label>
                                    <textarea name="detailed_findings" placeholder="Describe all observations during inspection..." rows="6" required></textarea>
                                </div>

                                <div class="form-group full-width">
                                    <label>Recommended Actions</label>
                                    <textarea name="recommended_actions" placeholder="Any actions needed..." rows="4"></textarea>
                                </div>

                                <div class="form-group full-width">
                                    <label>Inspection Photos</label>
                                    <input type="file" name="inspection_photos" multiple accept="image/*">
                                    <p class="form-help">Upload inspection photos (optional)</p>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <span>💾</span> Save Inspection Report
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Success Message -->
                <div class="success-message" id="success-message" style="display: none;">
                    <div class="success-content">
                        <div class="success-icon">✅</div>
                        <h3>Data Submitted Successfully!</h3>
                        <p id="success-text"></p>
                        <button class="btn-close" onclick="document.getElementById('success-message').style.display='none'">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}

new BeeUnity_Data_Input_Form();
?>

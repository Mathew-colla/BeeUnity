/**
 * BeeUnity Data Input Form - JavaScript
 * Handles form submission, validation, and API integration
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('📋 BeeUnity Data Input Form initialized');

    // ===== TAB NAVIGATION =====
    const tabButtons = document.querySelectorAll('.form-tab-btn');
    const formContents = document.querySelectorAll('.form-content');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabName = this.dataset.tab;

            // Remove active class from all
            tabButtons.forEach(b => b.classList.remove('active'));
            formContents.forEach(fc => fc.classList.remove('active'));

            // Add active class to current
            this.classList.add('active');
            document.getElementById(tabName).classList.add('active');

            console.log(`📋 Switched to ${tabName} form`);
        });
    });

    // ===== FORM SUBMISSION =====
    const forms = document.querySelectorAll('.data-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmit(this);
        });
    });

    // ===== HARVEST CALCULATION =====
    const harvestForm = document.querySelector('form[data-form-type="harvest"]');
    if (harvestForm) {
        const honeyWeight = harvestForm.querySelector('input[name="honey_weight"]');
        const pricePerKg = harvestForm.querySelector('input[name="price_per_kg"]');
        
        if (honeyWeight && pricePerKg) {
            [honeyWeight, pricePerKg].forEach(input => {
                input.addEventListener('change', calculateHarvestRevenue);
                input.addEventListener('keyup', calculateHarvestRevenue);
            });
        }
    }

    // ===== DISEASE TREATMENT AUTO-POPULATION =====
    const diseaseForm = document.querySelector('form[data-form-type="disease"]');
    if (diseaseForm) {
        const diseaseType = diseaseForm.querySelector('select[name="disease_type"]');
        if (diseaseType) {
            diseaseType.addEventListener('change', updateTreatmentRecommendation);
        }
    }

    console.log('✅ Form event listeners attached');
});

/**
 * Handle form submission
 */
function handleFormSubmit(form) {
    console.log('📝 Submitting form:', form.dataset.formType);

    // Validate form
    if (!form.checkValidity()) {
        console.warn('⚠️ Form validation failed');
        form.reportValidity();
        return;
    }

    // Collect form data
    const formData = new FormData(form);
    const formType = form.dataset.formType;
    
    // Convert to object
    const data = {
        form_type: formType,
        timestamp: new Date().toISOString(),
        data: Object.fromEntries(formData)
    };

    console.log('📤 Form data:', data);

    // Show loading state
    const submitBtn = form.querySelector('.btn-submit');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.classList.add('loading');

    // Submit to API
    submitFormData(data)
        .then(response => {
            console.log('✅ Form submitted successfully:', response);
            showSuccessMessage(formType);
            form.reset();
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
            submitBtn.innerHTML = originalText;
        })
        .catch(error => {
            console.error('❌ Form submission error:', error);
            showErrorMessage('Failed to submit form. Please try again.');
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
            submitBtn.innerHTML = originalText;
        });
}

/**
 * Submit form data to API
 */
async function submitFormData(data) {
    const response = await fetch('/wp-json/beeunity/v1/data-input', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': getBeeUnityNonce()
        },
        body: JSON.stringify(data)
    });

    if (!response.ok) {
        throw new Error(`API Error: ${response.statusText}`);
    }

    return response.json();
}

/**
 * Get BeeUnity nonce for API requests
 */
function getBeeUnityNonce() {
    // Check if nonce is globally available
    if (typeof beeunityNonce !== 'undefined') {
        return beeunityNonce;
    }
    
    // Fallback: get from meta tag
    const nonceTag = document.querySelector('meta[name="beeunity-nonce"]');
    if (nonceTag) {
        return nonceTag.getAttribute('content');
    }

    console.warn('⚠️ BeeUnity nonce not found');
    return '';
}

/**
 * Calculate harvest revenue
 */
function calculateHarvestRevenue() {
    const harvestForm = document.querySelector('form[data-form-type="harvest"]');
    if (!harvestForm) return;

    const honeyWeight = parseFloat(harvestForm.querySelector('input[name="honey_weight"]').value) || 0;
    const pricePerKg = parseFloat(harvestForm.querySelector('input[name="price_per_kg"]').value) || 0;

    const honeyRevenue = honeyWeight * pricePerKg;
    const totalRevenue = honeyRevenue; // Can add pollen revenue later

    // Update display
    const honeyRevenueEl = document.getElementById('honey-revenue');
    const totalRevenueEl = document.getElementById('total-revenue');

    if (honeyRevenueEl) {
        honeyRevenueEl.textContent = `KES ${honeyRevenue.toLocaleString('en-KE', {maximumFractionDigits: 2})}`;
    }
    if (totalRevenueEl) {
        totalRevenueEl.textContent = `KES ${totalRevenue.toLocaleString('en-KE', {maximumFractionDigits: 2})}`;
    }

    console.log(`💰 Calculated revenue: KES ${totalRevenue}`);
}

/**
 * Update treatment recommendation based on disease type
 */
function updateTreatmentRecommendation() {
    const diseaseForm = document.querySelector('form[data-form-type="disease"]');
    if (!diseaseForm) return;

    const diseaseType = diseaseForm.querySelector('select[name="disease_type"]').value;
    const treatmentInput = diseaseForm.querySelector('input[name="treatment_recommended"]');

    const treatments = {
        'varroa': '🐛 Varroa: Amitraz strips, Formic acid, or Oxalic acid drip',
        'afb': '🔴 AFB: Destruction of affected combs, Antibiotic therapy (Terramycin)',
        'efb': '🟠 EFB: OxyB compound, Tylosin, or hive requeening',
        'nosema': '🟡 Nosema: Fumagillin in sugar syrup (OptaFum)',
        'chalkbrood': '🟤 Chalkbrood: Remove affected brood, improve ventilation',
        'beetles': '🪲 Beetles: Diatomaceous earth, Beetle traps, IPM strategies',
        'wax-moth': '🦋 Wax Moth: Remove cocoons, paradichlorobenzene (PDB)',
        'viruses': '🦠 Viruses: Varroa control, requeening, colony management'
    };

    if (treatmentInput && treatments[diseaseType]) {
        treatmentInput.value = treatments[diseaseType];
        console.log(`💊 Treatment recommendation updated: ${diseaseType}`);
    }
}

/**
 * Show success message
 */
function showSuccessMessage(formType) {
    const successMessage = document.getElementById('success-message');
    const successText = document.getElementById('success-text');

    const messages = {
        'hive-health': '🐝 Health report submitted successfully!',
        'harvest': '🍯 Harvest data recorded successfully!',
        'disease': '🦠 Disease report submitted. Our AI will analyze it.',
        'weather': '☀️ Weather observation saved!',
        'treatment': '💊 Treatment log recorded!',
        'inspection': '🔍 Inspection report saved successfully!'
    };

    if (successText) {
        successText.textContent = messages[formType] || 'Data submitted successfully!';
    }

    if (successMessage) {
        successMessage.style.display = 'flex';
        console.log(`✅ Success message shown for ${formType}`);
    }
}

/**
 * Show error message
 */
function showErrorMessage(message) {
    alert(`❌ Error: ${message}`);
    console.error(`❌ ${message}`);
}

/**
 * Form validation helper
 */
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        const group = field.closest('.form-group');
        if (!field.value.trim()) {
            group.classList.add('error');
            isValid = false;
        } else {
            group.classList.remove('error');
        }
    });

    return isValid;
}

/**
 * Format currency
 */
function formatCurrency(value) {
    return new Intl.NumberFormat('en-KE', {
        style: 'currency',
        currency: 'KES',
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    }).format(value);
}

/**
 * Format date for API
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toISOString().split('T')[0];
}

console.log('✅ BeeUnity Data Input Form ready');

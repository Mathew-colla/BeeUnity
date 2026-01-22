<?php
/**
 * BeeUnity Shortcodes Handler
 * Registers and manages all BeeUnity shortcodes
 */

if (!defined('ABSPATH')) exit;

class BeeUnity_Shortcodes {

    public function __construct() {
        // Register shortcodes
        add_shortcode('beeunity_data_form', array($this, 'render_data_form'));
        add_shortcode('beeunity_dashboard', array($this, 'render_dashboard'));
        
        // Enqueue scripts and styles
        add_action('wp_footer', array($this, 'enqueue_frontend_assets'));
    }

    /**
     * Render data input form
     */
    public function render_data_form($atts) {
        ob_start();
        include_once dirname(__FILE__) . '/class-data-input-form.php';
        return ob_get_clean();
    }

    /**
     * Render dashboard
     */
    public function render_dashboard($atts) {
        ob_start();
        ?>
        <div class="beeunity-dashboard-shortcode">
            <p>📊 BeeUnity Dashboard Loading...</p>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_script('beeunity-form-handler', plugins_url('js/data-form.js', __FILE__), array(), '1.0', true);
        wp_enqueue_style('beeunity-form-styles', plugins_url('../admin/views/css/data-form.css', __FILE__), array(), '1.0');

        // Localize script with nonce
        wp_localize_script('beeunity-form-handler', 'beeunityNonce', array(
            'nonce' => wp_create_nonce('beeunity_nonce')
        ));
    }
}

// Initialize
new BeeUnity_Shortcodes();
?>

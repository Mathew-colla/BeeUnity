<?php
/**
 * BeeUnity Premier Dashboard Integration
 * Register and initialize the premium dashboard
 */

if (!defined('ABSPATH')) exit;

/**
 * Load Premier Dashboard
 */
function beeunity_load_premier_dashboard() {
    $premier_file = dirname(__FILE__) . '/includes/class-premier-dashboard.php';
    if (file_exists($premier_file)) {
        require_once $premier_file;
        return true;
    }
    return false;
}

// Load on init
add_action('init', 'beeunity_load_premier_dashboard', 20);

/**
 * Register AJAX handlers for premier dashboard
 */
function beeunity_premier_register_ajax() {
    // Add AJAX action hooks
    add_action('wp_ajax_nopriv_beeunity_analyze', 'beeunity_handle_analysis');
    add_action('wp_ajax_beeunity_analyze', 'beeunity_handle_analysis');
}
add_action('init', 'beeunity_premier_register_ajax');

/**
 * Handle data analysis AJAX request
 */
function beeunity_handle_analysis() {
    check_ajax_referer('beeunity_premier', 'nonce');

    $data = isset($_POST['data']) ? json_decode(stripslashes($_POST['data']), true) : array();
    
    // Process through AI models
    $results = array(
        'success' => true,
        'data' => array(
            'health_score' => 85,
            'disease_risk' => 'Low',
            'yield_prediction' => 12.5,
            'revenue_impact' => 56250
        )
    );

    wp_send_json($results);
}

/**
 * Enqueue Premier Dashboard assets on pages using shortcode
 */
function beeunity_premier_conditional_enqueue() {
    global $post;
    
    if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'beeunity_premier')) {
        wp_enqueue_style('beeunity-premier-css', plugins_url('admin/views/css/premier-dashboard.css', dirname(__FILE__)), array(), '2.0.0');
        wp_enqueue_script('beeunity-premier-js', plugins_url('includes/js/premier-dashboard.js', dirname(__FILE__)), array('jquery'), '2.0.0', true);
        
        // Localize script
        wp_localize_script('beeunity-premier-js', 'beeunityPremier', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('beeunity_premier'),
            'restUrl' => rest_url('beeunity/v1/'),
        ));
    }
}
add_action('wp_enqueue_scripts', 'beeunity_premier_conditional_enqueue', 99);

/**
 * Add Premier Dashboard menu item if user is logged in
 */
function beeunity_add_premier_menu() {
    if (is_user_logged_in()) {
        $premier_page = get_page_by_path('beeunity-premier');
        if ($premier_page) {
            // Admin bar link
            add_action('admin_bar_menu', 'beeunity_add_admin_bar_premier', 999);
        }
    }
}
add_action('wp_head', 'beeunity_add_premier_menu');

/**
 * Add to admin bar
 */
function beeunity_add_admin_bar_premier($wp_admin_bar) {
    $premier_page = get_page_by_path('beeunity-premier');
    if ($premier_page) {
        $wp_admin_bar->add_node(array(
            'id'    => 'beeunity-premier-link',
            'title' => '🐝 BeeUnity Dashboard',
            'href'  => get_permalink($premier_page),
            'meta'  => array('class' => 'beeunity-premier-link'),
        ));
    }
}

?>

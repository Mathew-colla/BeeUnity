<?php
/**
 * Admin Interface Handler
 */

class BeeUnity_Admin {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }
    
    /**
     * Add admin menu pages
     */
    public function add_admin_menu() {
        // Main menu
        add_menu_page(
            __('BeeUnity', 'beeunity'),
            __('BeeUnity', 'beeunity'),
            'manage_options',
            'beeunity',
            [$this, 'dashboard_page'],
            'dashicons-location',
            30
        );
        
        // Dashboard
        add_submenu_page(
            'beeunity',
            __('Dashboard', 'beeunity'),
            __('Dashboard', 'beeunity'),
            'manage_options',
            'beeunity',
            [$this, 'dashboard_page']
        );
        
        // Hive Management
        add_submenu_page(
            'beeunity',
            __('Hives', 'beeunity'),
            __('Hives', 'beeunity'),
            'manage_options',
            'beeunity-hives',
            [$this, 'hives_page']
        );
        
        // Predictions
        add_submenu_page(
            'beeunity',
            __('Predictions', 'beeunity'),
            __('Predictions', 'beeunity'),
            'manage_options',
            'beeunity-predictions',
            [$this, 'predictions_page']
        );
        
        // Disease Detection
        add_submenu_page(
            'beeunity',
            __('Disease & Pest Detection', 'beeunity'),
            __('Disease & Pests', 'beeunity'),
            'manage_options',
            'beeunity-diseases',
            [$this, 'diseases_page']
        );
        
        // Yield Optimization
        add_submenu_page(
            'beeunity',
            __('Yield Optimization', 'beeunity'),
            __('Yield Optimizer', 'beeunity'),
            'manage_options',
            'beeunity-yield',
            [$this, 'yield_page']
        );
        
        // Marketplace
        add_submenu_page(
            'beeunity',
            __('Marketplace', 'beeunity'),
            __('Marketplace', 'beeunity'),
            'edit_posts',
            'beeunity-marketplace',
            [$this, 'marketplace_page']
        );
        
        // Data Management
        add_submenu_page(
            'beeunity',
            __('Data Management', 'beeunity'),
            __('Data', 'beeunity'),
            'manage_options',
            'beeunity-data',
            [$this, 'data_page']
        );
        
        // Settings
        add_submenu_page(
            'beeunity',
            __('Settings', 'beeunity'),
            __('Settings', 'beeunity'),
            'manage_options',
            'beeunity-settings',
            [$this, 'settings_page']
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('beeunity_settings', 'beeunity_language');
        register_setting('beeunity_settings', 'beeunity_data_sync_enabled');
        register_setting('beeunity_settings', 'beeunity_notifications_enabled');
    }
    
    /**
     * Dashboard page
     */
    public function dashboard_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/dashboard.php';
    }
    
    /**
     * Hives page
     */
    public function hives_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/hives.php';
    }
    
    /**
     * Predictions page
     */
    public function predictions_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/predictions.php';
    }
    
    /**
     * Diseases page
     */
    public function diseases_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/diseases.php';
    }
    
    /**
     * Yield page
     */
    public function yield_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/yield.php';
    }
    
    /**
     * Marketplace page
     */
    public function marketplace_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/marketplace.php';
    }
    
    /**
     * Data management page
     */
    public function data_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/data.php';
    }
    
    /**
     * Settings page
     */
    public function settings_page() {
        require_once BEEUNITY_PLUGIN_DIR . 'admin/views/settings.php';
    }
}

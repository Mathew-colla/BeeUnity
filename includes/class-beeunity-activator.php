<?php
/**
 * Plugin Activation Handler
 */

class BeeUnity_Activator {
    
    /**
     * Activate the plugin
     */
    public static function activate() {
        // Create database tables
        self::create_tables();
        
        // Set default options
        self::set_default_options();
        
        // Schedule cron jobs
        self::schedule_cron_jobs();
        
        // Create upload directories
        self::create_directories();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Create database tables
     */
    private static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        // Weather data table
        $table_name = $wpdb->prefix . 'beeunity_weather_data';
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            hive_id int(11) NOT NULL,
            date_recorded date NOT NULL,
            temperature_max float,
            temperature_min float,
            temperature_avg float,
            precipitation float,
            humidity float,
            wind_speed float,
            solar_radiation float,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY hive_date (hive_id, date_recorded)
        ) $charset_collate;";
        dbDelta($sql);
        
        // NDVI data table
        $table_name = $wpdb->prefix . 'beeunity_ndvi_data';
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            hive_id int(11) NOT NULL,
            date_recorded date NOT NULL,
            ndvi_value float,
            evi_value float,
            flowering_index float,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY hive_date (hive_id, date_recorded)
        ) $charset_collate;";
        dbDelta($sql);
        
        // Hive observations table
        $table_name = $wpdb->prefix . 'beeunity_hive_observations';
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            hive_id int(11) NOT NULL,
            observation_date datetime NOT NULL,
            colonization_status varchar(50),
            bee_population int(11),
            honey_yield float,
            disease_detected tinyint(1) DEFAULT 0,
            disease_type varchar(100),
            pest_detected tinyint(1) DEFAULT 0,
            pest_type varchar(100),
            notes text,
            image_url varchar(255),
            audio_url varchar(255),
            user_id bigint(20),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY hive_date (hive_id, observation_date)
        ) $charset_collate;";
        dbDelta($sql);
        
        // Predictions table
        $table_name = $wpdb->prefix . 'beeunity_predictions';
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            hive_id int(11) NOT NULL,
            prediction_date date NOT NULL,
            prediction_type varchar(50) NOT NULL,
            prediction_value float,
            confidence_score float,
            model_version varchar(20),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY hive_type_date (hive_id, prediction_type, prediction_date)
        ) $charset_collate;";
        dbDelta($sql);
        
        // Marketplace listings table
        $table_name = $wpdb->prefix . 'beeunity_marketplace';
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            farmer_id bigint(20) NOT NULL,
            product_type varchar(50) NOT NULL,
            quantity float NOT NULL,
            unit varchar(20),
            price_per_unit decimal(10,2),
            total_price decimal(10,2),
            description text,
            status varchar(20) DEFAULT 'available',
            hive_id int(11),
            harvest_date date,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY farmer_status (farmer_id, status)
        ) $charset_collate;";
        dbDelta($sql);
        
        // Training data table
        $table_name = $wpdb->prefix . 'beeunity_training_data';
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            hive_id int(11) NOT NULL,
            features text NOT NULL,
            labels text NOT NULL,
            data_type varchar(50) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY hive_type (hive_id, data_type)
        ) $charset_collate;";
        dbDelta($sql);
    }
    
    /**
     * Set default options
     */
    private static function set_default_options() {
        add_option('beeunity_version', BEEUNITY_VERSION);
        add_option('beeunity_data_sync_enabled', 1);
        add_option('beeunity_ml_models_trained', 0);
        add_option('beeunity_language', 'en');
        add_option('beeunity_notifications_enabled', 1);
    }
    
    /**
     * Schedule cron jobs
     */
    private static function schedule_cron_jobs() {
        if (!wp_next_scheduled('beeunity_daily_data_sync')) {
            wp_schedule_event(time(), 'daily', 'beeunity_daily_data_sync');
        }
    }
    
    /**
     * Create necessary directories
     */
    private static function create_directories() {
        $upload_dir = wp_upload_dir();
        $beeunity_dir = $upload_dir['basedir'] . '/beeunity';
        
        $directories = [
            $beeunity_dir,
            $beeunity_dir . '/models',
            $beeunity_dir . '/images',
            $beeunity_dir . '/audio',
            $beeunity_dir . '/data',
            $beeunity_dir . '/exports',
        ];
        
        foreach ($directories as $dir) {
            if (!file_exists($dir)) {
                wp_mkdir_p($dir);
            }
        }
    }
}

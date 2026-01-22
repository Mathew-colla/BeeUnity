<?php
/**
 * Public-facing functionality
 */

class BeeUnity_Public {

    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_shortcode('beeunity_hive_status', [$this, 'hive_status_shortcode']);
        add_shortcode('beeunity_predictions', [$this, 'predictions_shortcode']);
        add_shortcode('beeunity_weather', [$this, 'weather_shortcode']);
    }
    /**
     * Hive status shortcode
     */
    public function hive_status_shortcode($atts) {
        $atts = shortcode_atts([
            'hive_id' => 1,
        ], $atts);
        
        $hive_id = intval($atts['hive_id']);
        $hive_info = BEEUNITY_HIVES[$hive_id] ?? null;
        
        if (!$hive_info) {
            return '<p>' . __('Invalid hive ID', 'beeunity') . '</p>';
        }
        
        ob_start();
        ?>
        <div class="beeunity-hive-status">
            <h3><?php echo esc_html($hive_info['name']); ?></h3>
            <div class="hive-location">
                <p><strong><?php _e('Location:', 'beeunity'); ?></strong> 
                <?php echo esc_html($hive_info['lat'] . ', ' . $hive_info['lon']); ?></p>
            </div>
            <div id="hive-status-<?php echo $hive_id; ?>">
                <p><?php _e('Loading status...', 'beeunity'); ?></p>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Predictions shortcode
     */
    public function predictions_shortcode($atts) {
        $atts = shortcode_atts([
            'hive_id' => 1,
            'type' => 'colonization',
        ], $atts);
        
        ob_start();
        ?>
        <div class="beeunity-predictions">
            <h3><?php _e('Predictions', 'beeunity'); ?></h3>
            <div id="predictions-chart-<?php echo $atts['hive_id']; ?>">
                <canvas id="predictions-canvas"></canvas>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Weather shortcode
     */
    public function weather_shortcode($atts) {
        $atts = shortcode_atts([
            'location' => 'Makueni',
        ], $atts);
        
        ob_start();
        ?>
        <div class="beeunity-weather">
            <h3><?php _e('Weather Information', 'beeunity'); ?></h3>
            <div id="weather-info">
                <p><?php _e('Loading weather...', 'beeunity'); ?></p>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}

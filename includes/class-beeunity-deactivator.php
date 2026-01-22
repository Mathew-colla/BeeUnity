<?php
/**
 * Plugin Deactivation Handler
 */

class BeeUnity_Deactivator {
    
    /**
     * Deactivate the plugin
     */
    public static function deactivate() {
        // Unschedule cron jobs
        self::unschedule_cron_jobs();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Unschedule cron jobs
     */
    private static function unschedule_cron_jobs() {
        $timestamp = wp_next_scheduled('beeunity_daily_data_sync');
        if ($timestamp) {
            wp_unschedule_event($timestamp, 'beeunity_daily_data_sync');
        }
    }
}

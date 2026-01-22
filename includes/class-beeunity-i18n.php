<?php
/**
 * Internationalization Handler
 */

class BeeUnity_i18n {
    
    /**
     * Load plugin text domain
     */
    public static function load_plugin_textdomain() {
        load_plugin_textdomain(
            'beeunity',
            false,
            dirname(BEEUNITY_PLUGIN_BASENAME) . '/languages/'
        );
    }
    
    /**
     * Get available languages
     */
    public static function get_available_languages() {
        return [
            'en_US' => 'English',
            'sw_KE' => 'Kiswahili',
            'kam_KE' => 'Kamba',
        ];
    }
    
    /**
     * Get current language
     */
    public static function get_current_language() {
        $saved = get_option('beeunity_language', 'en_US');
        return $saved;
    }
    
    /**
     * Set language
     */
    public static function set_language($lang_code) {
        if (array_key_exists($lang_code, self::get_available_languages())) {
            update_option('beeunity_language', $lang_code);
            return true;
        }
        return false;
    }
}

<?php
/**
 * Marketplace Module
 * Connects farmers to honey buyers
 */

class BeeUnity_Marketplace {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_ajax_beeunity_create_listing', [$this, 'create_listing']);
        add_action('wp_ajax_beeunity_get_listings', [$this, 'get_listings']);
        add_shortcode('beeunity_marketplace', [$this, 'marketplace_shortcode']);
    }
    
    /**
     * Create marketplace listing
     */
    public function create_listing() {
        check_ajax_referer('beeunity-marketplace-nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => 'Please login to create a listing']);
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'beeunity_marketplace';
        
        $data = [
            'farmer_id' => get_current_user_id(),
            'product_type' => sanitize_text_field($_POST['product_type']),
            'quantity' => floatval($_POST['quantity']),
            'unit' => sanitize_text_field($_POST['unit']),
            'price_per_unit' => floatval($_POST['price_per_unit']),
            'description' => sanitize_textarea_field($_POST['description']),
            'hive_id' => isset($_POST['hive_id']) ? intval($_POST['hive_id']) : null,
            'harvest_date' => isset($_POST['harvest_date']) ? sanitize_text_field($_POST['harvest_date']) : null,
        ];
        
        $data['total_price'] = $data['quantity'] * $data['price_per_unit'];
        
        $result = $wpdb->insert($table, $data);
        
        if ($result) {
            wp_send_json_success([
                'message' => 'Listing created successfully',
                'listing_id' => $wpdb->insert_id,
            ]);
        } else {
            wp_send_json_error(['message' => 'Failed to create listing']);
        }
    }
    
    /**
     * Get marketplace listings
     */
    public function get_listings() {
        global $wpdb;
        $table = $wpdb->prefix . 'beeunity_marketplace';
        
        $status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : 'available';
        $product_type = isset($_GET['product_type']) ? sanitize_text_field($_GET['product_type']) : null;
        
        $where = ['status = %s'];
        $params = [$status];
        
        if ($product_type) {
            $where[] = 'product_type = %s';
            $params[] = $product_type;
        }
        
        $where_clause = implode(' AND ', $where);
        
        $listings = $wpdb->get_results($wpdb->prepare("
            SELECT m.*, u.display_name as farmer_name
            FROM $table m
            LEFT JOIN {$wpdb->users} u ON m.farmer_id = u.ID
            WHERE $where_clause
            ORDER BY created_at DESC
            LIMIT 50
        ", ...$params), ARRAY_A);
        
        wp_send_json_success(['listings' => $listings]);
    }
    
    /**
     * Marketplace shortcode
     */
    public function marketplace_shortcode($atts) {
        $atts = shortcode_atts([
            'view' => 'grid',
        ], $atts);
        
        ob_start();
        ?>
        <div class="beeunity-marketplace">
            <h2><?php _e('Honey Marketplace', 'beeunity'); ?></h2>
            
            <div class="marketplace-filters">
                <select id="product-filter">
                    <option value=""><?php _e('All Products', 'beeunity'); ?></option>
                    <option value="honey"><?php _e('Honey', 'beeunity'); ?></option>
                    <option value="beeswax"><?php _e('Beeswax', 'beeunity'); ?></option>
                    <option value="propolis"><?php _e('Propolis', 'beeunity'); ?></option>
                </select>
                
                <?php if (is_user_logged_in()): ?>
                <button class="button" id="create-listing-btn">
                    <?php _e('Create Listing', 'beeunity'); ?>
                </button>
                <?php endif; ?>
            </div>
            
            <div id="marketplace-listings" class="listings-grid">
                <p><?php _e('Loading listings...', 'beeunity'); ?></p>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            loadListings();
            
            function loadListings() {
                $.get('<?php echo admin_url('admin-ajax.php'); ?>', {
                    action: 'beeunity_get_listings',
                    status: 'available'
                }, function(response) {
                    if (response.success) {
                        displayListings(response.data.listings);
                    }
                });
            }
            
            function displayListings(listings) {
                if (listings.length === 0) {
                    $('#marketplace-listings').html('<p><?php _e('No listings available', 'beeunity'); ?></p>');
                    return;
                }
                
                let html = '';
                listings.forEach(function(listing) {
                    html += `
                        <div class="listing-card">
                            <h3>${listing.product_type}</h3>
                            <p class="quantity">${listing.quantity} ${listing.unit}</p>
                            <p class="price">KSh ${listing.price_per_unit} per ${listing.unit}</p>
                            <p class="farmer"><?php _e('Seller:', 'beeunity'); ?> ${listing.farmer_name}</p>
                            <button class="button contact-seller" data-listing="${listing.id}">
                                <?php _e('Contact Seller', 'beeunity'); ?>
                            </button>
                        </div>
                    `;
                });
                
                $('#marketplace-listings').html(html);
            }
        });
        </script>
        <?php
        return ob_get_clean();
    }
}

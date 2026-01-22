<?php
/**
 * BeeUnity Honey Marketplace
 * Advanced peer-to-peer trading platform for honey and bee products
 */

if (!defined('ABSPATH')) exit;

$hives = BEEUNITY_HIVES;
?>

<div class="wrap beeunity-marketplace">
    <h1><?php _e('🏪 BeeUnity Marketplace Hub', 'beeunity'); ?></h1>
    
    <div class="beeunity-header">
        <p><?php _e('Sell premium honey directly, discover quality products, connect with fellow beekeepers, and grow your business.', 'beeunity'); ?></p>
    </div>
    
    <div class="beeunity-content">
        <!-- Marketplace Navigation Tabs -->
        <div class="marketplace-tabs">
            <button class="tab-button active" data-tab="dashboard">📊 Dashboard</button>
            <button class="tab-button" data-tab="listings">📦 My Listings</button>
            <button class="tab-button" data-tab="browse">🛍️ Browse Products</button>
            <button class="tab-button" data-tab="orders">📋 Orders</button>
            <button class="tab-button" data-tab="analytics">📈 Analytics</button>
        </div>

        <!-- ===== DASHBOARD TAB ===== -->
        <div class="tab-content active" id="dashboard">
            <!-- Quick Stats -->
            <div class="marketplace-stats-grid">
                <div class="mp-stat-card revenue">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <p class="stat-label"><?php _e('Total Revenue', 'beeunity'); ?></p>
                        <p class="stat-value" id="total-revenue">0 KES</p>
                        <p class="stat-detail">This Month</p>
                    </div>
                </div>
                <div class="mp-stat-card sales">
                    <div class="stat-icon">📦</div>
                    <div class="stat-info">
                        <p class="stat-label"><?php _e('Products Sold', 'beeunity'); ?></p>
                        <p class="stat-value" id="products-sold">0</p>
                        <p class="stat-detail">Active Listings</p>
                    </div>
                </div>
                <div class="mp-stat-card rating">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-info">
                        <p class="stat-label"><?php _e('Seller Rating', 'beeunity'); ?></p>
                        <p class="stat-value" id="seller-rating">4.9/5</p>
                        <p class="stat-detail">127 Reviews</p>
                    </div>
                </div>
                <div class="mp-stat-card trending">
                    <div class="stat-icon">🔥</div>
                    <div class="stat-info">
                        <p class="stat-label"><?php _e('Trending Now', 'beeunity'); ?></p>
                        <p class="stat-value">Premium Honey</p>
                        <p class="stat-detail">+42% Interest</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="beeunity-card quick-actions-card">
                <div class="card-header">
                    <h2><?php _e('⚡ Quick Actions', 'beeunity'); ?></h2>
                </div>
                <div class="quick-actions">
                    <button class="action-btn primary" id="list-product-btn">
                        <span class="btn-icon">📤</span>
                        <span class="btn-text">List New Product</span>
                    </button>
                    <button class="action-btn secondary" id="view-orders-btn">
                        <span class="btn-icon">📋</span>
                        <span class="btn-text">View Orders</span>
                    </button>
                    <button class="action-btn secondary" id="manage-inventory-btn">
                        <span class="btn-icon">📦</span>
                        <span class="btn-text">Manage Inventory</span>
                    </button>
                    <button class="action-btn secondary" id="view-messages-btn">
                        <span class="btn-icon">💬</span>
                        <span class="btn-text">Messages (3)</span>
                    </button>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="beeunity-card activity-card">
                <div class="card-header">
                    <h2><?php _e('📊 Recent Activity', 'beeunity'); ?></h2>
                </div>
                <div class="activity-feed">
                    <div class="activity-item">
                        <div class="activity-icon success">✅</div>
                        <div class="activity-content">
                            <p class="activity-title">Order Completed</p>
                            <p class="activity-desc">5kg Premium Acacia Honey - <strong>4,000 KES</strong></p>
                            <p class="activity-time">2 hours ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon info">💬</div>
                        <div class="activity-content">
                            <p class="activity-title">New Message from John Kipchoge</p>
                            <p class="activity-desc">Interested in bulk order of 50kg...</p>
                            <p class="activity-time">4 hours ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon success">⭐</div>
                        <div class="activity-content">
                            <p class="activity-title">New 5-Star Review</p>
                            <p class="activity-desc">"Excellent quality honey! Highly recommended." - Sarah M.</p>
                            <p class="activity-time">1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== MY LISTINGS TAB ===== -->
        <div class="tab-content" id="listings">
            <div class="beeunity-card listings-card">
                <div class="card-header">
                    <h2><?php _e('📦 My Product Listings', 'beeunity'); ?></h2>
                    <button class="btn-primary-small">+ Add Product</button>
                </div>
                <div class="listings-grid">
                    <div class="product-listing">
                        <div class="product-image">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Crect fill='%23FCD34D' width='200' height='200'/%3E%3Ctext x='50%' y='50%' font-size='80' text-anchor='middle' dy='.3em' fill='%2392400E'%3E🍯%3C/text%3E%3C/svg%3E" alt="Premium Honey">
                            <span class="product-badge">In Stock</span>
                        </div>
                        <div class="product-info">
                            <h3>Premium Acacia Honey</h3>
                            <p class="product-price">800 KES / kg</p>
                            <div class="product-rating">
                                <span class="stars">⭐⭐⭐⭐⭐</span>
                                <span class="review-count">(24 reviews)</span>
                            </div>
                            <p class="product-status">
                                <span class="status-badge active">Active</span>
                                <span class="stock-info">45 units</span>
                            </p>
                            <div class="product-actions">
                                <button class="action-small">✏️ Edit</button>
                                <button class="action-small">📊 Stats</button>
                                <button class="action-small danger">🗑️ Delete</button>
                            </div>
                        </div>
                    </div>

                    <div class="product-listing">
                        <div class="product-image">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Crect fill='%23FECACA' width='200' height='200'/%3E%3Ctext x='50%' y='50%' font-size='80' text-anchor='middle' dy='.3em' fill='%23991B1B'%3E🍯%3C/text%3E%3C/svg%3E" alt="Raw Honey">
                            <span class="product-badge">Low Stock</span>
                        </div>
                        <div class="product-info">
                            <h3>Raw Wildflower Honey</h3>
                            <p class="product-price">950 KES / kg</p>
                            <div class="product-rating">
                                <span class="stars">⭐⭐⭐⭐⭐</span>
                                <span class="review-count">(18 reviews)</span>
                            </div>
                            <p class="product-status">
                                <span class="status-badge active">Active</span>
                                <span class="stock-info">8 units</span>
                            </p>
                            <div class="product-actions">
                                <button class="action-small">✏️ Edit</button>
                                <button class="action-small">📊 Stats</button>
                                <button class="action-small danger">🗑️ Delete</button>
                            </div>
                        </div>
                    </div>

                    <div class="product-listing">
                        <div class="product-image">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Crect fill='%23DBEAFE' width='200' height='200'/%3E%3Ctext x='50%' y='50%' font-size='80' text-anchor='middle' dy='.3em' fill='%231E40AF'%3E🐝%3C/text%3E%3C/svg%3E" alt="Bee Products">
                            <span class="product-badge">Draft</span>
                        </div>
                        <div class="product-info">
                            <h3>Bee Pollen Mix</h3>
                            <p class="product-price">1,200 KES / kg</p>
                            <div class="product-rating">
                                <span class="stars">⭐⭐⭐⭐</span>
                                <span class="review-count">(5 reviews)</span>
                            </div>
                            <p class="product-status">
                                <span class="status-badge draft">Draft</span>
                                <span class="stock-info">20 units</span>
                            </p>
                            <div class="product-actions">
                                <button class="action-small">✏️ Edit</button>
                                <button class="action-small">📊 Stats</button>
                                <button class="action-small danger">🗑️ Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== BROWSE PRODUCTS TAB ===== -->
        <div class="tab-content" id="browse">
            <div class="beeunity-card browse-card">
                <div class="card-header">
                    <h2><?php _e('🛍️ Browse Marketplace Products', 'beeunity'); ?></h2>
                </div>
                <div class="browse-filters">
                    <input type="text" class="filter-input" placeholder="🔍 Search products...">
                    <select class="filter-select">
                        <option>All Categories</option>
                        <option>Honey</option>
                        <option>Pollen</option>
                        <option>Propolis</option>
                        <option>Bee Products</option>
                    </select>
                    <select class="filter-select">
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest First</option>
                        <option>Best Rated</option>
                    </select>
                </div>
                <div class="browse-grid">
                    <div class="browse-product">
                        <div class="product-image-large">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Crect fill='%23FCD34D' width='200' height='200'/%3E%3Ctext x='50%' y='50%' font-size='80' text-anchor='middle' dy='.3em' fill='%2392400E'%3E🍯%3C/text%3E%3C/svg%3E" alt="Product">
                            <span class="discount-badge">-15%</span>
                        </div>
                        <div class="browse-product-info">
                            <h3>Premium Acacia Honey</h3>
                            <p class="seller">by Samuel Kipchoge</p>
                            <div class="product-meta">
                                <span class="rating">⭐ 4.9 (24)</span>
                                <span class="location">📍 Makueni</span>
                            </div>
                            <div class="price-section">
                                <span class="current-price">680 KES/kg</span>
                                <span class="original-price">800 KES/kg</span>
                            </div>
                            <button class="btn-cart">🛒 Add to Cart</button>
                        </div>
                    </div>

                    <div class="browse-product">
                        <div class="product-image-large">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Crect fill='%23FECACA' width='200' height='200'/%3E%3Ctext x='50%' y='50%' font-size='80' text-anchor='middle' dy='.3em' fill='%23991B1B'%3E🍯%3C/text%3E%3C/svg%3E" alt="Product">
                            <span class="discount-badge">-10%</span>
                        </div>
                        <div class="browse-product-info">
                            <h3>Raw Wildflower Honey</h3>
                            <p class="seller">by Margaret Ochieng</p>
                            <div class="product-meta">
                                <span class="rating">⭐ 5.0 (18)</span>
                                <span class="location">📍 Kajiado</span>
                            </div>
                            <div class="price-section">
                                <span class="current-price">855 KES/kg</span>
                                <span class="original-price">950 KES/kg</span>
                            </div>
                            <button class="btn-cart">🛒 Add to Cart</button>
                        </div>
                    </div>

                    <div class="browse-product">
                        <div class="product-image-large">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Crect fill='%23DBEAFE' width='200' height='200'/%3E%3Ctext x='50%' y='50%' font-size='80' text-anchor='middle' dy='.3em' fill='%231E40AF'%3E🐝%3C/text%3E%3C/svg%3E" alt="Product">
                            <span class="discount-badge">New</span>
                        </div>
                        <div class="browse-product-info">
                            <h3>Organic Bee Pollen</h3>
                            <p class="seller">by David Kiplagat</p>
                            <div class="product-meta">
                                <span class="rating">⭐ 4.8 (12)</span>
                                <span class="location">📍 Uasin Gishu</span>
                            </div>
                            <div class="price-section">
                                <span class="current-price">1,400 KES/kg</span>
                            </div>
                            <button class="btn-cart">🛒 Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== ORDERS TAB ===== -->
        <div class="tab-content" id="orders">
            <div class="beeunity-card orders-card">
                <div class="card-header">
                    <h2><?php _e('📋 Order Management', 'beeunity'); ?></h2>
                </div>
                <div class="orders-list">
                    <div class="order-item completed">
                        <div class="order-header">
                            <span class="order-id">#ORD-2026-001</span>
                            <span class="order-status completed">✅ Completed</span>
                        </div>
                        <div class="order-body">
                            <p><strong>5kg Premium Acacia Honey</strong> - 4,000 KES</p>
                            <p>Buyer: John Kipchoge | Delivery: Jan 10, 2026</p>
                        </div>
                        <div class="order-footer">
                            <button class="action-link">📋 View</button>
                            <button class="action-link">🧾 Invoice</button>
                        </div>
                    </div>

                    <div class="order-item pending">
                        <div class="order-header">
                            <span class="order-id">#ORD-2026-002</span>
                            <span class="order-status pending">⏳ Pending</span>
                        </div>
                        <div class="order-body">
                            <p><strong>10kg Raw Wildflower Honey</strong> - 9,500 KES</p>
                            <p>Buyer: Sarah Kipchoge | Pending payment confirmation</p>
                        </div>
                        <div class="order-footer">
                            <button class="action-link">💬 Message</button>
                            <button class="action-link">📋 View</button>
                        </div>
                    </div>

                    <div class="order-item shipped">
                        <div class="order-header">
                            <span class="order-id">#ORD-2026-003</span>
                            <span class="order-status shipped">🚚 In Transit</span>
                        </div>
                        <div class="order-body">
                            <p><strong>3kg Premium Acacia Honey</strong> - 2,400 KES</p>
                            <p>Buyer: Grace Mwangi | Shipped on Jan 9, 2026</p>
                        </div>
                        <div class="order-footer">
                            <button class="action-link">📍 Track</button>
                            <button class="action-link">📋 View</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== ANALYTICS TAB ===== -->
        <div class="tab-content" id="analytics">
            <div class="beeunity-card analytics-card">
                <div class="card-header">
                    <h2><?php _e('📈 Sales Analytics & Performance', 'beeunity'); ?></h2>
                </div>
                <div class="analytics-grid">
                    <div class="analytics-chart">
                        <h3>💰 Monthly Revenue Trend</h3>
                        <div class="mini-chart">
                            <div class="bar" style="height: 40%;"></div>
                            <div class="bar" style="height: 65%;"></div>
                            <div class="bar" style="height: 50%;"></div>
                            <div class="bar" style="height: 80%;"></div>
                            <div class="bar" style="height: 90%;"></div>
                            <div class="bar" style="height: 100%;"></div>
                        </div>
                        <p class="chart-label">Last 6 months</p>
                    </div>

                    <div class="analytics-metrics">
                        <h3>📊 Key Metrics</h3>
                        <div class="metric-row">
                            <span class="metric-label">Total Sales:</span>
                            <span class="metric-value">48,500 KES</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Avg Order Value:</span>
                            <span class="metric-value">4,850 KES</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Conversion Rate:</span>
                            <span class="metric-value">12.5%</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Customer Retention:</span>
                            <span class="metric-value">68%</span>
                        </div>
                    </div>

                    <div class="analytics-popular">
                        <h3>🏆 Top Products</h3>
                        <div class="top-item">
                            <span class="rank">1.</span>
                            <span class="name">Premium Acacia Honey</span>
                            <span class="sales">24 sales</span>
                        </div>
                        <div class="top-item">
                            <span class="rank">2.</span>
                            <span class="name">Raw Wildflower Honey</span>
                            <span class="sales">18 sales</span>
                        </div>
                        <div class="top-item">
                            <span class="rank">3.</span>
                            <span class="name">Bee Pollen Mix</span>
                            <span class="sales">12 sales</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== MARKETPLACE STYLES ===== */
.beeunity-marketplace {
    background: #FAFBFC;
}

/* ===== TABS ===== */
.marketplace-tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    border-bottom: 2px solid #E5E7EB;
    flex-wrap: wrap;
}

.tab-button {
    padding: 0.875rem 1.5rem;
    background: none;
    border: none;
    border-bottom: 3px solid transparent;
    color: #6B7280;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-button:hover {
    color: #1F2937;
}

.tab-button.active {
    color: #3B82F6;
    border-bottom-color: #3B82F6;
}

.tab-content {
    display: none;
    animation: fadeIn 0.3s ease;
}

.tab-content.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== MARKETPLACE STATS ===== */
.marketplace-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.25rem;
    margin-bottom: 2rem;
}

.mp-stat-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
    display: flex;
    gap: 1.25rem;
    align-items: flex-start;
    transition: all 0.3s ease;
}

.mp-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    border-color: #3B82F6;
}

.stat-icon {
    font-size: 2.5rem;
    flex-shrink: 0;
}

.stat-info {
    flex: 1;
}

.stat-label {
    margin: 0;
    color: #6B7280;
    font-size: 0.85rem;
    font-weight: 600;
}

.stat-value {
    margin: 0.5rem 0 0.25rem 0;
    color: #1F2937;
    font-size: 1.5rem;
    font-weight: 700;
}

.stat-detail {
    margin: 0;
    color: #9CA3AF;
    font-size: 0.8rem;
}

/* ===== QUICK ACTIONS ===== */
.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    padding: 1.5rem 0;
}

.action-btn {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    align-items: center;
    padding: 1.25rem;
    border-radius: 8px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-btn.primary {
    background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
    color: white;
}

.action-btn.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
}

.action-btn.secondary {
    background: #F3F4F6;
    color: #1F2937;
    border: 2px solid #E5E7EB;
}

.action-btn.secondary:hover {
    border-color: #3B82F6;
    color: #3B82F6;
}

.btn-icon {
    font-size: 1.5rem;
}

.btn-text {
    font-size: 0.95rem;
}

/* ===== ACTIVITY FEED ===== */
.activity-feed {
    padding: 1rem 0;
}

.activity-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    border-bottom: 1px solid #F3F4F6;
    transition: background 0.2s ease;
}

.activity-item:hover {
    background: #F9FAFB;
    border-radius: 6px;
}

.activity-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

.activity-icon.success {
    background: #DCFCE7;
}

.activity-icon.info {
    background: #DBEAFE;
}

.activity-content {
    flex: 1;
    min-width: 0;
}

.activity-title {
    margin: 0 0 0.25rem 0;
    font-weight: 600;
    color: #1F2937;
}

.activity-desc {
    margin: 0.25rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

.activity-time {
    margin: 0.5rem 0 0 0;
    color: #9CA3AF;
    font-size: 0.8rem;
}

/* ===== PRODUCT LISTINGS ===== */
.listings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.product-listing {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #E5E7EB;
    transition: all 0.3s ease;
}

.product-listing:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
}

.product-image {
    position: relative;
    width: 100%;
    height: 180px;
    background: #F3F4F6;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-badge {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    background: #22C55E;
    color: white;
    padding: 0.375rem 0.875rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
}

.product-info {
    padding: 1.25rem;
}

.product-info h3 {
    margin: 0 0 0.5rem 0;
    color: #1F2937;
    font-size: 1.05rem;
}

.product-price {
    margin: 0.5rem 0;
    color: #3B82F6;
    font-size: 1.25rem;
    font-weight: 700;
}

.product-rating {
    margin: 0.5rem 0;
    font-size: 0.9rem;
    color: #6B7280;
}

.stars {
    color: #FCD34D;
    font-size: 0.85rem;
}

.product-status {
    margin: 0.75rem 0;
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.status-badge {
    display: inline-block;
    padding: 0.375rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
}

.status-badge.active {
    background: #DCFCE7;
    color: #166534;
}

.status-badge.draft {
    background: #E0E7FF;
    color: #3730A3;
}

.stock-info {
    color: #9CA3AF;
    font-size: 0.85rem;
}

.product-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.75rem;
}

.action-small {
    flex: 1;
    padding: 0.5rem;
    background: #F3F4F6;
    border: 1px solid #E5E7EB;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.action-small:hover {
    background: #E5E7EB;
}

.action-small.danger {
    color: #EF4444;
}

/* ===== BROWSE PRODUCTS ===== */
.browse-filters {
    display: flex;
    gap: 1rem;
    margin: 1.5rem 0;
    flex-wrap: wrap;
}

.filter-input,
.filter-select {
    padding: 0.75rem 1rem;
    border: 2px solid #E5E7EB;
    border-radius: 6px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.filter-input:focus,
.filter-select:focus {
    outline: none;
    border-color: #3B82F6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-input {
    flex: 1;
    min-width: 200px;
}

.filter-select {
    min-width: 150px;
}

.browse-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.browse-product {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #E5E7EB;
    transition: all 0.3s ease;
}

.browse-product:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    border-color: #3B82F6;
}

.product-image-large {
    position: relative;
    width: 100%;
    height: 200px;
    background: #F3F4F6;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.product-image-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.discount-badge {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    background: #EF4444;
    color: white;
    padding: 0.5rem 0.875rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 700;
}

.browse-product-info {
    padding: 1.25rem;
}

.browse-product-info h3 {
    margin: 0 0 0.25rem 0;
    color: #1F2937;
    font-size: 1rem;
    font-weight: 700;
}

.seller {
    margin: 0.25rem 0 0.75rem 0;
    color: #6B7280;
    font-size: 0.85rem;
}

.product-meta {
    display: flex;
    gap: 1rem;
    margin: 0.5rem 0;
    font-size: 0.85rem;
}

.rating {
    color: #F59E0B;
}

.location {
    color: #6B7280;
}

.price-section {
    margin: 0.75rem 0;
    display: flex;
    gap: 0.5rem;
    align-items: baseline;
}

.current-price {
    color: #3B82F6;
    font-size: 1.3rem;
    font-weight: 700;
}

.original-price {
    color: #9CA3AF;
    font-size: 0.9rem;
    text-decoration: line-through;
}

.btn-cart {
    width: 100%;
    padding: 0.75rem;
    margin-top: 0.75rem;
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(16, 185, 129, 0.3);
}

/* ===== ORDERS ===== */
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    margin-top: 1.5rem;
}

.order-item {
    background: white;
    border-radius: 8px;
    border-left: 4px solid #E5E7EB;
    padding: 1.25rem;
    transition: all 0.3s ease;
}

.order-item.completed {
    border-left-color: #10B981;
    background: linear-gradient(90deg, rgba(16, 185, 129, 0.05) 0%, transparent 100%);
}

.order-item.pending {
    border-left-color: #F59E0B;
    background: linear-gradient(90deg, rgba(245, 158, 11, 0.05) 0%, transparent 100%);
}

.order-item.shipped {
    border-left-color: #3B82F6;
    background: linear-gradient(90deg, rgba(59, 130, 246, 0.05) 0%, transparent 100%);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.order-id {
    font-weight: 700;
    color: #1F2937;
}

.order-status {
    padding: 0.375rem 0.875rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 700;
}

.order-status.completed {
    background: #DCFCE7;
    color: #166534;
}

.order-status.pending {
    background: #FEF3C7;
    color: #92400E;
}

.order-status.shipped {
    background: #DBEAFE;
    color: #1E40AF;
}

.order-body p {
    margin: 0.5rem 0;
    color: #6B7280;
    font-size: 0.9rem;
}

.order-footer {
    display: flex;
    gap: 1rem;
    margin-top: 0.75rem;
}

.action-link {
    background: none;
    border: none;
    color: #3B82F6;
    cursor: pointer;
    font-weight: 600;
    text-decoration: underline;
    transition: color 0.2s ease;
}

.action-link:hover {
    color: #1E40AF;
}

/* ===== ANALYTICS ===== */
.analytics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.analytics-chart,
.analytics-metrics,
.analytics-popular {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    border: 2px solid #E5E7EB;
}

.analytics-chart h3,
.analytics-metrics h3,
.analytics-popular h3 {
    margin: 0 0 1rem 0;
    color: #1F2937;
    font-size: 1rem;
    font-weight: 700;
}

.mini-chart {
    display: flex;
    align-items: flex-end;
    gap: 0.5rem;
    height: 120px;
    margin-bottom: 1rem;
}

.bar {
    flex: 1;
    background: linear-gradient(180deg, #3B82F6 0%, #1E40AF 100%);
    border-radius: 4px 4px 0 0;
    transition: all 0.3s ease;
}

.bar:hover {
    opacity: 0.8;
}

.chart-label {
    margin: 0;
    color: #9CA3AF;
    font-size: 0.8rem;
    text-align: center;
}

.metric-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #F3F4F6;
}

.metric-row:last-child {
    border-bottom: none;
}

.metric-label {
    color: #6B7280;
    font-weight: 600;
}

.metric-value {
    color: #1F2937;
    font-weight: 700;
}

.top-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid #F3F4F6;
}

.top-item:last-child {
    border-bottom: none;
}

.rank {
    font-weight: 700;
    color: #3B82F6;
    min-width: 20px;
}

.name {
    flex: 1;
    color: #1F2937;
    font-weight: 600;
}

.sales {
    color: #6B7280;
    font-size: 0.9rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🏪 Marketplace initialized');
    
    // Tab switching
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            // Remove active from all
            tabButtons.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Add active to clicked
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
    
    // Quick action buttons
    document.getElementById('list-product-btn')?.addEventListener('click', function() {
        alert('🚀 Redirecting to product listing form...');
    });
    
    document.getElementById('view-orders-btn')?.addEventListener('click', function() {
        document.querySelector('[data-tab="orders"]').click();
    });
    
    // Revenue calculator
    const calcInputs = document.querySelectorAll('.calc-input');
    calcInputs.forEach(input => {
        input.addEventListener('change', function() {
            console.log('💰 Revenue calculation triggered');
        });
    });
    
    console.log('✅ Marketplace ready!');
});
</script>

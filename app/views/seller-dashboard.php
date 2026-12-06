<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/seller-dashboard.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Seller Panel</div>
    <nav>
        <a href="index.php?page=seller-dashboard" class="nav-link active">🏠 Dashboard</a>
        <a href="index.php?page=seller-products" class="nav-link">📦 My Products</a>
        <a href="index.php?page=add-product" class="nav-link">➕ Add Product</a>
        <a href="index.php?page=seller-orders" class="nav-link">📋 Orders</a>
        <a href="index.php?page=seller-profile" class="nav-link">👤 Profile</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Seller Dashboard</h1>
        <div class="topbar-right">Hi, <strong>Seller</strong> 🏪</div>
    </div>

    <div class="content">

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div>
                    <div class="stat-num">24</div>
                    <div class="stat-label">Total Products</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div>
                    <div class="stat-num">58</div>
                    <div class="stat-label">Total Orders</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div>
                    <div class="stat-num">$4,820</div>
                    <div class="stat-label">Revenue</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div>
                    <div class="stat-num">3</div>
                    <div class="stat-label">Low Stock</div>
                </div>
            </div>
        </div>

        <div class="two-col">

            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Orders</h3>
                    <a href="index.php?page=seller-orders">View all →</a>
                </div>
                <table class="data-table">
                    <thead><tr><th>Order ID</th><th>Customer</th><th>Product</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if(!empty($orders)): foreach($orders as $o): ?>
                        <tr>
                            <td>#ORD-<?= htmlspecialchars($o['order_id']) ?></td>
                            <td><?= htmlspecialchars($o['customer_name'] ?? 'Unknown') ?></td>
                            <td><?= htmlspecialchars($o['product_name']) ?></td>
                            <td>$<?= number_format($o['price'] * $o['quantity'], 2) ?></td>
                            <td>
                                <?php if ($o['status'] == 'delivered'): ?>
                                    <span class="badge badge-green">Delivered</span>
                                <?php elseif ($o['status'] == 'shipped'): ?>
                                    <span class="badge badge-blue">Shipped</span>
                                <?php elseif ($o['status'] == 'processing'): ?>
                                    <span class="badge badge-yellow">Processing</span>
                                <?php else: ?>
                                    <span class="badge badge-yellow"><?= ucfirst(htmlspecialchars($o['status'])) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="5">No recent orders.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Quick Actions + Low Stock -->
            <div class="right-col">
                <div class="card">
                    <div class="card-header"><h3>Quick Actions</h3></div>
                    <div class="quick-actions">
                        <a href="index.php?page=add-product" class="action-btn">➕ Add Product</a>
                        <a href="index.php?page=seller-products" class="action-btn">📦 My Products</a>
                        <a href="index.php?page=seller-orders" class="action-btn">📋 View Orders</a>
                        <a href="index.php?page=seller-profile" class="action-btn">👤 Edit Profile</a>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h3>⚠️ Low Stock Alert</h3></div>
                    <div class="low-stock-list">
                        <?php 
                        $low_stock_found = false;
                        if(!empty($products)): foreach($products as $p): 
                            if ($p['stock_quantity'] <= 5):
                                $low_stock_found = true;
                        ?>
                        <div class="stock-item"><span><?= htmlspecialchars($p['name']) ?></span><span class="stock-qty"><?= $p['stock_quantity'] ?> left</span></div>
                        <?php 
                            endif;
                        endforeach; endif;
                        if (!$low_stock_found): 
                        ?>
                        <div class="stock-item"><span>All products in stock.</span></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="app/views/js/seller-dashboard.js"></script>
</body>
</html>

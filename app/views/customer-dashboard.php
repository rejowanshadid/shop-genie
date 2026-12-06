<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/customer-dashboard.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span>🛍️</span>
        <span>ShopGenie</span>
    </div>
    <nav>
        <a href="index.php?page=customer-dashboard" class="nav-link active">🏠 Dashboard</a>
        <a href="index.php?page=products" class="nav-link">📦 Products</a>
        <a href="index.php?page=cart" class="nav-link">🛒 My Cart</a>
        <a href="index.php?page=orders" class="nav-link">📋 My Orders</a>
        <a href="index.php?page=ai-shopper" class="nav-link">🤖 AI Shopper</a>
        <a href="index.php?page=profile" class="nav-link">👤 Profile</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <!-- Top Bar -->
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <input type="text" class="search-input" placeholder="🔍 Search products…">
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <!-- Page Body -->
    <div class="content">

        <!-- Welcome -->
        <div class="welcome-box">
            <div>
                <h2>Welcome back! 👋</h2>
                <p>Discover products and let AI help you shop smarter.</p>
            </div>
            <a href="index.php?page=ai-shopper" class="btn-ai">🤖 Ask AI Shopper</a>
        </div>

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon">🛒</div>
                <div>
                    <div class="stat-num">3</div>
                    <div class="stat-label">Items in Cart</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div>
                    <div class="stat-num">5</div>
                    <div class="stat-label">Total Orders</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🚚</div>
                <div>
                    <div class="stat-num">2</div>
                    <div class="stat-label">Delivered</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div>
                    <div class="stat-num">8</div>
                    <div class="stat-label">Wishlist</div>
                </div>
            </div>
        </div>

        <!-- Two Column -->
        <div class="two-col">

            <!-- Featured Products -->
            <div class="card">
                <div class="card-header">
                    <h3>Featured Products</h3>
                    <a href="index.php?page=products">View all →</a>
                </div>
                <div class="product-grid">
                    <?php if (!empty($products)): foreach($products as $p): ?>
                    <div class="product-card">
                        <div class="product-emoji"><?= !empty($p['image_url']) ? '<img src="'.htmlspecialchars($p['image_url']).'" style="width:100%;height:100%;object-fit:cover;">' : '📦' ?></div>
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                        <div class="product-rating">⭐⭐⭐⭐⭐</div>
                        <button class="btn-add" onclick="window.location.href='index.php?page=product-details&id=<?= $p['id'] ?>'">View Details</button>
                    </div>
                    <?php endforeach; else: ?>
                    <p>No products available.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Side -->
            <div class="right-col">

                <!-- Categories -->
                <div class="card">
                    <div class="card-header"><h3>Categories</h3></div>
                    <div class="category-grid">
                        <a href="index.php?page=products" class="cat-item">📱 Electronics</a>
                        <a href="index.php?page=products" class="cat-item">👗 Fashion</a>
                        <a href="index.php?page=products" class="cat-item">🏠 Home</a>
                        <a href="index.php?page=products" class="cat-item">📚 Books</a>
                        <a href="index.php?page=products" class="cat-item">⚽ Sports</a>
                        <a href="index.php?page=products" class="cat-item">🧴 Beauty</a>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-header">
                        <h3>Recent Orders</h3>
                        <a href="index.php?page=orders">View all →</a>
                    </div>
                    <div class="order-list">
                        <?php if (!empty($orders)): foreach($orders as $o): ?>
                        <div class="order-row">
                            <div>
                                <div class="order-id">#ORD-<?= $o['id'] ?></div>
                                <div class="order-name">Order Items</div>
                            </div>
                            <div class="order-right">
                                <div class="order-price">$<?= number_format($o['total_amount'], 2) ?></div>
                                <?php if ($o['status'] == 'delivered'): ?>
                                    <span class="badge badge-green">Delivered</span>
                                <?php elseif ($o['status'] == 'shipped'): ?>
                                    <span class="badge badge-blue">Shipped</span>
                                <?php elseif ($o['status'] == 'processing'): ?>
                                    <span class="badge badge-yellow">Processing</span>
                                <?php else: ?>
                                    <span class="badge badge-yellow"><?= ucfirst(htmlspecialchars($o['status'])) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; else: ?>
                        <p style="padding:15px;color:#666;">No recent orders.</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Toast -->
<div class="toast" id="toast"></div>

<script src="app/views/js/customer-dashboard.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/products.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <nav>
        <a href="index.php?page=customer-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=products" class="nav-link active">📦 Products</a>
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

    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Products</h1>
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <div class="content">

        <!-- Filters Row -->
        <div class="filters-row">
            <input type="text" id="searchInput" class="filter-input" placeholder="🔍 Search products…">
            <select id="categoryFilter" class="filter-select">
                <option value="">All Categories</option>
                <option value="electronics">Electronics</option>
                <option value="fashion">Fashion</option>
                <option value="home">Home & Living</option>
                <option value="books">Books</option>
                <option value="sports">Sports</option>
            </select>
            <select id="priceFilter" class="filter-select">
                <option value="">All Prices</option>
                <option value="0-50">Under $50</option>
                <option value="50-200">$50 – $200</option>
                <option value="200-500">$200 – $500</option>
                <option value="500+">$500+</option>
            </select>
            <select id="sortFilter" class="filter-select">
                <option value="">Sort By</option>
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
                <option value="rating">Top Rated</option>
            </select>
        </div>

        <!-- Product Grid -->
        <div class="product-grid" id="productGrid">

            <?php if(!empty($products)): foreach($products as $p): ?>
            <div class="product-card" data-category="<?= strtolower(htmlspecialchars($p['category_name'] ?? 'general')) ?>" data-price="<?= htmlspecialchars($p['price']) ?>">
                <div class="product-img"><?= !empty($p['image_url']) ? '<img src="'.htmlspecialchars($p['image_url']).'" style="width:100%;height:100%;object-fit:cover;">' : '📦' ?></div>
                <div class="product-body">
                    <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                    <div class="product-rating">⭐⭐⭐⭐⭐</div>
                    <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                </div>
                <div class="product-actions">
                    <a href="index.php?page=product-details&id=<?= $p['id'] ?>" class="btn-view">View Details</a>
                    <button class="btn-add" data-id="<?= $p['id'] ?>">Add to Cart</button>
                </div>
            </div>
            <?php endforeach; else: ?>
                <p>No products available right now.</p>
            <?php endif; ?>

        </div>

        <!-- No results message -->
        <div class="no-results" id="noResults" style="display:none;">
            No products found matching your filters.
        </div>

    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/products.js"></script>
</body>
</html>

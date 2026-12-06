<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/product-details.css">
</head>
<body>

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

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <a href="index.php?page=products" class="back-link">← Back to Products</a>
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <div class="content">
        <div class="product-detail-layout">

            <!-- Product Image -->
            <div class="product-image-box">
                <div class="product-main-img">📱</div>
                <div class="product-thumbnails">
                    <div class="thumb active">📱</div>
                    <div class="thumb">🔳</div>
                    <div class="thumb">📦</div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info-box" data-id="<?= $product['id'] ?>" id="productInfoBox">
                <div class="product-category-tag"><?= htmlspecialchars($product['category_name'] ?? 'General') ?></div>
                <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
                <div class="product-rating">⭐⭐⭐⭐⭐ <span>4.9 (128 reviews)</span></div>
                <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                <p class="product-desc">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>

                <div class="product-meta">
                    <div class="meta-item">
                        <span class="meta-label">Status</span>
                        <?php if ($product['stock_quantity'] > 0): ?>
                            <span class="meta-value stock-in">✅ In Stock (<?= $product['stock_quantity'] ?> available)</span>
                        <?php else: ?>
                            <span class="meta-value stock-out" style="color:red;">❌ Out of Stock</span>
                        <?php endif; ?>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Seller</span>
                        <span class="meta-value"><?= htmlspecialchars($seller['full_name'] ?? 'Unknown Store') ?></span>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="qty-row">
                    <span class="qty-label">Quantity</span>
                    <div class="qty-control">
                        <button class="qty-btn" id="qtyMinus">−</button>
                        <span class="qty-val" id="qtyVal">1</span>
                        <button class="qty-btn" id="qtyPlus">+</button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-btns">
                    <button class="btn-add-cart" id="addCartBtn">🛒 Add to Cart</button>
                    <button class="btn-buy-now" id="buyNowBtn">⚡ Buy Now</button>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/product-details.js"></script>
</body>
</html>

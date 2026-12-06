<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/cart.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <nav>
        <a href="index.php?page=customer-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=products" class="nav-link">📦 Products</a>
        <a href="index.php?page=cart" class="nav-link active">🛒 My Cart</a>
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
        <h1 class="page-title">My Cart</h1>
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <div class="content">
        <div class="cart-layout">

            <!-- Cart Items -->
            <div class="cart-items">
                <div class="card">

                    <?php if (!empty($cart_items)): foreach ($cart_items as $item): ?>
                    <div class="cart-item" id="item<?= $item['id'] ?>">
                        <div class="item-img"><?= !empty($item['product_image']) ? '<img src="'.htmlspecialchars($item['product_image']).'" style="width:100%;height:100%;object-fit:cover;">' : '📦' ?></div>
                        <div class="item-info">
                            <div class="item-name"><?= htmlspecialchars($item['product_name']) ?></div>
                            <div class="item-price">$<?= number_format($item['product_price'], 2) ?></div>
                        </div>
                        <div class="item-qty">
                            <button class="qty-btn" onclick="changeQty(<?= $item['id'] ?>, -1, <?= $item['quantity'] ?>)">−</button>
                            <span class="qty-val" id="qty-item<?= $item['id'] ?>"><?= $item['quantity'] ?></span>
                            <button class="qty-btn" onclick="changeQty(<?= $item['id'] ?>, 1, <?= $item['quantity'] ?>)">+</button>
                        </div>
                        <div class="item-total" id="total-item<?= $item['id'] ?>">$<?= number_format($item['product_price'] * $item['quantity'], 2) ?></div>
                        <button class="remove-btn" onclick="removeItem(<?= $item['id'] ?>)">🗑️</button>
                    </div>
                    <?php endforeach; else: ?>
                        <p style="padding: 20px;">Your cart is empty.</p>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Order Summary -->
            <div class="cart-summary">
                <div class="card">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">$<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span id="shipping">$<?= number_format($shipping, 2) ?></span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span id="grandTotal">$<?= number_format($total, 2) ?></span>
                    </div>
                    <a href="index.php?page=checkout" class="btn-checkout">Proceed to Checkout</a>
                    <a href="index.php?page=products" class="continue-shopping">← Continue Shopping</a>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/cart.js"></script>
</body>
</html>

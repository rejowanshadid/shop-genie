<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/checkout.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <nav>
        <a href="index.php?page=customer-dashboard" class="nav-link">🏠 Dashboard</a>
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

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Checkout</h1>
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <div class="content">
        <div class="checkout-layout">

            <!-- Left: Forms -->
            <div class="checkout-forms">

                <!-- Shipping Info -->
                <div class="card">
                    <h3>📦 Shipping Information</h3>
                    <form id="checkoutForm" novalidate>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" id="fullName" placeholder="John Doe">
                                <span class="error-msg" id="nameErr"></span>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" id="emailField" placeholder="john@example.com">
                                <span class="error-msg" id="emailErr"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Street Address</label>
                            <input type="text" id="address" placeholder="123 Main Street">
                            <span class="error-msg" id="addressErr"></span>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" id="city" placeholder="Dhaka">
                            </div>
                            <div class="form-group">
                                <label>Zip Code</label>
                                <input type="text" id="zip" placeholder="1200">
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Payment Method -->
                <div class="card">
                    <h3>💳 Payment Method</h3>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment" value="card" checked>
                            <span>💳 Credit / Debit Card</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment" value="bkash">
                            <span>📱 bKash</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment" value="cod">
                            <span>💵 Cash on Delivery</span>
                        </label>
                    </div>

                    <!-- Card fields shown by default -->
                    <div id="cardFields" class="card-fields">
                        <div class="form-group">
                            <label>Card Number</label>
                            <input type="text" placeholder="1234 5678 9012 3456" maxlength="19">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Expiry Date</label>
                                <input type="text" placeholder="MM/YY" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label>CVV</label>
                                <input type="text" placeholder="123" maxlength="3">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right: Order Summary -->
            <div class="order-summary">
                <div class="card">
                    <h3>🧾 Order Summary</h3>
                    <div class="summary-items">
                        <?php if (!empty($cart_items)): foreach($cart_items as $item): ?>
                        <div class="sum-item">
                            <span><?= htmlspecialchars($item['product_name']) ?> × <?= $item['quantity'] ?></span>
                            <span>$<?= number_format($item['product_price'] * $item['quantity'], 2) ?></span>
                        </div>
                        <?php endforeach; else: ?>
                        <p>No items.</p>
                        <?php endif; ?>
                    </div>
                    <div class="sum-divider"></div>
                    <div class="sum-row"><span>Subtotal</span><span>$<?= number_format($subtotal, 2) ?></span></div>
                    <div class="sum-row"><span>Shipping</span><span>$<?= number_format($shipping, 2) ?></span></div>
                    <div class="sum-divider"></div>
                    <div class="sum-row sum-total"><span>Total</span><span>$<?= number_format($total, 2) ?></span></div>
                    <button class="btn-place-order" id="placeOrderBtn">✅ Place Order</button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Order Success Modal -->
<div class="modal-overlay" id="successModal" style="display:none;">
    <div class="modal">
        <div class="modal-icon">✅</div>
        <h3>Order Placed!</h3>
        <p>Your order has been placed successfully. You'll receive a confirmation soon.</p>
        <a href="index.php?page=orders" class="btn-view-orders">View My Orders</a>
    </div>
</div>

<script src="app/views/js/checkout.js"></script>
</body>
</html>

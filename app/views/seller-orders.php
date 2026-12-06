<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Orders – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/seller-orders.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Seller Panel</div>
    <nav>
        <a href="index.php?page=seller-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=seller-products" class="nav-link">📦 My Products</a>
        <a href="index.php?page=add-product" class="nav-link">➕ Add Product</a>
        <a href="index.php?page=seller-orders" class="nav-link active">📋 Orders</a>
        <a href="index.php?page=seller-profile" class="nav-link">👤 Profile</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Orders</h1>
    </div>

    <div class="content">
        <div class="card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): foreach ($orders as $order): ?>
                    <tr>
                        <td>#ORD-<?= htmlspecialchars($order['order_id']) ?></td>
                        <td><?= htmlspecialchars($order['customer_name'] ?? 'Unknown') ?></td>
                        <td><?= htmlspecialchars($order['product_name']) ?></td>
                        <td><?= $order['quantity'] ?></td>
                        <td>$<?= number_format($order['price'] * $order['quantity'], 2) ?></td>
                        <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                        <td>
                            <select class="status-select" onchange="updateOrderStatus(<?= $order['order_id'] ?>, this.value)">
                                <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="app/views/js/seller-orders.js"></script>
</body>
</html>

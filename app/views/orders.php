<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/orders.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <nav>
        <a href="index.php?page=customer-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=products" class="nav-link">📦 Products</a>
        <a href="index.php?page=cart" class="nav-link">🛒 My Cart</a>
        <a href="index.php?page=orders" class="nav-link active">📋 My Orders</a>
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
        <h1 class="page-title">My Orders</h1>
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <div class="content">

        <!-- Filter Tabs -->
        <div class="tab-row">
            <button class="tab active" data-tab="all">All Orders</button>
            <button class="tab" data-tab="processing">Processing</button>
            <button class="tab" data-tab="shipped">Shipped</button>
            <button class="tab" data-tab="delivered">Delivered</button>
        </div>

        <!-- Orders Table -->
        <div class="card">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): foreach ($orders as $order): ?>
                    <tr data-status="<?= htmlspecialchars($order['status']) ?>">
                        <td>#ORD-<?= htmlspecialchars($order['id']) ?></td>
                        <td>Order Items</td>
                        <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td>
                            <?php if ($order['status'] == 'delivered'): ?>
                                <span class="badge badge-green">Delivered</span>
                            <?php elseif ($order['status'] == 'shipped'): ?>
                                <span class="badge badge-blue">Shipped</span>
                            <?php elseif ($order['status'] == 'processing'): ?>
                                <span class="badge badge-yellow">Processing</span>
                            <?php else: ?>
                                <span class="badge badge-yellow"><?= ucfirst(htmlspecialchars($order['status'])) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><button class="btn-detail">View</button></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="6">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/orders.js"></script>
</body>
</html>

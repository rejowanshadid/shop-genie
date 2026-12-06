<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders – ShopGenie Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/admin-orders.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Admin Panel</div>
    <nav>
        <a href="index.php?page=admin-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=admin-products" class="nav-link">📦 Products</a>
        <a href="index.php?page=users" class="nav-link">👥 Users</a>
        <a href="index.php?page=sellers" class="nav-link">🏪 Sellers</a>
        <a href="index.php?page=admin-orders" class="nav-link active">📋 Orders</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Manage Orders</h1>
    </div>

    <div class="content">
        <div class="card">
            <div class="table-header">
                <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search orders…">
                <span class="total-count">Total: <strong>892</strong> orders</span>
            </div>
            <table class="data-table" id="ordersTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Seller</th>
                        <th>Product</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): foreach ($orders as $order): ?>
                    <tr>
                        <td>#ORD-<?= htmlspecialchars($order['id']) ?></td>
                        <td>User #<?= htmlspecialchars($order['user_id']) ?></td>
                        <td>Multiple</td>
                        <td>Order Items</td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                        <td>
                            <select class="status-select" onchange="updateOrderStatus(<?= $order['id'] ?>, this.value)">
                                <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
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

<div class="toast" id="toast"></div>
<script src="app/views/js/admin-orders.js"></script>
</body>
</html>

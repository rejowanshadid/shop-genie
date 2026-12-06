<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/admin-dashboard.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Admin Panel</div>
    <nav>
        <a href="index.php?page=admin-dashboard" class="nav-link active">🏠 Dashboard</a>
        <a href="index.php?page=admin-products" class="nav-link">📦 Products</a>
        <a href="index.php?page=users" class="nav-link">👥 Users</a>
        <a href="index.php?page=sellers" class="nav-link">🏪 Sellers</a>
        <a href="index.php?page=admin-orders" class="nav-link">📋 Orders</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Admin Dashboard</h1>
        <div class="topbar-right">Hi, <strong>Admin</strong> 🛡️</div>
    </div>

    <div class="content">

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div><div class="stat-num">1,248</div><div class="stat-label">Total Users</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏪</div>
                <div><div class="stat-num">84</div><div class="stat-label">Total Sellers</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div><div class="stat-num">3,560</div><div class="stat-label">Products</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div><div class="stat-num">892</div><div class="stat-label">Total Orders</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div><div class="stat-num">$48,200</div><div class="stat-label">Revenue</div></div>
            </div>
        </div>

        <div class="two-col">

            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Orders</h3>
                    <a href="index.php?page=admin-orders">View all →</a>
                </div>
                <table class="data-table">
                    <thead><tr><th>Order ID</th><th>Customer</th><th>Seller</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if(!empty($orders)): foreach($orders as $o): ?>
                        <tr>
                            <td>#ORD-<?= htmlspecialchars($o['id']) ?></td>
                            <td>User #<?= htmlspecialchars($o['user_id']) ?></td>
                            <td>Multiple</td>
                            <td>$<?= number_format($o['total_amount'], 2) ?></td>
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

            <!-- Right side -->
            <div class="right-col">
                <div class="card">
                    <div class="card-header"><h3>Recent Users</h3><a href="index.php?page=users">View all →</a></div>
                    <div class="user-list">
                        <?php if(!empty($users)): foreach($users as $u): ?>
                        <div class="user-row"><span>👤 <?= htmlspecialchars($u['full_name']) ?></span><span class="badge badge-green"><?= ucfirst($u['role']) ?></span></div>
                        <?php endforeach; else: ?>
                        <div class="user-row"><span>No users found.</span></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h3>Quick Actions</h3></div>
                    <div class="quick-actions">
                        <a href="index.php?page=users" class="action-btn">👥 Manage Users</a>
                        <a href="index.php?page=sellers" class="action-btn">🏪 Manage Sellers</a>
                        <a href="index.php?page=admin-products" class="action-btn">📦 Manage Products</a>
                        <a href="index.php?page=admin-orders" class="action-btn">📋 Manage Orders</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="app/views/js/admin-dashboard.js"></script>
</body>
</html>

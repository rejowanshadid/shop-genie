<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users – ShopGenie Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/users.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Admin Panel</div>
    <nav>
        <a href="index.php?page=admin-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=admin-products" class="nav-link">📦 Products</a>
        <a href="index.php?page=users" class="nav-link active">👥 Users</a>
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
        <h1 class="page-title">Manage Users</h1>
    </div>

    <div class="content">
        <div class="card">
            <div class="table-header">
                <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search users…">
                <span class="total-count">Total: <strong>1,248</strong> users</span>
            </div>
            <table class="data-table" id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['full_name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone'] ?? 'N/A') ?></td>
                        <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                        <td><span class="badge badge-green"><?= ucfirst($u['role']) ?></span></td>
                        <td class="actions">
                            <button class="btn-view-u" onclick="alert('Feature coming soon.')">View</button>
                            <button class="btn-block" onclick="alert('Feature coming soon.')">Block</button>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/users.js"></script>
</body>
</html>

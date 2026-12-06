<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellers – ShopGenie Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/sellers.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Admin Panel</div>
    <nav>
        <a href="index.php?page=admin-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=admin-products" class="nav-link">📦 Products</a>
        <a href="index.php?page=users" class="nav-link">👥 Users</a>
        <a href="index.php?page=sellers" class="nav-link active">🏪 Sellers</a>
        <a href="index.php?page=admin-orders" class="nav-link">📋 Orders</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Manage Sellers</h1>
    </div>

    <div class="content">
        <div class="card">
            <div class="table-header">
                <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search sellers…">
                <span class="total-count">Total: <strong>84</strong> sellers</span>
            </div>
            <table class="data-table" id="sellersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Seller Name</th>
                        <th>Store</th>
                        <th>Email</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($sellers)): foreach ($sellers as $s): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><?= htmlspecialchars($s['full_name']) ?></td>
                        <td><?= htmlspecialchars($s['full_name'] . ' Store') ?></td> <!-- Stub since no separate store field -->
                        <td><?= htmlspecialchars($s['email']) ?></td>
                        <td><?= $s['product_count'] ?></td>
                        <td><span class="badge badge-green">Approved</span></td> <!-- Status stub -->
                        <td class="actions">
                            <button class="btn-view-s" onclick="alert('Feature coming soon.')">View</button>
                            <button class="btn-suspend" onclick="alert('Feature coming soon.')">Suspend</button>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7">No sellers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/sellers.js"></script>
</body>
</html>

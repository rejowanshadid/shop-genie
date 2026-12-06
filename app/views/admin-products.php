<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products – ShopGenie Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/admin-products.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Admin Panel</div>
    <nav>
        <a href="index.php?page=admin-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=admin-products" class="nav-link active">📦 Products</a>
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
        <h1 class="page-title">Manage Products</h1>
    </div>

    <div class="content">
        <div class="card">
            <div class="table-header">
                <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search products…">
                <span class="total-count">Total: <strong>3,560</strong> products</span>
            </div>
            <table class="data-table" id="productsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Seller</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($products)): foreach($products as $p): ?>
                    <tr data-id="<?= $p['id'] ?>">
                        <td><?= $p['id'] ?></td>
                        <td>📦 <?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['seller_id']) ?></td> <!-- would need join to get seller name, keeping id for now -->
                        <td><?= htmlspecialchars($p['category_name'] ?? 'General') ?></td>
                        <td>$<?= number_format($p['price'], 2) ?></td>
                        <td><?= $p['stock_quantity'] ?></td>
                        <td>
                            <?php if ($p['stock_quantity'] > 5): ?>
                                <span class="badge badge-green">Active</span>
                            <?php elseif ($p['stock_quantity'] > 0): ?>
                                <span class="badge badge-yellow">Low Stock</span>
                            <?php else: ?>
                                <span class="badge badge-red">Out of Stock</span>
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <button class="btn-view-p" onclick="window.location.href='index.php?page=product-details&id=<?= $p['id'] ?>'">View</button>
                            <button class="btn-remove" onclick="removeProduct(<?= $p['id'] ?>)">Remove</button>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="8">No products found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/admin-products.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products – ShopGenie Seller</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/seller-products.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Seller Panel</div>
    <nav>
        <a href="index.php?page=seller-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=seller-products" class="nav-link active">📦 My Products</a>
        <a href="index.php?page=add-product" class="nav-link">➕ Add Product</a>
        <a href="index.php?page=seller-orders" class="nav-link">📋 Orders</a>
        <a href="index.php?page=seller-profile" class="nav-link">👤 Profile</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">My Products</h1>
        <a href="index.php?page=add-product" class="btn-add-product">➕ Add Product</a>
    </div>

    <div class="content">
        <div class="card">
            <div class="table-header">
                <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search products…">
            </div>
            <table class="data-table" id="productsTable">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($products)): foreach($products as $p): ?>
                    <tr data-id="<?= $p['id'] ?>">
                        <td>📦 <?= htmlspecialchars($p['name']) ?></td>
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
                            <button class="btn-edit" onclick="showToast('Edit feature available soon.')">Edit</button>
                            <button class="btn-delete" onclick="prepareDelete(<?= $p['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="6">No products found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal-overlay" id="deleteModal" style="display:none;">
    <div class="modal">
        <div class="modal-icon">⚠️</div>
        <h3>Delete Product?</h3>
        <p>Are you sure you want to delete this product? This action cannot be undone.</p>
        <div class="modal-btns">
            <button class="btn-cancel" id="cancelDelete">Cancel</button>
            <button class="btn-confirm-delete" id="confirmDelete">Yes, Delete</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/seller-products.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product – ShopGenie Seller</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/add-product.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Seller Panel</div>
    <nav>
        <a href="index.php?page=seller-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=seller-products" class="nav-link">📦 My Products</a>
        <a href="index.php?page=add-product" class="nav-link active">➕ Add Product</a>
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
        <h1 class="page-title">Add New Product</h1>
    </div>

    <div class="content">
        <div class="card">
            <form id="addProductForm" novalidate>

                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" id="productName" placeholder="Enter product name">
                        <span class="error-msg" id="nameErr"></span>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select id="productCategory">
                            <option value="">Select category</option>
                            <?php if (!empty($categories)): foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                        <span class="error-msg" id="catErr"></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Price ($) *</label>
                        <input type="number" id="productPrice" placeholder="0.00" min="0" step="0.01">
                        <span class="error-msg" id="priceErr"></span>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity *</label>
                        <input type="number" id="productStock" placeholder="0" min="0">
                        <span class="error-msg" id="stockErr"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Product Description *</label>
                    <textarea id="productDesc" rows="4" placeholder="Describe your product…"></textarea>
                    <span class="error-msg" id="descErr"></span>
                </div>

                <div class="form-group">
                    <label>Product Image</label>
                    <div class="file-upload" id="fileUpload">
                        <span>📷 Click to upload image</span>
                        <input type="file" id="productImage" accept="image/*" style="display:none;">
                    </div>
                    <p class="file-hint">JPG, PNG up to 5MB</p>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="window.location.href='index.php?page=seller-products'">Cancel</button>
                    <button type="submit" class="btn-submit">Add Product</button>
                </div>

            </form>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/add-product.js"></script>
</body>
</html>

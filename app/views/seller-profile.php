<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Profile – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/seller-profile.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <div class="sidebar-role">Seller Panel</div>
    <nav>
        <a href="index.php?page=seller-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=seller-products" class="nav-link">📦 My Products</a>
        <a href="index.php?page=add-product" class="nav-link">➕ Add Product</a>
        <a href="index.php?page=seller-orders" class="nav-link">📋 Orders</a>
        <a href="index.php?page=seller-profile" class="nav-link active">👤 Profile</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">Seller Profile</h1>
    </div>

    <div class="content">
        <div class="profile-grid">

            <!-- Personal Info -->
            <div class="card">
                <h3>👤 Personal Information</h3>
                <form id="profileForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" id="fullName" value="<?= htmlspecialchars($user['full_name']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" id="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="Phone number">
                    </div>
                    <button type="submit" class="btn-save">Save Changes</button>
                </form>
            </div>

            <!-- Store Info -->
            <div class="card">
                <h3>🏪 Store Information</h3>
                <form id="storeForm" novalidate>
                    <div class="form-group">
                        <label>Store Name</label>
                        <input type="text" id="storeName" value="TechHub Store">
                    </div>
                    <div class="form-group">
                        <label>Store Description</label>
                        <textarea id="storeDesc" rows="3" placeholder="Describe your store…">We sell premium electronics and gadgets.</textarea>
                    </div>
                    <div class="form-group">
                        <label>Store Address</label>
                        <input type="text" id="storeAddress" placeholder="Store address">
                    </div>
                    <button type="submit" class="btn-save">Save Store Info</button>
                </form>
            </div>

        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/seller-profile.js"></script>
</body>
</html>

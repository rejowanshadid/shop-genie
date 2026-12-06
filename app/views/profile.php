<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/profile.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <nav>
        <a href="index.php?page=customer-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=products" class="nav-link">📦 Products</a>
        <a href="index.php?page=cart" class="nav-link">🛒 My Cart</a>
        <a href="index.php?page=orders" class="nav-link">📋 My Orders</a>
        <a href="index.php?page=ai-shopper" class="nav-link">🤖 AI Shopper</a>
        <a href="index.php?page=profile" class="nav-link active">👤 Profile</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">My Profile</h1>
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <div class="content">
        <div class="profile-layout">

            <!-- Profile Info Card -->
            <div class="card">
                <div class="profile-top">
                    <div class="profile-avatar">👤</div>
                    <div class="profile-name-info">
                        <h2 id="displayName"><?= htmlspecialchars($user['full_name']) ?></h2>
                        <p><?= htmlspecialchars($user['email']) ?></p>
                        <span class="role-tag"><?= ucfirst($user['role']) ?></span>
                    </div>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <div class="card">
                <h3>Edit Profile</h3>
                <form id="profileForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" id="fullName" value="<?= htmlspecialchars($user['full_name']) ?>">
                            <span class="error-msg" id="nameErr"></span>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                            <span class="error-msg" id="emailErr"></span>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" id="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="Enter phone number">
                        </div>
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" id="dob" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Shipping Address</label>
                        <input type="text" id="address" placeholder="Enter your address">
                    </div>
                    <button type="submit" class="btn-save">Save Changes</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="card">
                <h3>Change Password</h3>
                <form id="passwordForm" novalidate>
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" id="currentPass" placeholder="Enter current password">
                        <span class="error-msg" id="currPassErr"></span>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" id="newPass" placeholder="New password">
                            <span class="error-msg" id="newPassErr"></span>
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" id="confirmPass" placeholder="Confirm password">
                            <span class="error-msg" id="confirmPassErr"></span>
                        </div>
                    </div>
                    <button type="submit" class="btn-save">Update Password</button>
                </form>
            </div>

        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
<script src="app/views/js/profile.js"></script>
</body>
</html>

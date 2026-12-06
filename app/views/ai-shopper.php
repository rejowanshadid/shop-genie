<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Shopper – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/ai-shopper.css">
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><span>🛍️</span><span>ShopGenie</span></div>
    <nav>
        <a href="index.php?page=customer-dashboard" class="nav-link">🏠 Dashboard</a>
        <a href="index.php?page=products" class="nav-link">📦 Products</a>
        <a href="index.php?page=cart" class="nav-link">🛒 My Cart</a>
        <a href="index.php?page=orders" class="nav-link">📋 My Orders</a>
        <a href="index.php?page=ai-shopper" class="nav-link active">🤖 AI Shopper</a>
        <a href="index.php?page=profile" class="nav-link">👤 Profile</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="index.php?page=logout" class="nav-link logout-link">🚪 Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <button class="menu-btn" id="menuBtn">☰</button>
        <h1 class="page-title">🤖 AI Shopper</h1>
        <div class="topbar-right">Hi, <strong>Customer</strong> 👤</div>
    </div>

    <div class="content">

        <!-- AI Header -->
        <div class="ai-header">
            <div class="ai-avatar">🤖</div>
            <div>
                <h2>ShopGenie AI Assistant</h2>
                <p>Ask me anything about products, gift ideas, recommendations, and more!</p>
            </div>
        </div>

        <!-- Chat Box -->
        <div class="chat-box" id="chatBox">
            <!-- Welcome message -->
            <div class="chat-msg ai-msg">
                <span class="msg-avatar">🤖</span>
                <div class="msg-bubble">
                    Hi! I'm your ShopGenie AI assistant. I can help you find the perfect product, suggest gift ideas, or recommend based on your budget. What are you looking for today?
                </div>
            </div>
        </div>

        <!-- Suggested Questions -->
        <div class="suggestions">
            <span class="suggest-label">Try asking:</span>
            <button class="suggest-btn" onclick="fillSuggestion(this)">What's a good gift for a 10-year-old?</button>
            <button class="suggest-btn" onclick="fillSuggestion(this)">Best laptop under $500?</button>
            <button class="suggest-btn" onclick="fillSuggestion(this)">Recommend wireless headphones</button>
            <button class="suggest-btn" onclick="fillSuggestion(this)">What's trending in electronics?</button>
        </div>

        <!-- Chat Input -->
        <div class="chat-input-row">
            <input type="text" id="chatInput" class="chat-input" placeholder="Type your question…">
            <button class="btn-send" id="sendBtn">Send ➤</button>
        </div>

    </div>
</div>

<script src="app/views/js/ai-shopper.js"></script>
</body>
</html>

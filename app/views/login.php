<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/login.css">
</head>
<body>

<div class="login-page">

    <!-- Left Side: Branding -->
    <div class="left-panel">
        <div class="brand">
            <div class="brand-logo">
                <span class="logo-icon">🛍️</span>
                <span class="logo-name">ShopGenie</span>
            </div>
            <h1 class="brand-heading">Shop Smarter with AI</h1>
            <p class="brand-desc">Your personal AI shopping assistant. Discover products, get recommendations, and shop with ease.</p>

            <ul class="brand-features">
                <li>🔍 AI-powered product search</li>
                <li>⭐ Smart personalized recommendations</li>
                <li>🛒 Easy cart and checkout</li>
                <li>📦 Real-time order tracking</li>
            </ul>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="right-panel">
        <div class="login-box">

            <div class="login-header">
                <h2>Welcome Back</h2>
                <p>Sign in to your ShopGenie account</p>
            </div>

            <form id="loginForm" novalidate>

                <!-- Email Field -->
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input
                        type="email"
                        id="loginEmail"
                        placeholder="Enter your email"
                        autocomplete="email"
                    >
                    <span class="error-msg" id="emailError"></span>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="loginPassword">
                        Password
                        <a href="#" id="forgotLink" class="forgot-link">Forgot password?</a>
                    </label>
                    <div class="password-field">
                        <input
                            type="password"
                            id="loginPassword"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                        >
                        <button type="button" id="togglePassword" class="toggle-btn" aria-label="Toggle password">
                            👁️
                        </button>
                    </div>
                    <span class="error-msg" id="passwordError"></span>
                </div>

                <!-- Remember Me -->
                <div class="form-check">
                    <input type="checkbox" id="rememberMe">
                    <label for="rememberMe">Remember me</label>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login" id="loginBtn">Sign In</button>

            </form>

            <!-- Divider -->
            <div class="divider">
                <span>or</span>
            </div>

            <!-- Google Login Button -->
            <button type="button" id="googleLoginBtn" class="btn-google">
                <!-- Google SVG Logo -->
                <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </button>

            <p class="register-link">
                Don't have an account? <a href="index.php?page=register">Create one</a>
            </p>

        </div>
    </div>

</div>

<!-- Simple toast message -->
<div class="toast" id="toast"></div>

<script src="app/views/js/login.js"></script>
</body>
</html>

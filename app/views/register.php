<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – ShopGenie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="app/views/css/register.css">
</head>
<body>

<div class="register-page">

    <!-- Left Side: Branding -->
    <div class="left-panel">
        <div class="brand">
            <div class="brand-logo">
                <span class="logo-icon">🛍️</span>
                <span class="logo-name">ShopGenie</span>
            </div>
            <h1 class="brand-heading">Join ShopGenie Today</h1>
            <p class="brand-desc">Create your free account and start your smart shopping journey powered by AI.</p>

            <ul class="brand-features">
                <li>🤖 AI personal shopping assistant</li>
                <li>🎯 Personalized product recommendations</li>
                <li>💰 Best deals and offers</li>
                <li>📦 Fast and reliable delivery</li>
            </ul>
        </div>
    </div>

    <!-- Right Side: Register Form -->
    <div class="right-panel">
        <div class="register-box">

            <div class="register-header">
                <h2>Create Account</h2>
                <p>Sign up to start shopping with ShopGenie</p>
            </div>

            <form id="registerForm" novalidate>

                <!-- Full Name -->
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input
                        type="text"
                        id="fullName"
                        placeholder="Enter your full name"
                        autocomplete="name"
                    >
                    <span class="error-msg" id="nameError"></span>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="regEmail">Email Address</label>
                    <input
                        type="email"
                        id="regEmail"
                        placeholder="Enter your email"
                        autocomplete="email"
                    >
                    <span class="error-msg" id="emailError"></span>
                </div>

                <!-- Phone (optional) -->
                <div class="form-group">
                    <label for="phone">Phone Number <span class="optional">(optional)</span></label>
                    <input
                        type="tel"
                        id="phone"
                        placeholder="Enter your phone number"
                        autocomplete="tel"
                    >
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <div class="password-field">
                        <input
                            type="password"
                            id="regPassword"
                            placeholder="Create a password (min 6 characters)"
                            autocomplete="new-password"
                        >
                        <button type="button" id="togglePassword" class="toggle-btn" aria-label="Toggle password">
                            👁️
                        </button>
                    </div>
                    <span class="error-msg" id="passwordError"></span>
                    <!-- Password strength indicator -->
                    <div class="strength-bar" id="strengthBar">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                    <span class="strength-label" id="strengthLabel"></span>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="password-field">
                        <input
                            type="password"
                            id="confirmPassword"
                            placeholder="Re-enter your password"
                            autocomplete="new-password"
                        >
                        <button type="button" id="toggleConfirm" class="toggle-btn" aria-label="Toggle confirm password">
                            👁️
                        </button>
                    </div>
                    <span class="error-msg" id="confirmError"></span>
                </div>

                <!-- Terms & Conditions -->
                <div class="form-check">
                    <input type="checkbox" id="agreeTerms">
                    <label for="agreeTerms">
                        I agree to the <a href="#" class="terms-link">Terms & Conditions</a>
                    </label>
                </div>
                <span class="error-msg" id="termsError"></span>

                <!-- Submit -->
                <button type="submit" class="btn-register" id="registerBtn">Create Account</button>

            </form>

            <!-- Divider -->
            <div class="divider">
                <span>or</span>
            </div>

            <!-- Google Register -->
            <button type="button" id="googleRegisterBtn" class="btn-google">
                <!-- Google SVG Logo -->
                <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </button>

            <p class="login-link">
                Already have an account? <a href="index.php?page=login">Sign in</a>
            </p>

        </div>
    </div>

</div>

<!-- Toast message -->
<div class="toast" id="toast"></div>

<script src="app/views/js/register.js"></script>
</body>
</html>

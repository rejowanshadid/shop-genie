// login.js – ShopGenie Login Page
// Handles: form validation, password toggle, fake login, toast message

'use strict';

// ---- Demo Accounts (frontend only) ----
const accounts = [
    { email: 'customer@shopgenie.com', password: '123456', redirect: 'customer-dashboard.php' },
    { email: 'seller@shopgenie.com',   password: '123456', redirect: 'seller-dashboard.php'   },
    { email: 'admin@shopgenie.com',    password: '123456', redirect: 'admin-dashboard.php'    }
];

// ---- Get elements ----
const loginForm      = document.getElementById('loginForm');
const emailInput     = document.getElementById('loginEmail');
const passwordInput  = document.getElementById('loginPassword');
const emailError     = document.getElementById('emailError');
const passwordError  = document.getElementById('passwordError');
const loginBtn       = document.getElementById('loginBtn');
const togglePassword = document.getElementById('togglePassword');
const forgotLink     = document.getElementById('forgotLink');
const googleLoginBtn = document.getElementById('googleLoginBtn');
const toast          = document.getElementById('toast');

// ---- Show a toast notification ----
function showToast(message) {
    toast.textContent = message;
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// ---- Simple email format check ----
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// ---- Password visibility toggle ----
togglePassword.addEventListener('click', function () {
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        this.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        this.textContent = '👁️';
    }
});

// ---- Forgot password link (simple toast for now) ----
forgotLink.addEventListener('click', function (e) {
    e.preventDefault();
    showToast('Password reset is not available in this demo.');
});

// ---- Google login (demo only – no real OAuth) ----
googleLoginBtn.addEventListener('click', function () {
    showToast('Google login is not available in this demo.');
});

// ---- Form submit ----
loginForm.addEventListener('submit', function (e) {
    e.preventDefault();

    // Clear previous errors
    emailError.textContent    = '';
    passwordError.textContent = '';

    const email    = emailInput.value.trim();
    const password = passwordInput.value;
    let   valid    = true;

    // Validate email
    if (email === '') {
        emailError.textContent = 'Please enter your email address.';
        valid = false;
    } else if (!isValidEmail(email)) {
        emailError.textContent = 'Please enter a valid email address.';
        valid = false;
    }

    // Validate password
    if (password === '') {
        passwordError.textContent = 'Please enter your password.';
        valid = false;
    } else if (password.length < 6) {
        passwordError.textContent = 'Password must be at least 6 characters.';
        valid = false;
    }

    if (!valid) return;

    loginBtn.textContent = 'Signing in…';
    loginBtn.disabled    = true;

    fetch('index.php?page=login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ email: email, password: password })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Login successful! Redirecting…');
            setTimeout(function () {
                window.location.href = data.redirect;
            }, 1200);
        } else {
            loginBtn.textContent = 'Sign In';
            loginBtn.disabled    = false;
            if (data.errors) {
                if (data.errors.email) emailError.textContent = data.errors.email;
                if (data.errors.password) passwordError.textContent = data.errors.password;
                if (data.errors.general) showToast(data.errors.general);
            } else {
                showToast('Login failed. Please check your credentials.');
            }
        }
    })
    .catch(error => {
        loginBtn.textContent = 'Sign In';
        loginBtn.disabled    = false;
        showToast('An error occurred. Please try again.');
        console.error(error);
    });
});

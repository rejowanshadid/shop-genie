// register.js – ShopGenie Register Page
// Handles: form validation, password toggle,
//          password strength indicator, fake registration, toast

'use strict';

// ---- Get elements ----
const registerForm   = document.getElementById('registerForm');
const fullNameInput  = document.getElementById('fullName');
const emailInput     = document.getElementById('regEmail');
const passwordInput  = document.getElementById('regPassword');
const confirmInput   = document.getElementById('confirmPassword');
const agreeCheckbox  = document.getElementById('agreeTerms');
const registerBtn    = document.getElementById('registerBtn');
const togglePassword = document.getElementById('togglePassword');
const toggleConfirm  = document.getElementById('toggleConfirm');
const googleRegBtn   = document.getElementById('googleRegisterBtn');
const toast          = document.getElementById('toast');

// Error message spans
const nameError     = document.getElementById('nameError');
const emailError    = document.getElementById('emailError');
const passwordError = document.getElementById('passwordError');
const confirmError  = document.getElementById('confirmError');
const termsError    = document.getElementById('termsError');

// Password strength elements
const strengthFill  = document.getElementById('strengthFill');
const strengthLabel = document.getElementById('strengthLabel');

// ---- Show toast notification ----
function showToast(message) {
    toast.textContent = message;
    toast.classList.add('show');
    setTimeout(function () {
        toast.classList.remove('show');
    }, 3000);
}

// ---- Simple email format check ----
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// ---- Password strength checker ----
// Weak = less than 6 chars
// Fair = letters + numbers OR 8+ chars
// Strong = letters + numbers + special char + 8+ chars
function getPasswordStrength(password) {
    if (password.length < 6) return 0;
    var hasLetter  = /[a-zA-Z]/.test(password);
    var hasNumber  = /[0-9]/.test(password);
    var hasSpecial = /[^a-zA-Z0-9]/.test(password);
    if (hasLetter && hasNumber && hasSpecial && password.length >= 8) return 2; // Strong
    if ((hasLetter && hasNumber) || password.length >= 8) return 1;             // Fair
    return 0;                                                                    // Weak
}

// Update the strength bar as the user types the password
passwordInput.addEventListener('input', function () {
    var password = this.value;

    if (password.length === 0) {
        strengthFill.style.width = '0%';
        strengthLabel.textContent = '';
        return;
    }

    var strength = getPasswordStrength(password);

    if (strength === 0) {
        strengthFill.style.width      = '33%';
        strengthFill.style.background = '#dc2626'; // red
        strengthLabel.textContent     = 'Weak password';
    } else if (strength === 1) {
        strengthFill.style.width      = '66%';
        strengthFill.style.background = '#f59e0b'; // yellow
        strengthLabel.textContent     = 'Fair password';
    } else {
        strengthFill.style.width      = '100%';
        strengthFill.style.background = '#16a34a'; // green
        strengthLabel.textContent     = 'Strong password';
    }
});

// ---- Toggle password visibility ----
togglePassword.addEventListener('click', function () {
    if (passwordInput.type === 'password') {
        passwordInput.type    = 'text';
        this.textContent = '🙈';
    } else {
        passwordInput.type    = 'password';
        this.textContent = '👁️';
    }
});

// ---- Toggle confirm password visibility ----
toggleConfirm.addEventListener('click', function () {
    if (confirmInput.type === 'password') {
        confirmInput.type    = 'text';
        this.textContent = '🙈';
    } else {
        confirmInput.type    = 'password';
        this.textContent = '👁️';
    }
});

// ---- Google register (demo only) ----
googleRegBtn.addEventListener('click', function () {
    showToast('Google sign-up is not available in this demo.');
});

// ---- Form submit ----
registerForm.addEventListener('submit', function (e) {
    e.preventDefault();

    // Clear previous errors
    nameError.textContent     = '';
    emailError.textContent    = '';
    passwordError.textContent = '';
    confirmError.textContent  = '';
    termsError.textContent    = '';

    var name     = fullNameInput.value.trim();
    var email    = emailInput.value.trim();
    var password = passwordInput.value;
    var confirm  = confirmInput.value;
    var agreed   = agreeCheckbox.checked;
    var valid    = true;

    // Validate full name
    if (name === '') {
        nameError.textContent = 'Please enter your full name.';
        valid = false;
    } else if (name.length < 2) {
        nameError.textContent = 'Name must be at least 2 characters.';
        valid = false;
    }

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
        passwordError.textContent = 'Please create a password.';
        valid = false;
    } else if (password.length < 6) {
        passwordError.textContent = 'Password must be at least 6 characters.';
        valid = false;
    }

    // Validate confirm password
    if (confirm === '') {
        confirmError.textContent = 'Please confirm your password.';
        valid = false;
    } else if (confirm !== password) {
        confirmError.textContent = 'Passwords do not match.';
        valid = false;
    }

    // Validate terms agreement
    if (!agreed) {
        termsError.textContent = 'You must agree to the Terms & Conditions.';
        valid = false;
    }

    if (!valid) return;

    registerBtn.textContent = 'Creating account…';
    registerBtn.disabled    = true;

    fetch('index.php?page=register', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            full_name: name,
            email: email,
            password: password
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Account created! Redirecting to dashboard…');
            setTimeout(function () {
                window.location.href = data.redirect || 'customer-dashboard.php';
            }, 1300);
        } else {
            registerBtn.textContent = 'Create Account';
            registerBtn.disabled    = false;
            if (data.errors) {
                if (data.errors.full_name) nameError.textContent = data.errors.full_name;
                if (data.errors.email) emailError.textContent = data.errors.email;
                if (data.errors.password) passwordError.textContent = data.errors.password;
                if (data.errors.general) showToast(data.errors.general);
            } else {
                showToast('Registration failed. Please check your details.');
            }
        }
    })
    .catch(error => {
        registerBtn.textContent = 'Create Account';
        registerBtn.disabled    = false;
        showToast('An error occurred. Please try again.');
        console.error(error);
    });
});

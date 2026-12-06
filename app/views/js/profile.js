// profile.js – ShopGenie
var menuBtn = document.getElementById('menuBtn');
var sidebar = document.getElementById('sidebar');
var toast   = document.getElementById('toast');

function showToast(msg) {
    toast.textContent = msg;
    toast.classList.add('show');
    setTimeout(function() { toast.classList.remove('show'); }, 2500);
}

menuBtn.addEventListener('click', function() { sidebar.classList.toggle('open'); });
document.addEventListener('click', function(e) {
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn)
        sidebar.classList.remove('open');
});

// Edit profile form
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var name  = document.getElementById('fullName').value.trim();
    var email = document.getElementById('email').value.trim();
    document.getElementById('nameErr').textContent  = '';
    document.getElementById('emailErr').textContent = '';
    var valid = true;
    if (!name)  { document.getElementById('nameErr').textContent = 'Name is required.'; valid = false; }
    if (!email) { document.getElementById('emailErr').textContent = 'Email is required.'; valid = false; }
    if (!valid) return;
    
    fetch('index.php?page=profile', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            action: 'update_profile',
            full_name: name,
            phone: document.getElementById('phone').value
        })
    }).then(res => res.json()).then(data => {
        if (data.success) {
            document.getElementById('displayName').textContent = name;
            showToast('Profile updated successfully!');
        } else {
            showToast(data.message || 'Update failed');
        }
    }).catch(() => showToast('Network error'));
});

// Change password form
document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var curr    = document.getElementById('currentPass').value;
    var newPass = document.getElementById('newPass').value;
    var confirm = document.getElementById('confirmPass').value;
    document.getElementById('currPassErr').textContent    = '';
    document.getElementById('newPassErr').textContent     = '';
    document.getElementById('confirmPassErr').textContent = '';
    var valid = true;
    if (!curr)               { document.getElementById('currPassErr').textContent = 'Current password is required.'; valid = false; }
    if (newPass.length < 6)  { document.getElementById('newPassErr').textContent = 'Password must be at least 6 characters.'; valid = false; }
    if (newPass !== confirm)  { document.getElementById('confirmPassErr').textContent = 'Passwords do not match.'; valid = false; }
    if (!valid) return;
    
    fetch('index.php?page=profile', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            action: 'update_password',
            current: curr,
            new: newPass
        })
    }).then(res => res.json()).then(data => {
        if (data.success) {
            showToast('Password updated successfully!');
            document.getElementById('passwordForm').reset();
        } else {
            showToast(data.message || 'Update failed');
        }
    }).catch(() => showToast('Network error'));
});

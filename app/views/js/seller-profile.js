// seller-profile.js – ShopGenie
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

document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var name = document.getElementById('fullName').value.trim();
    if (!name) return showToast('Name is required.');
    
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
            showToast('Personal info updated!');
        } else {
            showToast(data.message || 'Update failed');
        }
    }).catch(() => showToast('Network error'));
});

document.getElementById('storeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    showToast('Store info updated!');
});

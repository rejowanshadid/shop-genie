// users.js – ShopGenie Admin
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

// Search
document.getElementById('searchInput').addEventListener('input', function() {
    var q = this.value.toLowerCase();
    document.querySelectorAll('#usersTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});

document.querySelectorAll('.btn-view-u').forEach(function(btn) {
    btn.addEventListener('click', function() { showToast('User details will be available with the backend.'); });
});

document.querySelectorAll('.btn-block').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var badge = this.closest('tr').querySelector('.badge');
        badge.textContent = 'Inactive';
        badge.className = 'badge badge-yellow';
        showToast('User blocked.');
    });
});

document.querySelectorAll('.btn-unblock').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var badge = this.closest('tr').querySelector('.badge');
        badge.textContent = 'Active';
        badge.className = 'badge badge-green';
        showToast('User unblocked.');
    });
});

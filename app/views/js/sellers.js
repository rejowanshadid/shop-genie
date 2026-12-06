// sellers.js – ShopGenie Admin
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

document.getElementById('searchInput').addEventListener('input', function() {
    var q = this.value.toLowerCase();
    document.querySelectorAll('#sellersTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});

document.querySelectorAll('.btn-view-s').forEach(function(btn) {
    btn.addEventListener('click', function() { showToast('Seller details will be available with the backend.'); });
});

document.querySelectorAll('.btn-suspend').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var badge = this.closest('tr').querySelector('.badge');
        badge.textContent = 'Suspended';
        badge.className = 'badge badge-red';
        showToast('Seller suspended.');
    });
});

document.querySelectorAll('.btn-approve').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var badge = this.closest('tr').querySelector('.badge');
        badge.textContent = 'Approved';
        badge.className = 'badge badge-green';
        showToast('Seller approved!');
    });
});

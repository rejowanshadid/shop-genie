// customer-dashboard.js – ShopGenie
// Simple interactions: mobile menu toggle, add to cart, toast

var toast   = document.getElementById('toast');
var menuBtn = document.getElementById('menuBtn');
var sidebar = document.getElementById('sidebar');

// Show a toast message
function showToast(msg) {
    toast.textContent = msg;
    toast.classList.add('show');
    setTimeout(function() { toast.classList.remove('show'); }, 2500);
}

// Mobile menu toggle
menuBtn.addEventListener('click', function() {
    sidebar.classList.toggle('open');
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    if (sidebar.classList.contains('open') &&
        !sidebar.contains(e.target) &&
        e.target !== menuBtn) {
        sidebar.classList.remove('open');
    }
});

// Add to cart buttons
var addBtns = document.querySelectorAll('.btn-add');
addBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
        showToast('Item added to cart!');
    });
});

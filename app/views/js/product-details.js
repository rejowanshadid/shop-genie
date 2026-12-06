// product-details.js – ShopGenie
var toast   = document.getElementById('toast');
var menuBtn = document.getElementById('menuBtn');
var sidebar = document.getElementById('sidebar');
var qtyVal  = document.getElementById('qtyVal');
var qty = 1;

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

// Quantity controls
document.getElementById('qtyMinus').addEventListener('click', function() {
    if (qty > 1) { qty--; qtyVal.textContent = qty; }
});
document.getElementById('qtyPlus').addEventListener('click', function() {
    if (qty < 10) { qty++; qtyVal.textContent = qty; }
});

// Add to cart
document.getElementById('addCartBtn').addEventListener('click', function() {
    var productId = document.getElementById('productInfoBox').getAttribute('data-id');
    fetch('index.php?page=cart', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ action: 'add', product_id: productId, quantity: qty })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(qty + ' item(s) added to cart!');
        } else {
            showToast(data.message || 'Error adding to cart.');
        }
    })
    .catch(() => showToast('Network error'));
});

// Buy now
document.getElementById('buyNowBtn').addEventListener('click', function() {
    var productId = document.getElementById('productInfoBox').getAttribute('data-id');
    fetch('index.php?page=cart', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ action: 'add', product_id: productId, quantity: qty })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'index.php?page=checkout';
        } else {
            showToast(data.message || 'Error adding to cart.');
        }
    })
    .catch(() => showToast('Network error'));
});

// Thumbnail click
document.querySelectorAll('.thumb').forEach(function(thumb) {
    thumb.addEventListener('click', function() {
        document.querySelectorAll('.thumb').forEach(function(t) { t.classList.remove('active'); });
        this.classList.add('active');
    });
});

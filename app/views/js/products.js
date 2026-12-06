// products.js – ShopGenie Products Page
// Handles: search filter, category filter, sort, add to cart, mobile menu

var toast          = document.getElementById('toast');
var menuBtn        = document.getElementById('menuBtn');
var sidebar        = document.getElementById('sidebar');
var searchInput    = document.getElementById('searchInput');
var categoryFilter = document.getElementById('categoryFilter');
var priceFilter    = document.getElementById('priceFilter');
var sortFilter     = document.getElementById('sortFilter');
var productGrid    = document.getElementById('productGrid');
var noResults      = document.getElementById('noResults');

function showToast(msg) {
    toast.textContent = msg;
    toast.classList.add('show');
    setTimeout(function() { toast.classList.remove('show'); }, 2500);
}

// Mobile menu
menuBtn.addEventListener('click', function() { sidebar.classList.toggle('open'); });
document.addEventListener('click', function(e) {
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn) {
        sidebar.classList.remove('open');
    }
});

// Add to cart buttons
document.querySelectorAll('.btn-add').forEach(function(btn) {
    btn.addEventListener('click', function() { 
        var productId = this.getAttribute('data-id');
        fetch('index.php?page=cart', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'add', product_id: productId, quantity: 1 })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) showToast('Item added to cart!');
            else showToast(data.message || 'Error adding item');
        })
        .catch(() => showToast('Error adding item'));
    });
});

// Filter products by search text and category
function filterProducts() {
    var search   = searchInput.value.toLowerCase();
    var category = categoryFilter.value;
    var priceRange = priceFilter.value;
    var cards    = productGrid.querySelectorAll('.product-card');
    var visible  = 0;

    cards.forEach(function(card) {
        var name     = card.querySelector('.product-name').textContent.toLowerCase();
        var cardCat  = card.getAttribute('data-category');
        var cardPrice = parseFloat(card.getAttribute('data-price'));

        var matchSearch   = name.includes(search);
        var matchCategory = (category === '' || cardCat === category);
        var matchPrice    = true;

        if (priceRange === '0-50')   matchPrice = cardPrice <= 50;
        if (priceRange === '50-200') matchPrice = cardPrice > 50 && cardPrice <= 200;
        if (priceRange === '200-500')matchPrice = cardPrice > 200 && cardPrice <= 500;
        if (priceRange === '500+')   matchPrice = cardPrice > 500;

        if (matchSearch && matchCategory && matchPrice) {
            card.style.display = '';
            visible++;
        } else {
            card.style.display = 'none';
        }
    });

    noResults.style.display = visible === 0 ? 'block' : 'none';
}

searchInput.addEventListener('input', filterProducts);
categoryFilter.addEventListener('change', filterProducts);
priceFilter.addEventListener('change', filterProducts);
sortFilter.addEventListener('change', filterProducts);

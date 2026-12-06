// add-product.js – ShopGenie
var menuBtn = document.getElementById('menuBtn');
var sidebar = document.getElementById('sidebar');
var toast   = document.getElementById('toast');
var fileUpload = document.getElementById('fileUpload');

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

// Click file upload area to trigger file input
fileUpload.addEventListener('click', function() {
    document.getElementById('productImage').click();
});

document.getElementById('productImage').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        fileUpload.querySelector('span').textContent = '✅ ' + this.files[0].name;
    }
});

// Form validation
document.getElementById('addProductForm').addEventListener('submit', function(e) {
    e.preventDefault();

    var name  = document.getElementById('productName').value.trim();
    var cat   = document.getElementById('productCategory').value;
    var price = document.getElementById('productPrice').value;
    var stock = document.getElementById('productStock').value;
    var desc  = document.getElementById('productDesc').value.trim();

    document.getElementById('nameErr').textContent  = '';
    document.getElementById('catErr').textContent   = '';
    document.getElementById('priceErr').textContent = '';
    document.getElementById('stockErr').textContent = '';
    document.getElementById('descErr').textContent  = '';

    var valid = true;
    if (!name)          { document.getElementById('nameErr').textContent  = 'Product name is required.'; valid = false; }
    if (!cat)           { document.getElementById('catErr').textContent   = 'Please select a category.'; valid = false; }
    if (!price || price <= 0) { document.getElementById('priceErr').textContent = 'Enter a valid price.'; valid = false; }
    if (stock === '')   { document.getElementById('stockErr').textContent = 'Stock quantity is required.'; valid = false; }
    if (!desc)          { document.getElementById('descErr').textContent  = 'Product description is required.'; valid = false; }

    if (!valid) return;

    fetch('index.php?page=add-product', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            name: name,
            category_id: cat,
            price: price,
            stock: stock,
            description: desc
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Product added successfully!');
            setTimeout(function() { window.location.href = 'index.php?page=seller-products'; }, 1500);
        } else {
            showToast(data.message || 'Error adding product.');
            if (data.errors) {
                if (data.errors.name) document.getElementById('nameErr').textContent = data.errors.name;
                if (data.errors.category_id) document.getElementById('catErr').textContent = data.errors.category_id;
                if (data.errors.price) document.getElementById('priceErr').textContent = data.errors.price;
                if (data.errors.stock) document.getElementById('stockErr').textContent = data.errors.stock;
                if (data.errors.description) document.getElementById('descErr').textContent = data.errors.description;
            }
        }
    })
    .catch(() => showToast('Network error occurred.'));
});

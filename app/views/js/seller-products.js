// seller-products.js – ShopGenie
var menuBtn     = document.getElementById('menuBtn');
var sidebar     = document.getElementById('sidebar');
var toast       = document.getElementById('toast');
var deleteModal = document.getElementById('deleteModal');
var rowToDelete = null;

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

// Search filter
document.getElementById('searchInput').addEventListener('input', function() {
    var query = this.value.toLowerCase();
    document.querySelectorAll('#productsTable tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
});

// Edit buttons
document.querySelectorAll('.btn-edit').forEach(function(btn) {
    btn.addEventListener('click', function() {
        showToast('Edit feature will be available with the backend.');
    });
});

var productToDeleteId = null;

function prepareDelete(id) {
    productToDeleteId = id;
    deleteModal.style.display = 'flex';
}

document.getElementById('cancelDelete').addEventListener('click', function() {
    deleteModal.style.display = 'none';
    productToDeleteId = null;
});

document.getElementById('confirmDelete').addEventListener('click', function() {
    if (productToDeleteId) {
        fetch('index.php?page=seller-products', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'delete', id: productToDeleteId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                showToast(data.message || 'Error deleting product');
            }
        });
    }
    deleteModal.style.display = 'none';
});

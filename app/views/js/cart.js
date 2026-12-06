// cart.js – ShopGenie Cart Page
var toast   = document.getElementById('toast');
var menuBtn = document.getElementById('menuBtn');
var sidebar = document.getElementById('sidebar');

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

function changeQty(itemId, delta, currentQty) {
    var newQty = currentQty + delta;
    if (newQty < 1) return;
    
    fetch('index.php?page=cart', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ action: 'update', id: itemId, quantity: newQty })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) window.location.reload();
        else showToast(data.message || 'Error updating cart');
    });
}

function removeItem(itemId) {
    fetch('index.php?page=cart', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ action: 'remove', id: itemId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) window.location.reload();
        else showToast('Error removing item');
    });
}

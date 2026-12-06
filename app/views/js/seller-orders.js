// seller-orders.js – ShopGenie
var menuBtn = document.getElementById('menuBtn');
var sidebar = document.getElementById('sidebar');
menuBtn.addEventListener('click', function() { sidebar.classList.toggle('open'); });
document.addEventListener('click', function(e) {
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn)
        sidebar.classList.remove('open');
});

function updateOrderStatus(orderId, status) {
    fetch('index.php?page=seller-orders', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ action: 'update_status', order_id: orderId, status: status })
    }).then(res => res.json()).then(data => {
        if (data.success) {
            alert('Order status updated.');
        } else {
            alert(data.message || 'Failed to update order.');
        }
    }).catch(err => {
        console.error(err);
        alert('Network error.');
    });
}

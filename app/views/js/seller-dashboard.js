// seller-dashboard.js – ShopGenie
var menuBtn = document.getElementById('menuBtn');
var sidebar = document.getElementById('sidebar');
menuBtn.addEventListener('click', function() { sidebar.classList.toggle('open'); });
document.addEventListener('click', function(e) {
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn)
        sidebar.classList.remove('open');
});

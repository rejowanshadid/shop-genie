// checkout.js – ShopGenie
var menuBtn       = document.getElementById('menuBtn');
var sidebar       = document.getElementById('sidebar');
var placeOrderBtn = document.getElementById('placeOrderBtn');
var successModal  = document.getElementById('successModal');
var paymentRadios = document.querySelectorAll('input[name="payment"]');
var cardFields    = document.getElementById('cardFields');

menuBtn.addEventListener('click', function() { sidebar.classList.toggle('open'); });
document.addEventListener('click', function(e) {
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn)
        sidebar.classList.remove('open');
});

// Show/hide card fields based on payment method
paymentRadios.forEach(function(radio) {
    radio.addEventListener('change', function() {
        cardFields.style.display = this.value === 'card' ? 'block' : 'none';
    });
});

// Place order button
placeOrderBtn.addEventListener('click', function() {
    var name    = document.getElementById('fullName').value.trim();
    var email   = document.getElementById('emailField').value.trim();
    var address = document.getElementById('address').value.trim();

    document.getElementById('nameErr').textContent    = '';
    document.getElementById('emailErr').textContent   = '';
    document.getElementById('addressErr').textContent = '';

    var valid = true;
    if (!name)    { document.getElementById('nameErr').textContent = 'Name is required.'; valid = false; }
    if (!email)   { document.getElementById('emailErr').textContent = 'Email is required.'; valid = false; }
    if (!address) { document.getElementById('addressErr').textContent = 'Address is required.'; valid = false; }

    if (!valid) return;

    var city = document.getElementById('city').value.trim();
    var zip = document.getElementById('zip').value.trim();
    var payment = document.querySelector('input[name="payment"]:checked').value;

    placeOrderBtn.textContent = 'Processing...';
    placeOrderBtn.disabled = true;

    fetch('index.php?page=checkout', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            name: name,
            email: email,
            address: address,
            city: city,
            zip: zip,
            payment: payment
        })
    })
    .then(res => res.json())
    .then(data => {
        placeOrderBtn.textContent = '✅ Place Order';
        placeOrderBtn.disabled = false;
        
        if (data.success) {
            successModal.style.display = 'flex';
        } else {
            alert(data.message || 'Error processing order.');
            if (data.errors) {
                if (data.errors.name) document.getElementById('nameErr').textContent = data.errors.name;
                if (data.errors.email) document.getElementById('emailErr').textContent = data.errors.email;
                if (data.errors.address) document.getElementById('addressErr').textContent = data.errors.address;
            }
        }
    })
    .catch(err => {
        placeOrderBtn.textContent = '✅ Place Order';
        placeOrderBtn.disabled = false;
        alert('A network error occurred.');
    });
});

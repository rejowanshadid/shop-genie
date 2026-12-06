(function () {
    var config = window.ShopGenieAiChat;
    var toggle = document.getElementById('aiChatToggle');
    var widget = document.getElementById('aiChatWidget');
    var close = document.getElementById('aiChatClose');
    var form = document.getElementById('aiChatForm');
    var input = document.getElementById('aiChatInput');
    var messages = document.getElementById('aiChatMessages');
    var submit = form.querySelector('button');
    var history = [];

    function setOpen(open) { widget.classList.toggle('open', open); widget.setAttribute('aria-hidden', String(!open)); toggle.setAttribute('aria-expanded', String(open)); if (open) input.focus(); }
    function addMessage(text, role, loading) { var row = document.createElement('div'); row.className = 'ai-chat-message ' + role + (loading ? ' ai-chat-loading' : ''); if (role === 'ai') { var icon = document.createElement('span'); icon.textContent = '✦'; row.appendChild(icon); } var bubble = document.createElement('p'); bubble.textContent = text; row.appendChild(bubble); messages.appendChild(row); messages.scrollTop = messages.scrollHeight; return row; }
    function addProducts(products) { if (!products || !products.length) return; var list = document.createElement('div'); list.className = 'ai-chat-products'; products.forEach(function (product) { var item = document.createElement('a'); item.className = 'ai-chat-product'; item.href = product.url; item.textContent = product.name + ' — $' + product.price; var details = document.createElement('small'); details.textContent = product.category + ' · ' + product.availability; item.appendChild(details); list.appendChild(item); }); messages.appendChild(list); messages.scrollTop = messages.scrollHeight; }
    toggle.addEventListener('click', function () { setOpen(!widget.classList.contains('open')); }); close.addEventListener('click', function () { setOpen(false); });
    if (new URLSearchParams(window.location.search).get('ai_chat') === 'open') setOpen(true);
    form.addEventListener('submit', function (event) { event.preventDefault(); var text = input.value.trim(); if (!text || submit.disabled) return; addMessage(text, 'user'); history.push({role:'user', content:text}); input.value = ''; submit.disabled = true; var loading = addMessage('Finding the best match…', 'ai', true); fetch(config.endpoint, {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-Token':config.csrfToken}, body:JSON.stringify({message:text, history:history.slice(0, -1)})}).then(function (response) { return response.json().then(function (data) { if (!response.ok || !data.success) { if (data.debug && window.console) console.warn('ShopGenie AI diagnostic:', data.debug); throw new Error(data.message || 'Unable to send your message.'); } return data; }); }).then(function (data) { loading.remove(); addMessage(data.reply, 'ai'); history.push({role:'assistant', content:data.reply}); addProducts(data.products); }).catch(function (error) { loading.remove(); addMessage(error.message || 'Something went wrong. Please try again.', 'ai'); }).finally(function () { submit.disabled = false; input.focus(); }); });
}());

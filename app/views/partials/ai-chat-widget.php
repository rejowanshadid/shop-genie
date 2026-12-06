<link rel="stylesheet" href="app/views/css/ai-chat-widget.css">
<button class="ai-chat-toggle" id="aiChatToggle" type="button" aria-label="Open ShopGenie AI assistant" aria-expanded="false">✦</button>
<section class="ai-chat-widget" id="aiChatWidget" aria-label="ShopGenie AI assistant" aria-hidden="true">
    <header class="ai-chat-header"><div><strong>ShopGenie AI</strong><span>Product help, powered by live catalog data</span></div><button id="aiChatClose" type="button" aria-label="Close chat">×</button></header>
    <div class="ai-chat-messages" id="aiChatMessages" aria-live="polite"><div class="ai-chat-message ai"><span>✦</span><p>Hi! I can help you find products by name, category, budget, or availability.</p></div></div>
    <form class="ai-chat-form" id="aiChatForm"><label class="sr-only" for="aiChatInput">Ask about ShopGenie products</label><input id="aiChatInput" type="text" maxlength="1000" placeholder="Ask about products…" autocomplete="off"><button type="submit">Send</button></form>
</section>
<script>window.ShopGenieAiChat = { csrfToken: '{{AI_CHAT_CSRF_TOKEN}}', endpoint: 'index.php?page=ai-chat' };</script>
<script src="app/views/js/ai-chat-widget.js"></script>

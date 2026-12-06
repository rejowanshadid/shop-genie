// ai-shopper.js – ShopGenie AI Chat (static demo responses)
var menuBtn   = document.getElementById('menuBtn');
var sidebar   = document.getElementById('sidebar');
var chatBox   = document.getElementById('chatBox');
var chatInput = document.getElementById('chatInput');
var sendBtn   = document.getElementById('sendBtn');

menuBtn.addEventListener('click', function() { sidebar.classList.toggle('open'); });
document.addEventListener('click', function(e) {
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuBtn)
        sidebar.classList.remove('open');
});

// Static AI responses for demo
var responses = [
    {
        keywords: ['gift', '10-year', 'child', 'kid'],
        reply: '🎁 Great choice! For a 10-year-old who loves space, I recommend:\n• A Space Explorer telescope kit (~$35)\n• LEGO Space Station set (~$45)\n• NASA-themed books for kids (~$15)\nAll are fun, educational, and under $50!'
    },
    {
        keywords: ['laptop', '500', 'budget'],
        reply: '💻 For a laptop under $500, I suggest:\n• Acer Aspire 5 – great performance, ~$380\n• Lenovo IdeaPad 3 – solid battery, ~$420\n• HP Laptop 15 – good display, ~$460\nAll are reliable for students and everyday use!'
    },
    {
        keywords: ['headphone', 'wireless', 'audio'],
        reply: '🎧 Top wireless headphone picks:\n• Sony WH-1000XM4 – best noise cancellation\n• JBL Tune 510BT – budget friendly (~$40)\n• Bose QuietComfort 45 – premium comfort\nAll available on ShopGenie!'
    },
    {
        keywords: ['trending', 'popular', 'electronics'],
        reply: '🔥 Trending in Electronics right now:\n• Wireless earbuds\n• Smart watches\n• Portable power banks\n• Mechanical keyboards\n• Mini projectors\nCheck the Products page for the latest listings!'
    }
];

// Find a matching response or return a default
function getAIReply(message) {
    var lowerMsg = message.toLowerCase();
    for (var i = 0; i < responses.length; i++) {
        var found = responses[i].keywords.some(function(kw) {
            return lowerMsg.includes(kw);
        });
        if (found) return responses[i].reply;
    }
    return "I'm still learning! 🤖 That's a great question. For now, I'd recommend checking out our Products page or refining your search. I'll get smarter with real AI integration soon!";
}

// Add a message bubble to the chat
function addMessage(text, isUser) {
    var div = document.createElement('div');
    div.className = 'chat-msg ' + (isUser ? 'user-msg' : 'ai-msg');

    var avatar = document.createElement('span');
    avatar.className = 'msg-avatar';
    avatar.textContent = isUser ? '👤' : '🤖';

    var bubble = document.createElement('div');
    bubble.className = 'msg-bubble';
    // Preserve line breaks in the reply
    bubble.style.whiteSpace = 'pre-line';
    bubble.textContent = text;

    div.appendChild(avatar);
    div.appendChild(bubble);
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
}

// Send a message
function sendMessage() {
    var text = chatInput.value.trim();
    if (!text) return;

    addMessage(text, true);
    chatInput.value = '';

    // Simulate a short delay before AI reply
    setTimeout(function() {
        addMessage(getAIReply(text), false);
    }, 700);
}

sendBtn.addEventListener('click', sendMessage);
chatInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') sendMessage();
});

// Fill input from suggestion buttons
function fillSuggestion(btn) {
    chatInput.value = btn.textContent;
    chatInput.focus();
}

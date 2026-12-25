// Panda Travel Advisor Chatbot - Gấu Đi Phượt with GPT Integration
document.addEventListener('DOMContentLoaded', function() {
    initPandaChatbot();
});

let conversationHistory = [];

function initPandaChatbot() {
    // Load conversation history from localStorage
    const saved = localStorage.getItem('pandaChatHistory');
    if (saved) {
        try {
            conversationHistory = JSON.parse(saved);
        } catch (e) {
            conversationHistory = [];
        }
    }
    
    // Create chatbot button if it doesn't exist
    if (!document.getElementById('pandaChatButton')) {
        const chatButton = document.createElement('button');
        chatButton.id = 'pandaChatButton';
        chatButton.className = 'panda-chat-btn';
        chatButton.title = 'Chat với Gấu Đi Phượt';
        chatButton.innerHTML = `
            <img src="https://img.icons8.com/plasticine/100/000000/panda.png" alt="Panda AI" class="panda-icon">
            <span class="chat-badge">💬</span>
        `;
        document.body.appendChild(chatButton);
        
        chatButton.addEventListener('click', openPandaChat);
    }
}

function openPandaChat() {
    // Create or show modal
    let modal = document.getElementById('pandaChatModal');
    
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'pandaChatModal';
        modal.className = 'panda-chat-modal';
        modal.innerHTML = `
            <div class="panda-chat-container">
                <div class="panda-header">
                    <div class="panda-header-left">
                        <img src="https://img.icons8.com/plasticine/100/000000/panda.png" alt="Panda" class="panda-avatar">
                        <div>
                            <h3>🐼 Gấu Đi Phượt</h3>
                            <p>Tư vấn du lịch AI thông minh! ✈️</p>
                        </div>
                    </div>
                    <div class="chat-actions">
                        <button class="chat-action-btn" title="Xóa lịch sử chat" onclick="clearChatHistory()">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button class="close-btn" onclick="closePandaChat()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <div class="panda-messages" id="pandaMessages">
                    <div class="message panda-message">
                        <div class="message-bubble">
                            <p>👋 Chào anh/chị! Em là Gấu Đi Phượt - cô gái du lịch siêu vui tính! 🐼✨</p>
                            <p>Em có thể tư vấn cho anh/chị những địa điểm du lịch tuyệt vời, lên kế hoạch chuyến đi, hoặc chỉ là trò chuyện bình thường!</p>
                            <p style="margin-top: 12px;"><strong>💡 Hỏi em:</strong> "tôi muốn đi biển", "Sapa hay Sapa", "bao nhiêu tiền thì đi được", hoặc bất cứ chuyện gì về du lịch!</p>
                        </div>
                        <span class="message-time">Vừa xong</span>
                    </div>
                </div>
                
                <div class="panda-input-area">
                    <div class="budget-selector">
                        <input type="number" id="budgetInput" placeholder="Ngân sách (VND)" min="0" class="budget-input">
                        <select id="budgetPreset" class="budget-preset">
                            <option value="">Ngân sách...</option>
                            <option value="1000000">≤ 1 triệu</option>
                            <option value="2000000">1-2 triệu</option>
                            <option value="3000000">2-3 triệu</option>
                            <option value="5000000">3-5 triệu</option>
                            <option value="7000000">5-7 triệu</option>
                            <option value="10000000">≥ 10 triệu</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <input type="text" id="pandaInput" placeholder="Nhập tin nhắn..." class="panda-input" autocomplete="off">
                        <button id="sendBtn" class="send-btn" title="Gửi (Enter)">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        // Restore conversation history in UI
        const messagesDiv = document.getElementById('pandaMessages');
        if (conversationHistory.length > 0) {
            messagesDiv.innerHTML = '';
            conversationHistory.forEach(msg => {
                const msgEl = document.createElement('div');
                msgEl.className = 'message ' + (msg.role === 'user' ? 'user-message' : 'panda-message');
                msgEl.innerHTML = `
                    <div class="message-bubble">${escapeHtml(msg.content)}</div>
                    <span class="message-time">Trước đó</span>
                `;
                messagesDiv.appendChild(msgEl);
            });
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
        
        // Event listeners
        document.getElementById('pandaInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendPandaMessage();
            }
        });
        
        document.getElementById('sendBtn').addEventListener('click', sendPandaMessage);
        
        document.getElementById('budgetPreset').addEventListener('change', function() {
            if (this.value) {
                document.getElementById('budgetInput').value = this.value;
            }
        });
    }
    
    modal.style.display = 'flex';
}

function closePandaChat() {
    const modal = document.getElementById('pandaChatModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function clearChatHistory() {
    if (confirm('Xóa toàn bộ lịch sử chat?')) {
        conversationHistory = [];
        localStorage.removeItem('pandaChatHistory');
        
        const messagesDiv = document.getElementById('pandaMessages');
        messagesDiv.innerHTML = `
            <div class="message panda-message">
                <div class="message-bubble">
                    <p>👋 Lịch sử chat đã xóa! Hãy bắt đầu cuộc trò chuyện mới nha! 😊</p>
                </div>
                <span class="message-time">Vừa xong</span>
            </div>
        `;
    }
}

function sendPandaMessage() {
    const input = document.getElementById('pandaInput');
    const budget = document.getElementById('budgetInput').value;
    const message = input.value.trim();
    
    if (!message) return;
    
    // Add user message to history
    conversationHistory.push({
        role: 'user',
        content: message
    });
    
    // Add user message to UI
    const messagesDiv = document.getElementById('pandaMessages');
    const userMsg = document.createElement('div');
    userMsg.className = 'message user-message';
    userMsg.innerHTML = `
        <div class="message-bubble">${escapeHtml(message)}</div>
        <span class="message-time">Vừa xong</span>
    `;
    messagesDiv.appendChild(userMsg);
    
    // Clear input
    input.value = '';
    
    // Show loading
    const loadingMsg = document.createElement('div');
    loadingMsg.className = 'message panda-message loading';
    loadingMsg.innerHTML = `
        <div class="message-bubble">
            <div class="typing-indicator">
                <span></span><span></span><span></span>
            </div>
        </div>
    `;
    messagesDiv.appendChild(loadingMsg);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
    
    // Prepare history for API (only last 6 messages for context)
    const recentHistory = conversationHistory.slice(-6);
    
    // Send to Chat API
    fetch('/api/chat-gpt.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            question: message,
            budget: budget ? parseInt(budget) : null,
            history: recentHistory.slice(0, -1) // Don't include current message
        })
    })
    .then(response => response.json())
    .then(data => {
        loadingMsg.remove();
        
        if (data.success && data.response) {
            // Add response to history
            conversationHistory.push({
                role: 'assistant',
                content: data.response
            });
            
            // Save to localStorage
            localStorage.setItem('pandaChatHistory', JSON.stringify(conversationHistory));
            
            // Add response to UI
            const responseMsg = document.createElement('div');
            responseMsg.className = 'message panda-message';
            
            let content = formatChatResponse(data.response);
            
            responseMsg.innerHTML = `
                <div class="message-bubble">${content}</div>
                <span class="message-time">Vừa xong</span>
            `;
            messagesDiv.appendChild(responseMsg);
        } else {
            const errorMsg = document.createElement('div');
            errorMsg.className = 'message panda-message';
            errorMsg.innerHTML = `
                <div class="message-bubble">
                    <p>Oops! Em gặp lỗi rồi 😅 Vui lòng thử lại sau nha!</p>
                </div>
                <span class="message-time">Vừa xong</span>
            `;
            messagesDiv.appendChild(errorMsg);
        }
        
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    })
    .catch(error => {
        console.error('Error:', error);
        loadingMsg.remove();
        
        const errorMsg = document.createElement('div');
        errorMsg.className = 'message panda-message';
        errorMsg.innerHTML = `
            <div class="message-bubble">
                <p>Em bị lỗi mạng rồi 😢 Vui lòng kiểm tra kết nối!</p>
            </div>
            <span class="message-time">Vừa xong</span>
        `;
        messagesDiv.appendChild(errorMsg);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    });
}

function formatChatResponse(text) {
    // Escape HTML
    let content = escapeHtml(text);
    
    // Add line breaks for readable format
    content = content.replace(/\n\n/g, '</p><p>');
    content = content.replace(/\n/g, '<br>');
    content = '<p>' + content + '</p>';
    
    // Add emoji for common patterns
    content = content.replace(/Em /g, '😊 Em ');
    content = content.replace(/Gấu /g, '🐼 Gấu ');
    
    return content;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('pandaChatModal');
    if (modal && modal.style.display === 'flex' && 
        e.target === modal && 
        !e.target.closest('.panda-chat-container')) {
        closePandaChat();
    }
});

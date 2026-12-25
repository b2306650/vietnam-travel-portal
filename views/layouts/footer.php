</main> <!-- Đóng main-content -->

<footer class="modern-footer">
    <div class="footer-top-decoration"></div>
    
    <div class="container">
        <div class="footer-grid">
            <!-- Cột 1: Thương hiệu -->
            <div class="footer-brand">
                <a href="/" class="footer-logo">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Vietnam Travel</span>
                </a>
                <p class="brand-desc">Kiến tạo hành trình, lưu giữ kỷ niệm. Chúng tôi mang đến góc nhìn chân thực nhất về vẻ đẹp con người và thiên nhiên Việt Nam.</p>
                <div class="social-circles">
                    <a href="#" class="social-link" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link" title="Youtube"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link" title="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            <!-- Cột 2: Khám phá -->
            <div class="footer-links">
                <h4>Khám Phá</h4>
                <ul>
                    <li><a href="/category/mien-bac"><i class="fas fa-angle-right"></i> Miền Bắc</a></li>
                    <li><a href="/category/mien-trung"><i class="fas fa-angle-right"></i> Miền Trung</a></li>
                    <li><a href="/category/mien-nam"><i class="fas fa-angle-right"></i> Miền Nam</a></li>
                    <li><a href="/category/bien-dao"><i class="fas fa-angle-right"></i> Biển Đảo</a></li>
                </ul>
            </div>
            
            <!-- Cột 3: Công ty -->
            <div class="footer-links">
                <h4>Hệ Thống</h4>
                <ul>
                    <li><a href="/about"><i class="fas fa-angle-right"></i> Về chúng tôi</a></li>
                    <li><a href="/posts"><i class="fas fa-angle-right"></i> Bài viết cộng đồng</a></li>
                    <li><a href="/register"><i class="fas fa-angle-right"></i> Tham gia ngay</a></li
                </ul>
            </div>
            
            <!-- Cột 4: Đăng ký bản tin -->
            <div class="footer-newsletter">
                <h4>Bản Tin</h4>
                <p>Nhận những bí kíp du lịch mới nhất qua Email của bạn.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Email của bạn..." required>
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
                <div class="contact-mini">
                    <div class="c-item"><i class="fas fa-phone-alt"></i> +84 123 456 789</div>
                    <div class="c-item"><i class="fas fa-envelope"></i> hello@vietnamtravel.vn</div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="bottom-content">
                <p>&copy; <?= date('Y') ?> <span>Vietnam Travel</span>. Design with <i class="fas fa-heart"></i> for Vietnamese Tourism.</p>
                <div class="footer-legal">
                    <a href="#">Chính sách bảo mật</a>
                    <a href="#">Điều khoản sử dụng</a>
                </div>
            </div>
        </div>
    </div>
<!-- ==========================================================================
     GIAO DIỆN GẤU PHƯỢT THỦ - BẢN FIX TRIỆT ĐỂ LỖI VỠ KHUNG
     ========================================================================== -->
<div id="panda-ai-widget">
    <!-- KHUNG CHAT -->
    <div id="panda-chat-window" class="panda-hidden">
        <!-- 1. Header Khung Chat -->
        <div class="panda-header">
            <div class="panda-header-left">
                <div class="panda-header-avatar">
                    <img src="/assets/images/panda-chat.png" alt="Panda" onerror="this.src='https://img.icons8.com/plasticine/100/panda.png'">
                </div>
                <div class="panda-header-text">
                    <span class="p-name">Gấu Phượt Thủ 🐼</span>
                    <span class="p-status">Đang online tư vấn</span>
                </div>
            </div>
            <button class="p-close-btn" onclick="togglePandaChat()"><i class="fas fa-times"></i></button>
        </div>
        
        <!-- 2. Vùng hiển thị tin nhắn -->
        <div id="panda-messages-container">
            <div class="p-msg p-ai">Chào anh/chị! Gấu đang ăn trúc nè 🎋. Anh/chị cần Gấu tư vấn đi đâu không ạ? 😊</div>
        </div>

        <!-- 3. Vùng nhập tin nhắn -->
        <div class="p-input-area">
            <input type="text" id="p-user-input" placeholder="Hỏi Gấu đi..." onkeypress="if(event.key==='Enter') sendPandaMessage()">
            <button onclick="sendPandaMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <!-- NÚT BẤM KÍCH HOẠT (HÌNH BÉ GẤU TÁCH NỀN) -->
    <div id="p-trigger-btn" onclick="togglePandaChat()">
        <div class="p-tooltip">Chat với Gấu nè!</div>
        <img src="/assets/images/panda-chat.png" alt="Panda Bot" class="p-img-anim">
        <span class="p-badge">1</span>
    </div>
</div>

<style>
/* --- CSS SCOPED (CHỈ DÀNH RIÊNG CHO CHATBOT) --- */
#panda-ai-widget { position: fixed; bottom: 30px; right: 8px; z-index: 9999;    width: auto;       /* Không cho khung tự phình to */
    height: auto;      /* Không cho khung kéo dài lên trên */
    pointer-events: none; /* Cho phép bấm xuyên qua các vùng trống */; font-family: 'Be Vietnam Pro', sans-serif; }

/* Nút bấm hình Gấu */
#p-trigger-btn { pointer-events: auto !important; position: relative; cursor: pointer; width: 120px; transition: 0.3s; display: flex; flex-direction: column; align-items: center; }
.p-img-anim { width: 100%; height: auto; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2)); animation: p-bounce 3s infinite ease-in-out; }
.p-tooltip { position: absolute; top: -40px; background: #1e293b; color: #fff; padding: 4px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; white-space: nowrap; opacity: 0; transition: 0.3s; }
#p-trigger-btn:hover .p-tooltip { opacity: 1; transform: translateY(5px); }
.p-badge { position: absolute; top: 20px; right: 5px; background: #ef4444; color: #fff; width: 20px; height: 20px; border-radius: 50%; font-size: 10px; font-weight: 900; display: flex; align-items: center; justify-content: center; border: 2px solid #fff; }

/* Khung Chat chính */
#panda-chat-window { 
    width: 350px; height: 500px; background: #fff; border-radius: 24px; 
    box-shadow: 0 20px 50px rgba(0,0,0,0.15); display: flex; flex-direction: column; 
    overflow: hidden; margin-bottom: 10px; transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
   transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    transform-origin: bottom right; border: 1px solid #f1f5f9;
     pointer-events: auto !important; 
}
.panda-hidden {   transform: scale(0); opacity: 0;
    visibility: hidden;
    height: 0 !important; /* Triệt tiêu chiều cao để không che nút phía trên */
    margin: 0 !important;display: none !important; transform: scale(0); opacity: 0; pointer-events: none; }

/* Header Khung Chat */
.panda-header { background: linear-gradient(135deg, #0d9488, #0f766e); color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
.panda-header-left { display: flex; align-items: center; gap: 12px; }
.panda-header-avatar { width: 40px; height: 40px; background: #fff; border-radius: 50%; padding: 3px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
.panda-header-avatar img { width: 100%; height: 100%; object-fit: contain; }
.panda-header-text { display: flex; flex-direction: column; line-height: 1.2; }
.p-name { font-weight: 800; font-size: 15px; }
.p-status { font-size: 10px; opacity: 0.8; }
.p-close-btn { background: none; border: none; color: white; cursor: pointer; font-size: 18px; opacity: 0.7; transition: 0.3s; }
.p-close-btn:hover { opacity: 1; transform: rotate(90deg); }

/* Vùng Tin nhắn */
#panda-messages-container { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; background: #f8fafc; }
.p-msg { max-width: 85%; padding: 12px 16px; border-radius: 18px; font-size: 14px; line-height: 1.5; box-shadow: 0 2px 5px rgba(0,0,0,0.02); position: relative; }
.p-user { align-self: flex-end; background: #0d9488; color: white; border-bottom-right-radius: 4px; }
.p-ai { align-self: flex-start; background: white; color: #1e293b; border: 1px solid #e2e8f0; border-bottom-left-radius: 4px; }

/* Vùng Nhập liệu */
.p-input-area { padding: 15px 20px; display: flex; gap: 10px; background: #fff; border-top: 1px solid #f1f5f9; align-items: center; }
.p-input-area input { flex: 1; border: none; outline: none; background: #f1f5f9; padding: 12px 18px; border-radius: 50px; font-size: 14px; }
.p-input-area button { background: #0d9488; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
.p-input-area button:hover { background: #0f766e; transform: scale(1.1); }

/* Animation */
@keyframes p-bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
</style>

<script>
function togglePandaChat() {
    const win = document.getElementById('panda-chat-window');
    
    if (win.style.display === "none" || win.classList.contains('panda-hidden')) {
        win.style.display = "flex"; // Hiện ra
        setTimeout(() => win.classList.remove('panda-hidden'), 10);
    } else {
        win.classList.add('panda-hidden');
        setTimeout(() => win.style.display = "none", 400); // Ẩn đi sau khi diễn xong hiệu ứng
    }

    const badge = document.querySelector('.p-badge');
    if (badge) badge.style.display = 'none';
}
async function sendPandaMessage() {
    const input = document.getElementById('p-user-input');
    const msgBox = document.getElementById('panda-messages-container');
    const text = input.value.trim();
    if (!text) return;

    // Hiện tin của người dùng
    msgBox.innerHTML += `<div class="p-msg p-user">${text}</div>`;
    input.value = '';
    msgBox.scrollTop = msgBox.scrollHeight;

    // Gấu "giả vờ" đang nghĩ (tạo hiệu ứng cho xịn)
    const loadingId = 'loading-' + Date.now();
    msgBox.innerHTML += `<div class="p-msg p-ai" id="${loadingId}">Gấu đang nghĩ...</div>`;
    msgBox.scrollTop = msgBox.scrollHeight;

    try {
        // GỌI ĐẾN BỘ LỌC TỪ KHÓA
        const response = await fetch('/ai/chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ question: text }) // Gửi biến 'question'
        });
        const data = await response.json();
        
        // Hiện câu trả lời đã lọc được
        document.getElementById(loadingId).remove();
        msgBox.innerHTML += `<div class="p-msg p-ai">${data.reply}</div>`;
        msgBox.scrollTop = msgBox.scrollHeight;
    } catch (e) {
        document.getElementById(loadingId).innerText = "Á, Gấu bị nghẽn mạng rồi! 🐼";
    }
}
</script>
<script src="assets/js/main.js"></script>
</body>
</html>
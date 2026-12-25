<style>
    :root {
        --primary-color: #0d9488;
        --secondary-color: #2dd4bf;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --bg-light: #f8fafc;
    }

    body {
        background-color: var(--bg-light);
        font-family: 'Inter', 'Be Vietnam Pro', sans-serif;
    }

    .guidelines-page {
        max-width: 1000px;
        margin: 80px auto;
        padding: 20px;
        animation: fadeIn 0.8s ease-out;
    }

    /* Header Section */
    .hero-section {
        text-align: center;
        margin-bottom: 60px;
    }

    .hero-section h1 {
        font-size: 42px;
        font-weight: 900;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 15px;
    }

    .hero-section p {
        color: var(--text-light);
        font-size: 18px;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Grid Layout for Rules */
    .rules-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 25px;
    }

    .rule-card {
        background: #ffffff;
        padding: 35px;
        border-radius: 24px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        gap: 20px;
    }

    .rule-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        border-color: var(--secondary-color);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        background: rgba(13, 148, 136, 0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 24px;
        flex-shrink: 0;
    }

    .rule-content h3 {
        color: var(--text-dark);
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 10px 0;
    }

    .rule-content p {
        color: var(--text-light);
        line-height: 1.6;
        margin: 0;
        font-size: 15px;
    }

    /* Footer Info */
    .guidelines-footer {
        margin-top: 60px;
        padding: 40px;
        background: #fff;
        border-radius: 24px;
        text-align: center;
        border: 1px dashed #cbd5e1;
    }

    .btn-back-home {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 30px;
        background: var(--primary-color);
        color: #fff;
        text-decoration: none;
        border-radius: 100px;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-back-home:hover {
        background: var(--text-dark);
        transform: scale(1.05);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .rules-grid { grid-template-columns: 1fr; }
        .hero-section h1 { font-size: 32px; }
    }
</style>

<div class="guidelines-page">
    <div class="hero-section">
        <h1>Quy định Cộng đồng</h1>
        <p>Chào mừng bạn đến với <b>Vietnam Travel</b>. Để xây dựng một môi trường chia sẻ lành mạnh, vui lòng tuân thủ các nguyên tắc sau.</p>
    </div>

    <div class="rules-grid">
        <!-- Rule 1 -->
        <div class="rule-card">
            <div class="icon-box"><i class="fas fa-file-alt"></i></div>
            <div class="rule-content">
                <h3>Nội dung bài viết</h3>
                <p>Thông tin chia sẻ phải chính xác, trung thực. Nghiêm cấm các nội dung phản động, đồi trụy hoặc vi phạm pháp luật Việt Nam.</p>
            </div>
        </div>

        <!-- Rule 2 -->
        <div class="rule-card">
            <div class="icon-box"><i class="fas fa-comments"></i></div>
            <div class="rule-content">
                <h3>Ngôn từ lịch sự</h3>
                <p>Sử dụng từ ngữ văn minh trong bình luận và bài viết. Không lăng mạ, xúc phạm danh dự của cá nhân hay tổ chức khác.</p>
            </div>
        </div>

        <!-- Rule 3 -->
        <div class="rule-card">
            <div class="icon-box"><i class="fas fa-shield-virus"></i></div>
            <div class="rule-content">
                <h3>Spam & Quảng cáo</h3>
                <p>Không đăng tải nội dung trùng lặp, tin nhắn rác hoặc chèn các đường dẫn lừa đảo, quảng cáo dịch vụ chưa được phép.</p>
            </div>
        </div>

        <!-- Rule 4 -->
        <div class="rule-card">
            <div class="icon-box"><i class="fas fa-camera-retro"></i></div>
            <div class="rule-content">
                <h3>Bản quyền hình ảnh</h3>
                <p>Khuyến khích sử dụng hình ảnh do chính bạn chụp. Tôn trọng quyền sở hữu trí tuệ của người khác khi chia sẻ lại nội dung.</p>
            </div>
        </div>
    </div>

    <div class="guidelines-footer">
        <p style="color: var(--text-dark); font-weight: 600;">Bạn có thắc mắc về các quy định này?</p>
        <p style="color: var(--text-light); font-size: 14px;">Việc vi phạm các quy định trên có thể dẫn đến việc bài viết bị gỡ bỏ hoặc khóa tài khoản vĩnh viễn.</p>
        <a href="/" class="btn-back-home">Quay về Trang chủ</a>
    </div>
</div>
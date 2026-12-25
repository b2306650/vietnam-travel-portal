<?php require_once __DIR__ . '/layouts/header.php'; ?>

<main class="about-page-wrapper">
    <!-- 1. HERO: Tông màu Teal đậm + Kính mờ -->
    <section class="about-hero-premium">
        <div class="hero-bg-image"></div>
        <div class="floating-icons">
            <i class="fas fa-paper-plane icon-1"></i>
            <i class="fas fa-camera icon-3"></i>
        </div>
        <div class="container">
            <div class="hero-glass-card">
                <span class="sub-badge-modern">Vietnam Travel Story</span>
                <h1>Chúng tôi kết nối những tâm hồn <br> <span class="text-highlight">đam mê xê dịch.</span></h1>
                <p>Hành trình khám phá Việt Nam không chỉ là những chuyến đi, mà là cách chúng ta lưu giữ những giá trị văn hóa vô giá.</p>
            </div>
        </div>
        <!-- Sóng trắng để chuyển tiếp mượt sang phần Story nền trắng -->
        <div class="hero-waves">
            <svg viewBox="0 0 1440 120"><path fill="#ffffff" d="M0,64L120,80C240,96,480,128,720,128C960,128,1200,96,1320,80L1440,64L1440,120L1320,120C1200,120,960,120,720,120C480,120,240,120,120,120L0,120Z"></path></svg>
        </div>
    </section>

    <!-- 2. STORY: Nền trắng, sử dụng Image Stack để xóa khoảng trống -->
    <section class="story-section-refined">
        <div class="container">
            <div class="story-grid">
                <div class="story-images-stack">
                    <div class="img-large">
                        <img src="https://media.thanhtra.com.vn/public/data/images/0/2024/06/09/thaihai/tiem-nang-du-lich-viet-nam-hien-nay.jpg?w=1319" alt="Du lịch">
                    </div>
                    
                
                    <div class="exp-badge">
                        <strong>5+</strong>
                        <span>Năm kinh nghiệm</span>
                    </div>
                </div>
                <div class="story-text">
                    <h2 class="modern-title">Sứ mệnh của chúng tôi</h2>
                    <p class="main-p">Vietnam Travel được thành lập với mong muốn tạo ra một nền tảng số hiện đại, nơi mỗi cá nhân đều có thể trở thành một đại sứ du lịch.</p>
                    
                    <div class="feature-pills">
                        <div class="f-pill"><i class="fas fa-check-circle"></i> Câu chuyện chân thực</div>
                        <div class="f-pill"><i class="fas fa-check-circle"></i> Điểm đến mới lạ</div>
                        <div class="f-pill"><i class="fas fa-check-circle"></i> Cộng đồng văn minh</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. STATS: Nền Parallax xanh đậm (Tạo sự tương phản mạnh) -->
    <section class="stats-parallax-modern">
        <div class="stats-overlay">
            <div class="container">
                <div class="stats-premium-grid">
                    <div class="stat-item">
                        <div class="s-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <h3>63</h3>
                        <p>Tỉnh Thành</p>
                    </div>
                    <div class="stat-item">
                        <div class="s-icon"><i class="fas fa-user-check"></i></div>
                        <h3>1,200+</h3>
                        <p>Thành Viên</p>
                    </div>
                    <div class="stat-item">
                        <div class="s-icon"><i class="fas fa-feather"></i></div>
                        <h3>850+</h3>
                        <p>Bài Viết</p>
                    </div>
                    <div class="stat-item">
                        <div class="s-icon"><i class="fas fa-hand-holding-heart"></i></div>
                        <h3>25k</h3>
                        <p>Yêu Thích</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. VALUES: Nền xám cực nhạt để làm dịu mắt -->
    <section class="values-section-new">
        <div class="container">
            <div class="centered-header">
                <h2>Giá Trị Cốt Lõi</h2>
                <div class="title-line"></div>
            </div>
            <div class="values-cards-grid">
                <div class="value-box">
                    <div class="v-icon blue"><i class="fas fa-users"></i></div>
                    <h4>Cộng Đồng</h4>
                    <p>Xây dựng sự kết nối chân thành giữa những người đam mê xê dịch.</p>
                </div>
                <div class="value-box">
                    <div class="v-icon gold"><i class="fas fa-award"></i></div>
                    <h4>Chất Lượng</h4>
                    <p>Thông tin được chọn lọc kỹ lưỡng, mang lại giá trị thực cho người đọc.</p>
                </div>
                <div class="value-box">
                    <div class="v-icon green"><i class="fas fa-leaf"></i></div>
                    <h4>Bền Vững</h4>
                    <p>Khuyến khích du lịch xanh và bảo tồn bản sắc văn hóa dân tộc.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CTA: Nền ảnh full để kết thúc trang hoành tráng -->
    <section class="final-cta">
        <div class="container">
            <div class="cta-glass-box">
                <h2>Bắt đầu hành trình của riêng bạn</h2>
                <p>Mỗi chuyến đi là một chương mới trong cuộc đời. Hãy viết nó cùng chúng tôi.</p>
                <a href="/register" class="btn btn-primary btn-lg">Tham Gia Ngay</a>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
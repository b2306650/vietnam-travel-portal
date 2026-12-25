<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page-enhanced">
    <!-- Lớp nền ảnh toàn màn hình -->
    <div class="auth-bg-overlay"></div>
    
    <div class="container">
        <div class="auth-wrapper">
            
            <!-- Khối bên trái: Lời chào và cảm hứng (Chỉ hiện trên Desktop) -->
            <div class="auth-info-side">
                <div class="auth-info-content">
                    <span class="welcome-badge">Chào mừng bạn trở lại</span>
                    <h2>Bắt đầu hành trình <br>mới cùng <span class="brand-text">Vietnam Travel</span></h2>
                    <p>Đăng nhập để lưu lại những địa điểm yêu thích và chia sẻ những câu chuyện du lịch của riêng bạn.</p>
                    <div class="auth-features">
                        <div class="feat"><i class="fas fa-heart"></i> Lưu điểm đến</div>
                        <div class="feat"><i class="fas fa-comment"></i> Thảo luận cộng đồng</div>
                        <div class="feat"><i class="fas fa-pen"></i> Viết bài trải nghiệm</div>
                    </div>
                </div>
            </div>

            <!-- Khối bên phải: Form đăng nhập (Glassmorphism) -->
            <div class="auth-form-side">
                <div class="auth-glass-card">
                    <div class="auth-header-modern">
                        <div class="auth-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h1>Đăng Nhập</h1>
                        <p>Nhập thông tin tài khoản của bạn</p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="modern-alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span><?php echo $error; ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="/login" method="POST" class="modern-auth-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        
                       <div class="input-group-modern">
    <label>Email hoặc Tên đăng nhập</label>
    <div class="input-wrapper">
        <i class="fas fa-user"></i>
                                 <input type="text" name="email" required placeholder="Nhập email hoặc username của bạn">
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <div class="label-row">
                                <label>Mật khẩu</label>
                                <a href="#" class="forgot-link">Quên mật khẩu?</a>
                            </div>
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" required placeholder="••••••••">
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-submit">
                            <span>Đăng Nhập Ngay</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>

                    <div class="auth-sep"><span>Hoặc tiếp tục với</span></div>

                    <div class="social-auth">
                        <button class="btn-social fb"><i class="fab fa-facebook-f"></i></button>
                        <button class="btn-social gg"><i class="fab fa-google"></i></button>
                    </div>

                    <div class="auth-footer-modern">
                        Chưa có tài khoản? <a href="/register">Đăng ký thành viên</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
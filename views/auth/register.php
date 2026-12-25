<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page-enhanced">
    <!-- Lớp nền ảnh toàn màn hình (Bạn có thể đổi ảnh khác cho trang đăng ký) -->
    <div class="auth-bg-overlay reg-bg"></div>
    
    <div class="container">
        <div class="auth-wrapper">
            
            <!-- Khối bên trái: Lời mời gọi (Chỉ hiện trên Desktop) -->
            <div class="auth-info-side">
                <div class="auth-info-content">
                    <span class="welcome-badge">Trở thành thành viên</span>
                    <h2>Ghi lại hành trình <br>của bạn <span class="brand-text">ngay hôm nay</span></h2>
                    <p>Tham gia cùng hơn 1,000+ thành viên đam mê du lịch để chia sẻ và khám phá những vùng đất mới tại Việt Nam.</p>
                    <div class="auth-features">
                        <div class="feat"><i class="fas fa-camera-retro"></i> Đăng tải hình ảnh chuyến đi</div>
                        <div class="feat"><i class="fas fa-map-marker-alt"></i> Đánh giá điểm đến thực tế</div>
                        <div class="feat"><i class="fas fa-users"></i> Kết nối bạn bè bốn phương</div>
                    </div>
                </div>
            </div>

            <!-- Khối bên phải: Form đăng ký (Glassmorphism) -->
            <div class="auth-form-side">
                <div class="auth-glass-card">
                    <div class="auth-header-modern">
                        <div class="auth-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h1>Tạo Tài Khoản</h1>
                        <p>Bắt đầu hành trình du lịch của bạn</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="modern-alert danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <ul class="error-list">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="/register" method="POST" class="modern-auth-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        
                        <div class="input-group-modern">
                            <label>Tên người dùng</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" name="username" required placeholder="Nhập tên hiển thị" minlength="3">
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <label>Email</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" required placeholder="name@example.com">
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <label>Mật khẩu</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" required placeholder="Tối thiểu 6 ký tự" minlength="6">
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <label>Xác nhận mật khẩu</label>
                            <div class="input-wrapper">
                                <i class="fas fa-shield-alt"></i>
                                <input type="password" name="confirm_password" required placeholder="Nhập lại mật khẩu">
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-submit">
                            <span>Đăng Ký Thành Viên</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>

                    <div class="auth-footer-modern">
                        Đã có tài khoản? <a href="/login">Đăng nhập ngay</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
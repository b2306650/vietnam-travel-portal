<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Du Lịch Việt Nam') ?> | Vietnam Travel</title>
    
    <!-- Google Fonts: Thêm font chữ phong cách hơn -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- SweetAlert2 cho thông báo đẹp -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script src="/assets/js/main.js"></script> 
</head>
<body>

<header class="navbar-premium" id="mainNavbar">
    <div class="container nav-content-grid">
        
        <!-- 1. LOGO: Kết hợp Icon & Typography nghệ thuật -->
        <a href="/" class="brand-logo">
            <div class="logo-icon"><i class="fas fa-map-marked-alt"></i></div>
            <div class="logo-text">
                <span class="text-top">Vietnam</span>
                <span class="text-bottom">Travel</span>
            </div>
        </a>

        <!-- 2. SEARCH: Thanh tìm kiếm "bay" hiện đại -->
        <div class="nav-search-box">
            <form action="/search" method="GET" class="search-glass-form">
                <i class="fas fa-search search-meta-icon"></i>
                <input type="text" name="q" placeholder="Bạn muốn đi đâu?..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button type="submit" class="search-submit-pill">Tìm kiếm</button>
            </form>
        </div>

        <!-- 3. NAVIGATION: Tối giản và tập trung -->
        <nav class="nav-links-wrapper">
            <ul class="nav-pills">
                <li><a href="/" class="<?= $uri === '/' ? 'active' : '' ?>">Trang Chủ</a></li>
                <li><a href="/posts" class="<?= strpos($uri ?? '', '/posts') === 0 ? 'active' : '' ?>">Khám Phá</a></li>
                 <li><a href="/community" class="<?= $uri === '/community' ? 'active' : '' ?>">Cộng Đồng</a></li> 
                <li><a href="/about" class="<?= $uri === '/about' ? 'active' : '' ?>">Giới Thiệu</a></li>
            </ul>
        </nav>

        <!-- 4. AUTH & USER SECTION -->
        <div class="nav-auth-wrapper">
            <?php if (isset($user) && $user): ?>
                <div class="user-action-dropdown">
                    <div class="user-trigger">
                        <img src="<?= (!empty($user['avatar'])) ? htmlspecialchars($user['avatar']) : '/assets/images/default-avatar.png' ?>" class="user-nav-avatar">
                        <span class="user-nav-name"><?= htmlspecialchars($user['username']) ?></span>
                        <i class="fas fa-angle-down"></i>
                    </div>
                    
                    <!-- Menu thả xuống kiểu Kính mờ -->
                    <div class="user-dropdown-pane">
                        <div class="pane-header">
                            <strong><?= htmlspecialchars($user['username']) ?></strong>
                            <span><?= htmlspecialchars($user['email'] ?? '' ) ?></span>
                        </div>
                        
                        <div class="pane-links">
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="/admin/dashboard" class="admin-link-special">
                                    <i class="fas fa-user-shield"></i> <span>Quản trị hệ thống</span>
                                </a>
                                <hr>
                            <?php endif; ?>

                            <a href="/profile"><i class="far fa-user-circle"></i> Trang cá nhân</a>
                            <a href="/posts/create"><i class="far fa-edit"></i> Viết hành trình mới</a>
                        </div>
                        
                        <div class="pane-footer">
                            <a href="/logout" class="logout-pill"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="guest-actions">
                    <a href="/login" class="link-login">Đăng nhập</a>
                    <a href="/register" class="btn btn-primary btn-glow">Tham gia ngay</a>
                </div>
            <?php endif; ?>
        </div>

    </div>
</header>

<main class="main-content">

<!-- Script xử lý hiệu ứng cuộn mượt mà -->
<script>
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>
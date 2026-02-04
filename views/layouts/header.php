<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Du Lịch Việt Nam') ?> | Vietnam Travel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/" class="logo">
                <i class="fas fa-mountain-sun"></i>
                <span>Vietnam Travel</span>
            </a>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="nav-menu" id="navMenu">
                <form action="/search" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="Tìm kiếm địa điểm..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
                
                <ul class="nav-links">
                    <li><a href="/" class="<?= $uri === '/' ? 'active' : '' ?>">Trang Chủ</a></li>
                    <li><a href="/posts" class="<?= strpos($uri ?? '', '/posts') === 0 ? 'active' : '' ?>">Khám Phá</a></li>
                    <li><a href="/about" class="<?= $uri === '/about' ? 'active' : '' ?>">Giới Thiệu</a></li>
                </ul>
                
                <div class="nav-auth">
                    <?php if (isset($user) && $user): ?>
                        <div class="user-dropdown">
                            <button class="user-btn">
                                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="avatar-small">
                                <span><?= htmlspecialchars($user['username']) ?></span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="/posts/create"><i class="fas fa-plus"></i> Đăng Bài</a>
                                <a href="/posts/my-posts"><i class="fas fa-file-alt"></i> Bài Viết Của Tôi</a>
                                <hr>
                                <a href="/logout"><i class="fas fa-sign-out-alt"></i> Đăng Xuất</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/login" class="btn btn-outline">Đăng Nhập</a>
                        <a href="/register" class="btn btn-primary">Đăng Ký</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <main class="main-content">

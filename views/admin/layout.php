<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị du lịch</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            /* Tone màu chủ đạo */
            --admin-primary: #0d9488;
            --admin-secondary: #0ea5e9;
            --admin-text-dark: #1e293b;
            --admin-text-light: #ffffff;
            --admin-bg: #f8fafc;
            --sidebar-width: 280px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Be Vietnam Pro', sans-serif; 
            /* QUAY LẠI NỀN SÁNG CHO PHẦN NỘI DUNG */
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f1f5f9 100%);
            background-attachment: fixed;
            color: var(--admin-text-dark); 
            min-height: 100vh;
            overflow-x: hidden;
        }

        .admin-wrapper { display: flex; }

        /* --- SIDEBAR: GIỮ NGUYÊN TONE TỐI CỦA BẠN --- */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: #1e293b; /* Xanh đen chuyên nghiệp */
            position: fixed;
            height: 100vh;
            z-index: 100;
            display: flex;
            flex-direction: column;
            box-shadow: 10px 0 30px rgba(0,0,0,0.1);
        }

        .sidebar-brand { padding: 45px 30px; display: flex; align-items: center; gap: 12px; }
        .sidebar-brand .logo-icon {
            width: 45px; height: 45px;
            background: #2dd4bf; /* Màu Teal sáng */
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: #0f172a; font-size: 20px;
            box-shadow: 0 0 20px rgba(45, 212, 191, 0.4);
        }
        .sidebar-brand span { color: white; font-weight: 900; font-size: 20px; }

        .sidebar-nav { padding: 0 15px; flex: 1; overflow-y: auto; }
        .nav-group { margin-bottom: 30px; }
        .nav-label {
            font-size: 11px; text-transform: uppercase; letter-spacing: 2px;
            color: #2dd4bf; margin-left: 15px; margin-bottom: 12px; display: block;
            font-weight: 800; opacity: 0.8;
        }

        .sidebar-nav a {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 18px; color: #94a3b8; text-decoration: none;
            border-radius: 18px; margin-bottom: 4px; transition: 0.3s;
            font-weight: 600; font-size: 14.5px;
        }

        .sidebar-nav a i { font-size: 18px; opacity: 0.7; }

        .sidebar-nav a:hover { 
            background: rgba(255, 255, 255, 0.05); 
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-nav a.active { 
            background: rgba(45, 212, 191, 0.1); 
            color: #2dd4bf; 
            border: 1px solid rgba(45, 212, 191, 0.2);
        }

        .logout-section { padding: 25px 20px; border-top: 1px solid rgba(255,255,255,0.05); }
        .btn-logout { 
            display: flex; align-items: center; gap: 12px; 
            padding: 15px 18px; color: #f43f5e; text-decoration: none; 
            font-weight: 700; transition: 0.3s;
        }

        /* --- MAIN AREA: QUAY LẠI TONE SÁNG (LIGHT MODE) --- */
        .admin-main { margin-left: var(--sidebar-width); flex: 1; }

        .admin-top-header {
            height: 80px; display: flex; align-items: center; justify-content: flex-end;
            padding: 0 40px; position: sticky; top: 0; z-index: 90;
            background: rgba(248, 250, 252, 0.4);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }

        .header-actions { display: flex; align-items: center; gap: 20px; }
        
        .icon-btn {
            color: #64748b; font-size: 18px; text-decoration: none;
            transition: 0.3s; width: 40px; height: 40px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 12px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .icon-btn:hover { color: var(--admin-primary); transform: translateY(-3px); }

        .user-profile { 
            display: flex; align-items: center; gap: 12px; 
            padding-left: 20px; border-left: 1px solid rgba(0,0,0,0.05);
        }
        .user-avatar { 
            width: 36px; height: 36px; border-radius: 10px; 
            background: #e0f2fe; color: #0369a1; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 12px; font-weight: 800;
        }

        /* NỘI DUNG */
        .page-content { padding: 35px 45px; }

        .page-title-box { margin-bottom: 35px; }
        .page-title-box h2 { 
            font-size: 26px; font-weight: 800; color: #0f172a; 
            letter-spacing: -0.5px; margin-bottom: 6px;
        }
        .page-title-box p { color: #64748b; font-size: 14.5px; }

        /* ÉP CÁC TRANG CON DÙNG CARD TRẮNG SẠCH SẼ */
        .view-container .cms-card, 
        .view-container .admin-table-card, 
        .view-container .stats-grid > div,
        .view-container .location-card-premium,
        .view-container .pending-container,
        .view-container .reports-wrapper {
            background: white !important;
            border-radius: 30px !important;
            border: 1px solid #f1f5f9 !important;
            box-shadow: var(--shadow) !important;
            color: var(--admin-text-dark) !important;
            padding: 30px !important;
        }

        /* NOTIFICATION */
        .badge-count {
            position: absolute; top: 0; right: 0;
            background: #f43f5e; color: white; font-size: 10px; font-weight: 800;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; border: 2px solid #fff;
        }

        @media (max-width: 1100px) {
            .admin-sidebar { width: 85px; }
            .sidebar-brand span, .nav-label, .sidebar-nav a span, .logout-section span { display: none; }
            .admin-main { margin-left: 85px; }
            .sidebar-brand { justify-content: center; }
            .sidebar-nav a { justify-content: center; }
        }
   .brand-image-logo {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 0 15px rgba(45, 212, 191, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
.badge-count {
    position: absolute; top: -5px; right: -5px;
    background: #f43f5e; color: white;
    font-size: 10px; font-weight: 800;
    width: 18px; height: 18px;
    border-radius: 50%; display: flex;
    align-items: center; justify-content: center;
    border: 2px solid #fff;
}

/* Hiệu ứng rung chuông */
@keyframes ring-move {
    0%, 100% { transform: rotate(0); }
    20% { transform: rotate(15deg); }
    40% { transform: rotate(-15deg); }
    60% { transform: rotate(10deg); }
    80% { transform: rotate(-10deg); }
}

.bell-ring i {
    display: inline-block;
    animation: ring-move 1.5s ease infinite;
    color: #0d9488; /* Đổi màu icon sang Teal khi có bài mới */
}
    </style>
</head>
<body>

<<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <!-- Chèn link ảnh của bạn vào đây -->
        <img src="https://hinhnenpowerpoint.app/wp-content/uploads/2025/06/Anh-Avatar-Capybara-Cute.jpg" class="brand-image-logo">
        
        <span>Quản trị viên</span>
    </div>

        <nav class="sidebar-nav">
            <div class="nav-group">
                <span class="nav-label">Dashboard</span>
                <a href="/admin/dashboard" class="<?= $view === 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i> <span>Bảng điều khiển</span>
                </a>
            </div>

            <div class="nav-group">
                <span class="nav-label">Nội dung</span>
                <a href="/admin/posts/create" class="<?= $view === 'create' ? 'active' : '' ?>">
                    <i class="fas fa-feather"></i> <span>Viết bài mới</span>
                </a>
                <a href="/admin/posts" class="<?= $view === 'posts' ? 'active' : '' ?>">
                    <i class="fas fa-check-double"></i> <span>Duyệt bài viết</span>
                </a>
                <a href="/admin/all-posts" class="<?= $view === 'all-posts' ? 'active' : '' ?>">
                    <i class="fas fa-archive"></i> <span>Kho hành trình</span>
                </a>
                <a href="/admin/my-posts" class="<?= $view === 'my-posts' ? 'active' : '' ?>">
                    <i class="fas fa-map-location-dot"></i> <span>Bài viết của tôi</span>
                </a>
                <a href="/admin/comments" class="<?= $view === 'comments' ? 'active' : '' ?>">
                    <i class="fas fa-comment-alt"></i> <span>Bình luận</span>
                </a>
            </div>

            <div class="nav-group">
                <span class="nav-label">Hệ thống</span>
                <a href="/admin/users" class="<?= $view === 'users' ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i> <span>Thành viên</span>
                </a>
                <a href="/admin/locations" class="<?= $view === 'locations' ? 'active' : '' ?>">
                    <i class="fas fa-map-marked-alt"></i> <span>Địa danh</span>
                </a>
                <a href="/admin/reports" class="<?= $view === 'reports' ? 'active' : '' ?>">
                    <i class="fas fa-flag-checkered"></i> <span>Báo cáo vi phạm</span>
                </a>
            </div>
        </nav>

        <div class="logout-section">
            <a href="javascript:void(0)" onclick="handleLogout()" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> <span>Rời hệ thống</span>
            </a>
        </div>
    </aside>

    <!-- NỘI DUNG SÁNG - QUAY VỀ PHONG CÁCH CŨ -->
    <main class="admin-main">
        <header class="admin-top-header">
            <div class="header-actions">
                <a href="/" target="_blank" class="icon-btn" title="Trang chủ">
                    <i class="fas fa-external-link-alt"></i>
                </a>
                
                <a href="/admin/posts" id="admin-bell" class="icon-btn bell-container" title="Thông báo">
    <i class="far fa-bell"></i>
    <!-- Badge này sẽ được JS điều khiển ẩn/hiện -->
    <span class="badge-count" id="bell-count" style="display: none;">0</span>
</a>
                
                <div class="user-profile">
                    <div style="text-align: right;">
                        <p style="font-size: 13px; font-weight: 700; color: #1e293b;">Quản trị viên</p>
                        <p style="font-size: 10px; color: #0d9488; font-weight: 600; text-transform: uppercase;">Trực tuyến</p>
                    </div>
                    <div class="user-avatar">AD</div>
                </div>
            </div>
        </header>

        <div class="page-content">
            <div class="page-title-box">
                <h2>
                    <?php echo match($view) {
                        'dashboard' => 'Thống kê hành trình',
                        'create' => 'Soạn thảo nội dung',
                        'edit' => 'Cập nhật bài viết',
                        'users' => 'Quản lý thành viên',
                        'posts' => 'Kiểm duyệt bài viết',
                        'all-posts' => 'Tất cả hành trình',
                        'locations' => 'Danh sách địa danh',
                        'comments' => 'Quản lý phản hồi',
                        'reports' => 'Báo cáo vi phạm',
                        default => 'Bảng làm việc'
                    }; ?>
                </h2>
                <p>Chào mừng trở lại! Chúc bạn một ngày làm việc nhẹ nhàng.</p>
            </div>

            <div class="view-container">
                <?php if (isset($view)) { require __DIR__ . '/' . $view . '.php'; } ?>
            </div>
        </div>
    </main>
</div>

<script>
function handleLogout() {
    Swal.fire({
        title: 'Đăng xuất?',
        text: "Bạn có chắc muốn rời khỏi hệ thống?",
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#0d9488',
        cancelButtonColor: '#f1f5f9',
        confirmButtonText: '<span style="color:white">Xác nhận</span>',
        cancelButtonText: '<span style="color:#64748b">Hủy</span>',
        padding: '2em',
        borderRadius: '24px'
    }).then((result) => {
        if (result.isConfirmed) window.location.href = '/admin/logout';
    })
}

function checkNewNotifications() {
    // Gọi đến một đường dẫn API bạn sẽ tạo ở Bước 3
    fetch('/admin/api/notifications')
        .then(res => res.json())
        .then(data => {
            const bell = document.getElementById('admin-bell');
            const badge = document.getElementById('bell-count');
            const count = data.pendingCount;

            if (count > 0) {
                badge.innerText = count > 9 ? '9+' : count;
                badge.style.display = 'flex'; // Hiện badge
                bell.classList.add('bell-ring'); // Làm chuông rung (dùng CSS của bạn)
            } else {
                badge.style.display = 'none'; // Ẩn badge nếu không có bài
                bell.classList.remove('bell-ring');
            }
        })
        .catch(err => console.error('Lỗi thông báo:', err));
}

// Chạy ngay khi mở trang
checkNewNotifications();

// Cứ 30 giây kiểm tra lại 1 lần
setInterval(checkNewNotifications, 30000);
</script>
</body>
</html>
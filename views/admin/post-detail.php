<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xem bài viết: <?= htmlspecialchars($post['title']) ?></title>
    
    <!-- Google Fonts & Icon -->
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #0d9488; --dark: #1e293b; --bg: #f1f5f9; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Be Vietnam Pro', sans-serif; background: var(--bg); color: var(--dark); padding: 40px 20px; }
        
        .admin-view-wrapper { max-width: 1100px; margin: 0 auto; background: #fff; border-radius: 30px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.05); }

        /* HEADER CHI TIẾT */
        .article-header { padding: 50px 50px 30px; border-bottom: 1px solid #f1f5f9; }
        .cat-tag { display: inline-block; background: #f0fdfa; color: var(--primary); padding: 6px 16px; border-radius: 50px; font-weight: 700; font-size: 13px; margin-bottom: 20px; }
        h1 { font-size: 36px; font-weight: 850; line-height: 1.2; margin-bottom: 25px; }
        
        .meta-pills { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
        .meta-pill { display: flex; align-items: center; gap: 8px; background: #f8fafc; padding: 8px 18px; border-radius: 50px; font-size: 14px; color: #64748b; font-weight: 600; border: 1px solid #f1f5f9; }
        .meta-pill img { width: 24px; height: 24px; border-radius: 50%; object-fit: cover; }
        .status-badge { background: #fff7ed; color: #f59e0b; } /* Mặc định cho Pending */
        .status-badge.approved { background: #ecfdf5; color: #10b981; }

        /* NỘI DUNG CHÍNH */
        .article-body { padding: 40px 50px; display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 50px; }
        .content-text { font-size: 17px; line-height: 1.8; color: #334155; text-align: justify; }
        
        .visual-assets { display: flex; flex-direction: column; gap: 20px; }
        .main-img { width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .gallery-grid img { width: 100%; height: 120px; object-fit: cover; border-radius: 12px; }

        /* THANH ĐIỀU KHIỂN (CONTROL BAR) */
        .admin-footer-bar { 
            background: #1e293b; padding: 30px 50px; display: flex; justify-content: space-between; align-items: center; color: white;
        }
        .btn-group { display: flex; gap: 15px; align-items: center; }
        .btn-base { padding: 12px 25px; border-radius: 12px; font-weight: 700; cursor: pointer; border: none; display: flex; align-items: center; gap: 10px; text-decoration: none; transition: 0.3s; }
        
        .btn-approve { background: #10b981; color: white; }
        .btn-reject { background: #f43f5e; color: white; }
        .btn-back { background: rgba(255,255,255,0.1); color: white; }
        .btn-base:hover { transform: translateY(-3px); opacity: 0.9; }

        .reject-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 12px 20px; border-radius: 12px; color: #fff; outline: none; width: 250px; }
    </style>
</head>
<body>

<div class="admin-view-wrapper">
    <!-- 1. HEADER -->
    <header class="article-header">
        <span class="cat-tag"><?= htmlspecialchars($post['category_name'] ?? 'Du lịch') ?></span>
        <h1><?= htmlspecialchars($post['title']) ?></h1>
        
        <div class="meta-pills">
            <div class="meta-pill">
                <img src="<?= htmlspecialchars($post['avatar'] ?? '/assets/images/default-avatar.png') ?>">
                <span>Tác giả: <strong><?= htmlspecialchars($post['username']) ?></strong></span>
            </div>
            <div class="meta-pill"><i class="far fa-calendar-alt"></i> <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></div>
            <div class="meta-pill status-badge <?= strtolower($post['status']) ?>">
                <i class="fas <?= $post['status'] == 'approved' ? 'fa-check-circle' : 'fa-clock' ?>"></i>
                <?= strtoupper($post['status']) ?>
            </div>
        </div>
    </header>

    <!-- 2. BODY -->
    <div class="article-body">
        <div class="content-left">
            <div class="content-text">
                <?= nl2br($post['content']) ?>
            </div>
        </div>
        
        <div class="visual-assets">
            <strong><i class="fas fa-image"></i> Ảnh bìa bài viết</strong>
            <img src="<?= htmlspecialchars($post['image']) ?>" class="main-img">
            
            <?php if (!empty($galleryImages)): ?>
                <strong style="margin-top: 20px;"><i class="fas fa-images"></i> Thư viện ảnh</strong>
                <div class="gallery-grid">
                    <?php foreach ($galleryImages as $img): ?>
                        <img src="<?= htmlspecialchars($img['image_path']) ?>">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 3. ADMIN CONTROL BAR -->
   <footer class="admin-footer-bar">
    <div class="btn-group">
        <!-- KIỂM TRA: Nếu người xem chính là Tác giả (Admin) -->
        <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
            
            <!-- NÚT SỬA BÀI -->
            <a href="/admin/post/edit/<?= $post['id'] ?>" class="btn-base btn-edit-blue">
                <i class="fas fa-edit"></i> CHỈNH SỬA BÀI VIẾT
            </a>

            <!-- NÚT XÓA BÀI (Dùng hàm confirm phía dưới) -->
            <button type="button" class="btn-base btn-reject" onclick="handleDeleteFromDetail(<?= $post['id'] ?>)">
                <i class="fas fa-trash-alt"></i> XÓA BÀI
            </button>

        <?php else: ?>
            <!-- NẾU LÀ ADMIN KHÁC ĐANG DUYỆT BÀI -->
            <?php if ($post['status'] === 'pending'): ?>
                <form method="POST" action="/admin/approve">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <button type="submit" class="btn-base btn-approve"><i class="fas fa-check"></i> DUYỆT BÀI</button>
                </form>
                <form method="POST" action="/admin/reject" style="display:flex; gap:10px;">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <input type="text" name="reason" placeholder="Lý do từ chối..." required class="reject-input">
                    <button type="submit" class="btn-base btn-reject"><i class="fas fa-times"></i> TỪ CHỐI</button>
                </form>
            <?php else: ?>
                <span style="color: #94a3b8; font-weight: 700;"><i class="fas fa-info-circle"></i> Trạng thái: <?= strtoupper($post['status']) ?></span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
 <?php 
            // Tự động lấy địa chỉ trang web ngay trước đó mà bạn đã đứng
            $backUrl = $_SERVER['HTTP_REFERER'] ?? '/admin/my-posts'; 
            
            // Nếu bạn lỡ tay F5 trang này, referer có thể bị mất, ta sẽ dự phòng:
            // Nếu bài đang chờ duyệt (pending) thì về trang duyệt bài
            if ($post['status'] === 'pending' && strpos($backUrl, 'post') !== false) {
                $backUrl = '/admin/posts';
            }
        ?>

<a href="<?= $backUrl ?>" class="btn-base btn-back">
    <i class="fas fa-arrow-left"></i> QUAY LẠI DANH SÁCH
</a>
</footer>

<!-- CSS BỔ SUNG CHO NÚT SỬA -->
<style>
    .btn-edit-blue { background: #3b82f6; color: white; }
    .btn-edit-blue:hover { background: #2563eb; }
</style>

<!-- SCRIPT XỬ LÝ XÓA NHANH (Dùng SweetAlert2) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function handleDeleteFromDetail(id) {
    Swal.fire({
        title: 'Xác nhận xóa bài?',
        text: "Hành động này sẽ gỡ bài viết vĩnh viễn khỏi hệ thống!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Xóa ngay',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/post/delete/' + id;
            document.body.appendChild(form);
            form.submit();
        }
    })
}
</script>
</div>

</body>
</html>
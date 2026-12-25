<style>
/* --- MY POSTS ADMIN STYLE PREMIUM --- */
.my-posts-container { display: flex; flex-direction: column; gap: 20px; }

.admin-post-card {
    background: #fff; padding: 20px 25px; border-radius: 20px;
    display: flex; align-items: center; gap: 25px;
    border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    transition: all 0.3s ease;
}

.admin-post-card:hover {
    transform: translateX(10px);
    box-shadow: 0 10px 30px rgba(13, 148, 136, 0.08);
    border-color: var(--admin-primary);
}

.post-visual { width: 140px; height: 95px; border-radius: 15px; overflow: hidden; flex-shrink: 0; position: relative; }
.post-visual img { width: 100%; height: 100%; object-fit: cover; }

/* Badge trạng thái lồng vào ảnh */
.status-pill-mini {
    position: absolute; top: 8px; left: 8px; padding: 4px 10px;
    border-radius: 6px; font-size: 10px; font-weight: 800;
    text-transform: uppercase; color: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.status-pill-mini.approved { background: #10b981; }
.status-pill-mini.pending { background: #f59e0b; }

.post-main-data { flex: 1; }
.post-main-data h4 { font-size: 18px; font-weight: 800; color: #1e293b; margin-bottom: 8px; line-height: 1.4; }
.post-meta-tags { display: flex; gap: 15px; font-size: 13px; color: #94a3b8; font-weight: 600; }
.post-meta-tags i { color: var(--admin-primary); }

/* Chỉ số thống kê dàn hàng ngang */
.post-stats-group {
    display: flex; gap: 25px; padding: 0 35px;
    border-left: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9;
}

.stat-box-small { text-align: center; min-width: 60px; }
.stat-box-small strong { display: block; font-size: 18px; color: #1e293b; }
.stat-box-small span { font-size: 10px; text-transform: uppercase; color: #94a3b8; font-weight: 800; }

.post-actions-group { display: flex; gap: 10px; }
.action-btn-circle {
    width: 40px; height: 40px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    text-decoration: none; transition: 0.3s; font-size: 16px; border: none; cursor: pointer;
}

.action-btn-circle.view { background: #f0fdfa; color: #0d9488; }
.action-btn-circle.edit { background: #eff6ff; color: #3b82f6; }
.action-btn-circle.delete { background: #fff1f2; color: #f43f5e; }
.action-btn-circle:hover { transform: translateY(-5px); filter: brightness(0.9); }

.empty-box { text-align: center; padding: 100px 0; background: #fff; border-radius: 30px; border: 2px dashed #e2e8f0; }
</style>

<div class="my-posts-container">
    <?php if (empty($posts)): ?>
        <div class="empty-box">
            <i class="fas fa-feather-alt" style="font-size: 48px; color: #e2e8f0; margin-bottom: 20px;"></i>
            <h3 style="color: #64748b;">Bạn chưa đăng bài viết nào</h3>
            <p style="color: #94a3b8; margin-bottom: 20px;">Hãy bắt đầu viết bài đầu tiên của bạn!</p>
            <a href="/admin/posts/create" class="btn btn-primary">Viết bài mới</a>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="admin-post-card">
                <!-- 1. Vùng ảnh + Trạng thái -->
                <div class="post-visual">
                    <img src="<?= htmlspecialchars($post['image'] ?? '/assets/images/placeholder.jpg') ?>">
                    <span class="status-pill-mini <?= strtolower($post['status']) ?>">
                        <?= $post['status'] ?>
                    </span>
                </div>

                <!-- 2. Vùng thông tin -->
                <div class="post-main-data">
                    <h4><?= htmlspecialchars($post['title']) ?></h4>
                    <div class="post-meta-tags">
                        <span><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($post['location'] ?? 'Việt Nam') ?></span>
                    </div>
                </div>

                <!-- 3. Vùng thống kê (Lượt xem / Thích / Cmt) -->
                <div class="post-stats-group">
                    <div class="stat-box-small">
                        <strong><?= number_format($post['views'] ?? 0) ?></strong>
                        <span>Xem</span>
                    </div>
                    <div class="stat-box-small">
                        <strong><?= number_format($post['like_count'] ?? 0) ?></strong>
                        <span>Thích</span>
                    </div>
                    <div class="stat-box-small">
                        <strong><?= number_format($post['comment_count'] ?? 0) ?></strong>
                        <span>Cmt</span>
                    </div>
                </div>

                <!-- 4. Vùng hành động -->
                <div class="post-actions-group">
                    <!-- LINK VIEW: Sửa về /admin/post/ID để không dính Header xanh -->
                    <a href="/admin/post/<?= $post['id'] ?>" target="_blank" class="action-btn-circle view" title="Xem bản Preview">
                        <i class="fas fa-eye"></i>
                    </a>
                    
                    <a href="/admin/post/edit/<?= $post['id'] ?>" class="action-btn-circle edit" title="Sửa nội dung">
                        <i class="fas fa-edit"></i>
                    </a>
                    
                    <button type="button" class="action-btn-circle delete" title="Xóa bài" 
                            onclick="confirmDeleteAdminPost('<?= $post['id'] ?>')">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function confirmDeleteAdminPost(id) {
    Swal.fire({
        title: 'Xóa bài viết này?',
        text: "Dữ liệu sẽ bị xóa vĩnh viễn và không thể khôi phục!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Xác nhận xóa',
        cancelButtonText: 'Hủy',
        borderRadius: '15px'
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
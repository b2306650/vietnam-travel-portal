<style>
/* --- BỘ LỌC TRẠNG THÁI --- */
.filters-wrapper {
    background: #fff;
    padding: 15px 25px;
    border-radius: 16px;
    margin-bottom: 30px;
    box-shadow: var(--shadow);
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #f1f5f9;
}

.filter-group {
    display: flex;
    gap: 10px;
    align-items: center;
}

.filter-label {
    font-weight: 700;
    color: #64748b;
    font-size: 13px;
    text-transform: uppercase;
    margin-right: 10px;
}

.tab-pill {
    padding: 8px 20px;
    background: #f8fafc;
    color: #64748b;
    border-radius: 100px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
    border: 1px solid #e2e8f0;
}

.tab-pill:hover {
    background: #f1f5f9;
    color: var(--admin-primary);
}

.tab-pill.active {
    background: var(--admin-primary);
    color: #fff;
    border-color: var(--admin-primary);
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
}

/* --- BẢNG DỮ LIỆU --- */
.admin-table-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid #f1f5f9;
}

.premium-table {
    width: 100%;
    border-collapse: collapse;
}

.premium-table thead {
    background: #f8fafc;
    border-bottom: 2px solid #f1f5f9;
}

.premium-table th {
    padding: 18px 25px;
    text-align: left;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #64748b;
    font-weight: 800;
}

.premium-table td {
    padding: 20px 25px;
    border-bottom: 1px solid #f8fafc;
    color: #1e293b;
    vertical-align: middle;
}

.premium-table tbody tr:hover {
    background-color: #fcfdfe;
}

/* --- TRẠNG THÁI BADGE --- */
.badge {
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.badge-pending { background: #fffbeb; color: #b45309; } /* Vàng nhạt */
.badge-approved { background: #f0fdf4; color: #15803d; } /* Xanh nhạt */
.badge-rejected { background: #fef2f2; color: #b91c1c; } /* Đỏ nhạt */

/* --- THAO TÁC --- */
.btn-view-detail {
    padding: 8px 16px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-view-detail:hover {
    background: var(--admin-primary);
    color: #fff;
    transform: translateY(-2px);
}

.post-title-link {
    font-weight: 700;
    color: #1e293b;
    text-decoration: none;
    font-size: 15px;
}

.post-title-link:hover { color: var(--admin-primary); }

.author-info-small {
    display: flex;
    align-items: center;
    gap: 10px;
}

.author-info-small img {
    width: 28px; height: 28px; border-radius: 50%; object-fit: cover;
}
</style>

<div class="filters-wrapper">
    <div class="filter-group">
        <span class="filter-label">Trạng thái bài viết:</span>
        <a href="/admin/all-posts" class="tab-pill <?= empty($status) ? 'active' : '' ?>">Tất cả</a>
        <a href="/admin/all-posts?status=pending" class="tab-pill <?= $status === 'pending' ? 'active' : '' ?>">Đang chờ</a>
        <a href="/admin/all-posts?status=approved" class="tab-pill <?= $status === 'approved' ? 'active' : '' ?>">Đã duyệt</a>
        <a href="/admin/all-posts?status=rejected" class="tab-pill <?= $status === 'rejected' ? 'active' : '' ?>">Từ chối</a>
    </div>
    <div class="table-total">
        <span style="color: #94a3b8; font-size: 14px;">Hiển thị: <strong><?= count($posts) ?></strong> bài viết</span>
    </div>
</div>

<div class="admin-table-card">
    <?php if (!empty($posts)): ?>
        <table class="premium-table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Bài viết</th>
                    <th>Tác giả</th>
                    <th>Ngày đăng</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td style="color: #94a3b8; font-weight: 700;">#<?= $post['id'] ?></td>
                    <td>
                        <a href="/admin/post/<?= $post['id'] ?>" class="post-title-link">
                            <?= htmlspecialchars(mb_substr($post['title'], 0, 50)) ?><?= strlen($post['title']) > 50 ? '...' : '' ?>
                        </a>
                    </td>
  <td>
    <div class="author-pill" style="display: flex; align-items: center; gap: 12px;">
        <!-- Phần hiển thị ảnh đại diện -->
        <img src="<?= !empty($post['avatar']) ? $post['avatar'] : '/assets/images/default-avatar.png' ?>" 
             style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.05);"
             onerror="this.src='/assets/images/default-avatar.png'">
             
        <div>
            <span style="display: block; font-weight: 700; font-size: 14px; color: #1e293b;">
                <?= htmlspecialchars($post['username'] ?? 'Thành viên') ?>
            </span>
            <span style="font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase;">
                Member
            </span>
        </div>
    </div>
</td>
                    <td style="font-size: 13px; color: #64748b;">
                        <i class="far fa-clock"></i> <?= date('d/m/Y', strtotime($post['created_at'])) ?>
                    </td>
                    <td>
                        <?php 
                            $st = strtolower($post['status']); 
                            $badgeClass = "badge-" . $st;
                            $icon = match($st) {
                                'approved' => 'fa-check-circle',
                                'rejected' => 'fa-times-circle',
                                default => 'fa-hourglass-half'
                            };
                        ?>
                        <span class="badge <?= $badgeClass ?>">
                            <i class="fas <?= $icon ?>"></i> <?= htmlspecialchars($post['status']) ?>
                        </span>
                    </td>
                    <td style="text-align: right;">
                       <a href="/admin/post/<?= $post['id'] ?>?from=posts" class="btn-view-detail">Xem chi tiết</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 80px 0; color: #94a3b8;">
            <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 20px; opacity: 0.3;"></i>
            <p>Không có bài viết nào khớp với bộ lọc hiện tại.</p>
        </div>
    <?php endif; ?>
</div>
<style>
    /* Card & Table Style */
    .admin-table-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #f1f5f9; margin: 20px 0; overflow: visible; }
    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table th { padding: 15px 25px; text-align: left; color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 800; border-bottom: 2px solid #f1f5f9; }
    .premium-table td { padding: 15px 25px; border-bottom: 1px solid #f8fafc; vertical-align: middle; }

    /* Search & Layout */
    .search-section { padding: 25px 30px; background: #f8fafc; border-bottom: 1px solid #f1f5f9; display: flex; gap: 15px; }
    .search-input { flex: 1; max-width: 400px; padding: 12px 20px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; }
    .btn-search { padding: 10px 25px; background: #0d9488; color: white; border-radius: 12px; font-weight: 700; border: none; cursor: pointer; }

    /* Avatar & User Info */
    .user-item { display: flex; align-items: center; gap: 12px; }
    .avatar-img { width: 42px; height: 42px; border-radius: 12px; object-fit: cover; border: 2px solid #fff; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
    .avatar-letter { width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #0d9488, #2dd4bf); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; box-shadow: 0 3px 8px rgba(13,148,136,0.2); }

    /* Status Pill */
    .status-pill { padding: 5px 12px; border-radius: 100px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; }
    .status-active { background: #ecfdf5; color: #10b981; }
    .status-banned { background: #fff1f2; color: #f43f5e; }

    /* Action Buttons */
    .action-cell { display: flex; justify-content: flex-end; align-items: center; gap: 10px; min-width: 250px; }
    .btn-main { padding: 8px 16px; border-radius: 10px; font-weight: 700; border: none; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 6px; }
    .btn-lock-init { background: #f1f5f9; color: #475569; }
    .btn-unlock-now { background: #ecfdf5; color: #10b981; text-decoration: none; font-size: 13px; }
    .btn-confirm-lock { background: #f43f5e; color: white; }

    /* Ban Menu (Ẩn mặc định) */
    .ban-options-popup { display: none; align-items: center; gap: 5px; background: #fff; padding: 5px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .ban-options-popup.show { display: flex; animation: slideIn 0.3s ease; }
    .select-ban { padding: 6px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 12px; outline: none; }

    @keyframes slideIn { from { opacity: 0; transform: translateX(10px); } to { opacity: 1; transform: translateX(0); } }
</style>

<div class="admin-table-card">
    <div class="search-section">
        <form action="/admin/users" method="GET" style="display: flex; gap: 10px; width: 100%;">
            <input type="text" name="search" class="search-input" placeholder="Tìm tên hoặc ID..." value="<?= htmlspecialchars($search ?? '') ?>">
            <button type="submit" class="btn-search">Tìm kiếm</button>
            <?php if($search): ?><a href="/admin/users" style="align-self: center; font-size: 13px; color: #94a3b8;">Xóa</a><?php endif; ?>
        </form>
    </div>

    <table class="premium-table">
        <thead>
            <tr>
                <th style="width: 60px;">ID</th>
                <th>Thành viên</th>
                <th>Trạng thái</th>
                <th style="text-align: right;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td style="color: #94a3b8; font-weight: 700;">#<?= $u['id'] ?></td>
                <td>
                    <div class="user-item">
                        <?php if (!empty($u['avatar'])): ?>
                            <img src="<?= $u['avatar'] ?>" class="avatar-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="avatar-letter" style="display:none;"><?= strtoupper(substr($u['username'], 0, 1)) ?></div>
                        <?php else: ?>
                            <div class="avatar-letter"><?= strtoupper(substr($u['username'], 0, 1)) ?></div>
                        <?php endif; ?>
                        <div class="user-info-text">
                            <b style="display:block;"><?= htmlspecialchars($u['username']) ?></b>
                            <small style="color: #94a3b8;"><?= htmlspecialchars($u['email']) ?></small>
                        </div>
                    </div>
                </td>
                <td>
                    <?php 
                        $is_banned = ($u['status'] === 'banned');
                        if ($is_banned && !empty($u['banned_until']) && strtotime($u['banned_until']) < time()) { $is_banned = false; }
                    ?>
                    <div class="status-pill <?= !$is_banned ? 'status-active' : 'status-banned' ?>">
                        <i class="fas <?= !$is_banned ? 'fa-check-circle' : 'fa-user-clock' ?>"></i>
                        <?= !$is_banned ? 'Hoạt động' : 'Đang bị khóa' ?>
                    </div>
                    <?php if($is_banned && !empty($u['banned_until'])): ?>
                        <div style="font-size: 10px; color: #f43f5e; margin-top: 3px;">Hết hạn: <?= date('d/m/Y H:i', strtotime($u['banned_until'])) ?></div>
                    <?php endif; ?>
                </td>
                <td class="action-cell">
                    <?php if(!$is_banned): ?>
                        <!-- Nút Khóa ban đầu -->
                        <button type="button" class="btn-main btn-lock-init" onclick="showBanMenu(<?= $u['id'] ?>)" id="lock-btn-<?= $u['id'] ?>">
                            <i class="fas fa-lock"></i> Khóa
                        </button>
                        
                        <!-- Menu chọn thời gian (ẩn) -->
                      <!-- Tìm đoạn Form khóa trong users.php và thay bằng đoạn này -->
<form action="/admin/users/ban/<?= $u['id'] ?>" method="POST" class="ban-options-popup" id="ban-menu-<?= $u['id'] ?>">
    <select name="ban_days" class="select-ban">
        <option value="-1">Vĩnh viễn</option>
        <option value="3">3 ngày</option>
        <option value="7">7 ngày</option>
        <option value="14">14 ngày</option>
    </select>
    <!-- Gửi kèm lý do mặc định ẩn đi hoặc để Controller tự xử lý -->
    <input type="hidden" name="ban_reason" value="Vi phạm quy định cộng đồng">
    
    <button type="submit" class="btn-main btn-confirm-lock">Khóa</button>
    <button type="button" class="btn-main" style="background:none;" onclick="hideBanMenu(<?= $u['id'] ?>)">
        <i class="fas fa-times"></i>
    </button>
</form>
                    <?php else: ?>
                        <!-- Nút Mở khóa ngay -->
                        <form action="/admin/users/ban/<?= $u['id'] ?>" method="POST">
                            <input type="hidden" name="ban_days" value="0">
                            <button type="submit" class="btn-main btn-unlock-now">
                                <i class="fas fa-unlock"></i> Mở khóa ngay
                            </button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function showBanMenu(userId) {
    document.getElementById('lock-btn-' + userId).style.display = 'none';
    document.getElementById('ban-menu-' + userId).classList.add('show');
}

function hideBanMenu(userId) {
    document.getElementById('lock-btn-' + userId).style.display = 'flex';
    document.getElementById('ban-menu-' + userId).classList.remove('show');
}
</script>
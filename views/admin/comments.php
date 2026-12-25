<style>
/* --- CONTAINER & TABLE --- */
.comments-admin-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: var(--shadow);
    border: 1px solid #f1f5f9;
    overflow: hidden;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead {
    background: #f8fafc;
    border-bottom: 2px solid #f1f5f9;
}

.modern-table th {
    padding: 18px 25px;
    text-align: left;
    font-size: 13px;
    text-transform: uppercase;
    color: #64748b;
    font-weight: 800;
}

.modern-table td {
    padding: 20px 25px;
    border-bottom: 1px solid #f8fafc;
    vertical-align: top; /* Để nội dung bình luận dài không bị lệch */
}

/* --- COMMENT CONTENT BUBBLE --- */
.comment-bubble {
    background: #f1f5f9;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 14px;
    color: #334155;
    line-height: 1.6;
    max-height: 120px;
    overflow-y: auto;
    border: 1px solid #e2e8f0;
}

.post-ref {
    display: block;
    font-size: 12px;
    color: var(--admin-primary);
    font-weight: 700;
    margin-bottom: 8px;
    text-decoration: none;
}

.post-ref:hover { text-decoration: underline; }

/* --- STATUS BADGES --- */
.badge-status {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.status-pending { background: #fffbeb; color: #b45309; }
.status-approved { background: #f0fdf4; color: #15803d; }
.status-rejected { background: #fef2f2; color: #b91c1c; }

/* --- ACTION BUTTONS --- */
.action-flex {
    display: flex;
    gap: 8px;
}

.btn-action-modern {
    padding: 8px 14px;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-approve-modern { background: #ecfdf5; color: #10b981; }
.btn-approve-modern:hover { background: #10b981; color: #fff; }

.btn-reject-modern { background: #fff1f2; color: #f43f5e; }
.btn-reject-modern:hover { background: #f43f5e; color: #fff; }

.user-info-admin {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-info-admin i { color: #94a3b8; }
</style>

<div class="comments-admin-card">
    <?php if (!empty($comments)): ?>
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Người đăng</th>
                    <th style="width: 50%;">Nội dung bình luận</th>
                    <th style="width: 15%;">Trạng thái</th>
                    <th style="width: 20%; text-align: right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comments as $c): ?>
                <tr>
                    <!-- CỘT 1: USER -->
                    <td>
                        <div class="user-info-admin">
                            <i class="fas fa-user-circle fa-lg"></i>
                            <strong><?= htmlspecialchars($c['username'] ?? 'Ẩn danh') ?></strong>
                        </div>
                        <small style="color: #94a3b8;"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></small>
                    </td>

                    <!-- CỘT 2: CONTENT -->
                    <td>
                        <a href="/post/<?= $c['post_slug'] ?>" target="_blank" class="post-ref">
                            <i class="fas fa-link"></i> Bài: <?= htmlspecialchars(mb_substr($c['post_title'] ?? 'N/A', 0, 40)) ?>...
                        </a>
                        <div class="comment-bubble">
                            <?= nl2br(htmlspecialchars($c['content'])) ?>
                        </div>
                    </td>

                    <!-- CỘT 3: STATUS -->
                    <td>
                        <?php 
                            $status = $c['status'] ?? 'pending';
                            $statusClass = 'status-' . strtolower($status);
                            $icon = match($status) {
                                'approved' => 'fa-check',
                                'rejected' => 'fa-eye-slash',
                                default => 'fa-clock'
                            };
                        ?>
                        <span class="badge-status <?= $statusClass ?>">
                            <i class="fas <?= $icon ?>"></i> <?= htmlspecialchars($status) ?>
                        </span>
                    </td>

                    <!-- CỘT 4: ACTIONS -->
                    <td style="text-align: right;">
                        <div class="action-flex" style="justify-content: flex-end;">
                            <!-- DUYỆT -->
                            <form method="POST" action="/admin/comments/approve">
                                <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                                <button class="btn-action-modern btn-approve-modern" type="submit" onclick="confirmApprove(this)">
                                    <i class="fas fa-check"></i> Hiện
                                </button>
                            </form>

                            <!-- TỪ CHỐI -->
                            <form method="POST" action="/admin/comments/reject">
                                <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                                <button class="btn-action-modern btn-reject-modern" type="submit" onclick="confirmReject(this)">
                                    <i class="fas fa-eye-slash"></i> Ẩn
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 100px 40px; color: #94a3b8;">
            <i class="fas fa-comments" style="font-size: 64px; margin-bottom: 20px; opacity: 0.2;"></i>
            <h3>Tuyệt vời!</h3>
            <p>Tất cả bình luận đã được xử lý xong.</p>
        </div>
    <?php endif; ?>
</div>
<script>
// 1. Hàm xác nhận DUYỆT bình luận
function confirmApproveComment(btn) {
    const form = btn.closest('form');
    Swal.fire({
        title: '<span style="font-size: 18px; font-weight: 800; color: #1e293b;">Duyệt bình luận</span>',
        text: "Hiển thị bình luận này công khai?",
        icon: 'question',
        iconColor: '#0d9488',
        width: '380px',
        padding: '2em',
        background: '#fff',
        showCancelButton: true,
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy',
        confirmButtonColor: '#0d9488',
        cancelButtonColor: '#f1f5f9',
        reverseButtons: true,
        borderRadius: '24px',
        customClass: {
            confirmButton: 'swal-pill-button',
            cancelButton: 'swal-pill-button-cancel'
        }
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
}

// 2. Hàm xác nhận ẨN/TỪ CHỐI bình luận
function confirmRejectComment(btn) {
    const form = btn.closest('form');
    Swal.fire({
        title: '<span style="font-size: 18px; font-weight: 800; color: #1e293b;">Ẩn bình luận</span>',
        text: "Bạn chắc chắn muốn ẩn bình luận này?",
        icon: 'warning',
        iconColor: '#f43f5e',
        width: '380px',
        padding: '2em',
        background: '#fff',
        showCancelButton: true,
        confirmButtonText: 'Xác nhận ẩn',
        cancelButtonText: 'Hủy',
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#f1f5f9',
        reverseButtons: true,
        borderRadius: '24px',
        customClass: {
            confirmButton: 'swal-pill-button',
            cancelButton: 'swal-pill-button-cancel'
        }
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
}
</script>

<style>
/* Style bổ trợ cho nút bấm của SweetAlert xịn hơn */
.swal-pill-button {
    border-radius: 50px !important;
    padding: 10px 25px !important;
    font-weight: 700 !important;
    font-size: 13px !important;
}
.swal-pill-button-cancel {
    border-radius: 50px !important;
    padding: 10px 25px !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    color: #64748b !important;
}
</style>
<!-- NÂNG CẤP GIAO DIỆN PHÊ DUYỆT BÀI VIẾT V5 -->
<style>
/* --- CONTAINER --- */
.pending-container {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    border: 1px solid rgba(226, 232, 240, 0.8);
    overflow: hidden;
}

/* --- TABLE UPGRADE --- */
.table-v5 {
    width: 100%;
    border-collapse: collapse;
}

.table-v5 thead {
    background: #f8fafc;
}

.table-v5 th {
    padding: 20px 25px;
    text-align: left;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #94a3b8;
    font-weight: 800;
}

.table-v5 tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f1f5f9;
}

.table-v5 tbody tr:hover {
    background: #fcfdfe;
    transform: scale(1.002);
    box-shadow: inset 4px 0 0 #0d9488;
}

.table-v5 td {
    padding: 20px 15px;
    vertical-align: middle;
}

/* --- POST INFO WITH THUMBNAIL --- */
.post-cell {
    display: flex;
    align-items: center;
    gap: 15px;
}

.post-thumb {
    width: 80px;
    height: 55px;
    border-radius: 12px;
    object-fit: cover;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
}

.post-content-meta h4 {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 4px 0;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* --- AUTHOR AVATAR --- */
.author-pill {
    display: flex;
    align-items: center;
    gap: 10px;
}

.auth-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #0d9488;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
}

/* --- ACTION BUTTONS --- */
.action-stack {
    display: flex;
    align-items: center;
    gap: 8px;
    justify-content: flex-end;
}

.btn-v5 {
    height: 38px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 15px;
    border: none;
    cursor: pointer;
    transition: 0.2s;
    text-decoration: none;
}

.btn-v5.view { background: #f1f5f9; color: #475569; }
.btn-v5.view:hover { background: #e2e8f0; }

.btn-v5.approve { 
    background: #0d9488; 
    color: #fff; 
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
}
.btn-v5.approve:hover { background: #0f766e; transform: translateY(-2px); }

/* --- REJECT UI --- */
.reject-box-v5 {
    display: flex;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 3px;
    width: 200px;
}

.reject-box-v5 input {
    background: transparent;
    border: none;
    padding: 0 10px;
    font-size: 12px;
    width: 100%;
    outline: none;
}

.btn-reject-v5 {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #f43f5e;
    color: white;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.btn-reject-v5:hover { background: #e11d48; }

/* --- EMPTY STATE --- */
.no-posts-v5 {
    padding: 80px 0;
    text-align: center;
}
.no-posts-v5 i { font-size: 50px; color: #cbd5e1; margin-bottom: 15px; }
</style>

<div class="pending-container">
    <?php if (!empty($pendingPosts)): ?>
        <table class="table-v5">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Nội dung hành trình</th>
                    <th>Người đăng</th>
                    <th>Thời gian</th>
                    <th style="text-align: center;">Kiểm duyệt</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingPosts as $post): ?>
                <tr>
                    <td style="font-weight: 800; color: #cbd5e1;">#<?= $post['id'] ?></td>
                    
                    <td>
                        <div class="post-cell">
                            <!-- Ảnh preview - Nếu database có trường image thì thay vào -->
                            <img src="<?= !empty($post['image']) ? $post['image'] : '/assets/images/placeholder.jpg' ?>" 
                                   class="post-thumb" 
             onerror="this.src='https://via.placeholder.com/150x100?text=No+Image'">
                            <div class="post-content-meta">
                                <h4><?= htmlspecialchars($post['title']) ?></h4>
                                <span style="font-size: 12px; color: #94a3b8;"><i class="fas fa-map-marker-alt"></i> Điểm đến: Việt Nam</span>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="author-pill">
                           <img src="<?= !empty($post['avatar']) ? $post['avatar'] : '/assets/images/default-avatar.png' ?>" 
             style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #eee;"
             onerror="this.src='/assets/images/default-avatar.png'">
             
                            <div>
                                <span style="display: block; font-weight: 700; font-size: 14px;"><?= htmlspecialchars($post['username'] ?? 'Thành viên') ?></span>
                                <span style="font-size: 11px; color: #64748b;">Member</span>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div style="font-size: 13px; color: #64748b; font-weight: 600;">
                            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($post['created_at'])) ?>
                        </div>
                        <div style="font-size: 11px; color: #94a3b8;"><?= date('H:i', strtotime($post['created_at'])) ?></div>
                    </td>

                    <td>
    <div class="action-stack">
        <!-- Xem chi tiết -->
        <a href="/admin/post/<?= $post['id'] ?>" class="btn-v5 view" title="Xem nội dung chi tiết">
            <i class="fas fa-eye"></i>
        </a>

        <!-- Form Duyệt: Sửa onclick truyền 'this' -->
        <form method="POST" action="/admin/approve" style="display:inline;">
            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
            <button type="button" class="btn-v5 approve" onclick="confirmApproveV5(this)">
                <i class="fas fa-check"></i> Duyệt
            </button>
        </form>

        <!-- Form Từ chối: Sửa onclick truyền 'this' -->
        <form method="POST" action="/admin/reject" style="display:inline;">
    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
    <!-- Không cần ô input text ở đây nữa -->
    <button type="button" class="btn-reject-v5" onclick="confirmRejectV5(this)" title="Từ chối bài viết">
        <i class="fas fa-times"></i>
    </button>
</form>
    </div>
</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-posts-v5">
            <i class="fas fa-coffee"></i>
            <h3 style="color: #475569;">Tuyệt vời! Đã duyệt hết bài.</h3>
            <p style="color: #94a3b8;">Bạn có thể nghỉ ngơi một chút rồi quay lại sau.</p>
        </div>
    <?php endif; ?>
</div>
<script>
// 1. Hàm Duyệt Bài (Gọn gàng & Chuyên nghiệp)
function confirmApproveV5(btn) {
    const form = btn.closest('form');
    Swal.fire({
        title: '<span style="font-size: 18px; font-weight: 800; color: #1e293b;">Xác nhận duyệt</span>',
        text: "Xuất bản bài viết này lên website?",
        icon: 'question',
        iconColor: '#0d9488',
        width: '380px', // Nhỏ gọn
        padding: '2em',
        showCancelButton: true,
        confirmButtonText: 'Duyệt ngay',
        cancelButtonText: 'Hủy',
        confirmButtonColor: '#0d9488',
        cancelButtonColor: '#f1f5f9',
        customClass: {
            confirmButton: 'swal-pill-button',
            cancelButton: 'swal-pill-button-cancel'
        },
        reverseButtons: true,
        borderRadius: '24px'
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
}

// 2. Hàm Từ Chối (Nhập lý do trực tiếp trong Popup - Cực gọn)
async function confirmRejectV5(btn) {
    const form = btn.closest('form');
    
    const { value: reason } = await Swal.fire({
        title: '<span style="font-size: 18px; font-weight: 800; color: #1e293b;">Từ chối bài viết</span>',
        input: 'text',
        inputLabel: 'Lý do từ chối (Gửi cho tác giả)',
        inputPlaceholder: 'Ví dụ: Nội dung chưa phù hợp...',
        icon: 'warning',
        iconColor: '#f43f5e',
        width: '380px', // Nhỏ gọn
        showCancelButton: true,
        confirmButtonText: 'Gửi từ chối',
        cancelButtonText: 'Hủy',
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#f1f5f9',
        reverseButtons: true,
        borderRadius: '24px',
        inputValidator: (value) => {
            if (!value) {
                return 'Bạn cần nhập lý do để từ chối!';
            }
        }
    });

    if (reason) {
        // Gán lý do vào input ẩn hoặc tạo input mới để gửi form
        let inputReason = form.querySelector('input[name="reason"]');
        if(!inputReason) {
            inputReason = document.createElement('input');
            inputReason.type = 'hidden';
            inputReason.name = 'reason';
            form.appendChild(inputReason);
        }
        inputReason.value = reason;
        form.submit();
    }
}
</script>

<style>
/* CSS để bo tròn nút bấm chuẩn Style Travel Glass */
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
.swal2-input {
    border-radius: 12px !important;
    font-size: 14px !important;
    height: 40px !important;
}
</style>
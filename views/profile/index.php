<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* --- CSS TỔNG THỂ CHO TRANG PROFILE --- */
.profile-page-wrapper { padding: 120px 0 80px; background: #f8fafc; min-height: 100vh; }

/* Top Bar: Thông tin người dùng */
.profile-top-bar { 
    display: flex; justify-content: space-between; align-items: center; 
    background: #fff; padding: 30px 40px; border-radius: 24px; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 40px; border: 1px solid #f1f5f9;
}
.user-identity { display: flex; align-items: center; gap: 25px; }
.avatar-container { position: relative; width: 100px; height: 100px; border-radius: 50%; border: 4px solid #f0fdfa; overflow: hidden; flex-shrink: 0; }
.avatar-container img { width: 100%; height: 100%; object-fit: cover; }
.camera-btn { position: absolute; bottom: 0; right: 0; background: var(--primary); color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid #fff; }

.user-info-text h1 { font-size: 26px; font-weight: 850; color: #1e293b; margin: 0; }
.badge-traveler { background: #f0fdfa; color: #0d9488; padding: 3px 12px; border-radius: 50px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
.email-row { color: #94a3b8; font-size: 14px; margin-top: 5px; }

/* Bố cục 2 cột */
.profile-main-grid { display: grid; grid-template-columns: 320px 1fr; gap: 40px; }

/* Cột trái: Thống kê */
.info-widget { background: #fff; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
.stats-pills-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
.stat-pill { padding: 15px; border-radius: 15px; text-align: center; }
.stat-pill.green { background: #f0fdfa; color: #0d9488; }
.stat-pill.red { background: #fff1f2; color: #f43f5e; }
.stat-pill strong { display: block; font-size: 20px; font-weight: 800; }
.stat-pill span { font-size: 10px; text-transform: uppercase; font-weight: 700; opacity: 0.8; }

.details-list { list-style: none; padding: 20px 0; border-top: 1px solid #f1f5f9; }
.details-list li { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; font-size: 14px; }
.details-list i { color: #94a3b8; width: 20px; }

/* Cột phải: Danh sách bài viết (Journal Card) */
.journal-card-premium { 
    background: #fff; border-radius: 20px; padding: 15px; display: flex; gap: 20px; 
    border: 1px solid #f1f5f9; margin-bottom: 20px; transition: 0.3s;
}
.journal-card-premium:hover { transform: translateX(10px); border-color: var(--primary); }
.journal-thumb { position: relative; width: 200px; height: 130px; border-radius: 15px; overflow: hidden; flex-shrink: 0; }
.journal-thumb img { width: 100%; height: 100%; object-fit: cover; }
.journal-status { position: absolute; top: 10px; left: 10px; padding: 4px 10px; border-radius: 6px; font-size: 10px; font-weight: 800; color: white; text-transform: uppercase; }
.journal-status.approved { background: #10b981; }
.journal-status.pending { background: #f59e0b; }

.journal-info { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
.journal-info h4 { font-size: 18px; color: #1e293b; margin: 0; }
.journal-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; padding-top: 10px; border-top: 1px solid #f8fafc; }
.j-stats { font-size: 12px; color: #94a3b8; font-weight: 700; display: flex; gap: 12px; }
.j-btns { display: flex; gap: 8px; }
.btn-circle-sm { width: 35px; height: 35px; border-radius: 10px; display: flex; align-items: center; justify-content: center; text-decoration: none; color: #64748b; background: #f1f5f9; }
.btn-circle-sm.view:hover { background: #f0fdfa; color: #0d9488; }
.btn-circle-sm.delete:hover { background: #fff1f2; color: #f43f5e; }

/* Nút sửa tên */
.edit-name-box { background: #fff; padding: 25px; border-radius: 20px; border-left: 5px solid var(--primary); margin-bottom: 30px; box-shadow: var(--shadow); }
.inline-form { display: flex; gap: 10px; margin-top: 10px; }
.inline-form input { flex: 1; padding: 12px; border-radius: 10px; border: 1px solid #eee; outline: none; }
.profile-page-wrapper { padding: 120px 0 80px; background: #f8fafc; min-height: 100vh; }
.profile-top-bar { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 30px 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 40px; border: 1px solid #f1f5f9; }
.user-identity { display: flex; align-items: center; gap: 25px; }
.avatar-container { position: relative; width: 100px; height: 100px; border-radius: 50%; border: 4px solid #f0fdfa; overflow: hidden; flex-shrink: 0; }
.avatar-container img { width: 100%; height: 100%; object-fit: cover; }
.camera-btn { position: absolute; bottom: 0; right: 0; background: var(--primary); color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid #fff; }
.user-info-text h1 { font-size: 26px; font-weight: 850; color: #1e293b; margin: 0; }
.badge-traveler { background: #f0fdfa; color: #0d9488; padding: 3px 12px; border-radius: 50px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
.email-row { color: #94a3b8; font-size: 14px; margin-top: 5px; }
.profile-main-grid { display: grid; grid-template-columns: 320px 1fr; gap: 40px; }
.info-widget { background: #fff; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
.stats-pills-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
.stat-pill { padding: 15px; border-radius: 15px; text-align: center; }
.stat-pill.green { background: #f0fdfa; color: #0d9488; }
.stat-pill.red { background: #fff1f2; color: #f43f5e; }
.stat-pill strong { display: block; font-size: 20px; font-weight: 800; }
.stat-pill span { font-size: 10px; text-transform: uppercase; font-weight: 700; opacity: 0.8; }
.journal-card-premium { background: #fff; border-radius: 20px; padding: 15px; display: flex; gap: 20px; border: 1px solid #f1f5f9; margin-bottom: 20px; transition: 0.3s; }
.journal-thumb { position: relative; width: 200px; height: 130px; border-radius: 15px; overflow: hidden; flex-shrink: 0; }
.journal-thumb img { width: 100%; height: 100%; object-fit: cover; }
.journal-status { position: absolute; top: 10px; left: 10px; padding: 4px 10px; border-radius: 6px; font-size: 10px; font-weight: 800; color: white; text-transform: uppercase; }
.journal-status.approved { background: #10b981; }
.journal-status.pending { background: #f59e0b; }
.journal-info { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
.journal-info h4 { font-size: 18px; color: #1e293b; margin: 0; }
.journal-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; padding-top: 10px; border-top: 1px solid #f8fafc; }
.j-stats { font-size: 12px; color: #94a3b8; font-weight: 700; display: flex; gap: 12px; }
.j-btns { display: flex; gap: 8px; }
.btn-circle-sm { width: 35px; height: 35px; border-radius: 10px; display: flex; align-items: center; justify-content: center; text-decoration: none; color: #64748b; background: #f1f5f9; border:none; cursor:pointer; }
.btn-circle-sm.view:hover { background: #f0fdfa; color: #0d9488; }
.btn-circle-sm.delete:hover { background: #fff1f2; color: #f43f5e; }
.edit-name-box { background: #fff; padding: 25px; border-radius: 20px; border-left: 5px solid var(--primary); margin-bottom: 30px; box-shadow: var(--shadow); }
.inline-form { display: flex; gap: 10px; margin-top: 10px; }
.inline-form input { flex: 1; padding: 12px; border-radius: 10px; border: 1px solid #eee; outline: none; }

</style>

<main class="profile-page-wrapper">
    <div class="container">
    <!-- 1. TOP BAR -->
        <section class="profile-top-bar">
            <div class="user-identity">
                <div class="avatar-container">
                    <img src="<?= (!empty($profile['avatar'])) ? htmlspecialchars($profile['avatar']) : '/assets/images/default-avatar.png' ?>" alt="Avatar">
                    <label for="avatarInput" class="camera-btn"><i class="fas fa-camera"></i></label>
                    <form action="/profile/update" method="POST" enctype="multipart/form-data" id="avatarForm">
                        <input type="file" id="avatarInput" name="avatar" hidden onchange="document.getElementById('avatarForm').submit()">
                    </form>
                </div>
                <div class="user-info-text">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <h1><?= htmlspecialchars($profile['username']) ?></h1>
                        <span class="badge-traveler">Traveler</span>
                    </div>
                    <p class="email-row"><i class="far fa-envelope"></i> <?= htmlspecialchars($profile['email']) ?></p>
                </div>
            </div>
            <div class="top-actions">
                <button class="btn btn-outline" onclick="toggleEditName()" style="border-radius: 12px; padding: 12px 20px; font-weight: 700;">Chỉnh sửa tên</button>
                <a href="/posts/create" class="btn btn-primary" style="border-radius: 12px; padding: 12px 25px; font-weight: 700;">+ Viết bài mới</a>
            </div>
        </section>

        <!-- FORM SỬA TÊN -->
        <div id="editNameBox" class="edit-name-box" style="display: none;">
            <h3>Cập nhật tên hiển thị</h3>
            <form action="/profile/update" method="POST" class="inline-form">
                <input type="text" name="username" value="<?= htmlspecialchars($profile['username']) ?>">
                <button type="submit" class="btn btn-primary">Lưu</button>
                <button type="button" class="btn" onclick="toggleEditName()">Hủy</button>
            </form>
        </div>

        <!-- 2. MAIN GRID -->
        <div class="profile-main-grid">
            <aside class="sidebar-info">
                <div class="info-widget">
                    <h3 style="margin-bottom: 20px; font-size: 18px;">Thống kê của bạn</h3>
                    <div class="stats-pills-row">
                        <div class="stat-pill green">
                            <strong><?= $totalPosts ?? 0 ?></strong>
                            <span>Bài viết</span>
                        </div>
                        <div class="stat-pill red">
                            <strong><?= $totalLikes ?? 0 ?></strong>
                            <span>Yêu thích</span>
                        </div>
                    </div>
                    <ul class="details-list">
                        <li><i class="fas fa-user-clock"></i> Ngày gia nhập: <?= date('d/m/Y', strtotime($profile['created_at'])) ?></li>
                        <li><i class="fas fa-map-marker-alt"></i> Địa điểm: Việt Nam</li>
                    </ul>
                </div>
            </aside>

            <!-- Cột Phải: Danh sách bài viết -->
            <section class="main-journal-area">
                <h3 style="margin-bottom: 25px; font-weight: 850;">Nhật ký hành trình</h3>
                
                <?php if (empty($posts)): ?>
                    <div style="background: #fff; padding: 60px; border-radius: 24px; text-align: center; border: 1px solid #eee;">
                        <p style="color: #94a3b8;">Bạn chưa chia sẻ hành trình nào.</p>
                        <a href="/posts/create" style="color: #0d9488; font-weight: 700; text-decoration: none;">Đăng bài ngay!</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="journal-card-premium">
                            <div class="journal-thumb">
                                <img src="<?= !empty($post['image']) ? $post['image'] : '/assets/images/placeholder.jpg' ?>">
                                <span class="journal-status <?= strtolower($post['status']) ?>"><?= $post['status'] ?></span>
                            </div>
                            <div class="journal-info">
                                <div>
                                    <h4><?= htmlspecialchars($post['title']) ?></h4>
                                    <span style="font-size: 12px; color: #94a3b8; font-weight: 600;"><?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                                    <p style="font-size: 14px; color: #64748b; margin-top: 10px;"><?= mb_substr(strip_tags($post['content']), 0, 100) ?>...</p>
                                </div>
                                <div class="journal-footer">
                                    <div class="j-stats">
                                        <span><i class="far fa-heart"></i> <?= $post['like_count'] ?? 0 ?></span>
                                        <span><i class="far fa-eye"></i> <?= $post['views'] ?? 0 ?></span>
                                    </div>
                                    <div class="j-btns">
                                        <!-- Nút Xem chi tiết -->
                                        <a href="/post/<?= $post['slug'] ?>" class="btn-circle-sm view" title="Xem"><i class="fas fa-eye"></i></a>
                                        
                                        <!-- Nút Xóa Đã Sửa (Dùng JS để không hiện IP và không cần vào detail) -->
                                        <button type="button" class="btn-circle-sm delete" title="Xóa" onclick="handleDeletePost('<?= $post['slug'] ?>')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<!-- JAVASCRIPT XỬ LÝ XÓA XỊN XÒ -->
<script>
function toggleEditName() {
    var x = document.getElementById("editNameBox");
    x.style.display = (x.style.display === "none") ? "block" : "none";
}

function handleDeletePost(slug) {
    Swal.fire({
        title: 'Bạn muốn xóa bài viết?',
        text: "Hành động này không thể hoàn tác, bài viết sẽ bị gỡ khỏi hệ thống!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e', // Màu đỏ
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Xóa ngay',
        cancelButtonText: 'Hủy',
        borderRadius: '20px'
    }).then((result) => {
        if (result.isConfirmed) {
            // Tạo form giả lập POST để gửi yêu cầu xóa
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/post/' + slug + '/delete';
            
            // Đính kèm CSRF token (Rất quan trọng cho bảo mật)
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?= $csrf_token ?? "" ?>';
            
            form.appendChild(csrfInput);
            document.body.appendChild(form);
            form.submit();
        }
    })
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
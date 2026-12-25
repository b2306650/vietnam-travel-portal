<?php require_once __DIR__ . '/layouts/header.php'; ?>

<?php 
    // Giữ nguyên logic lấy ID bài viết cần mở khung thảo luận
    $openPostId = $_GET['open_post'] ?? 0; 
?>

<style>
    /* 1. TỔNG THỂ & FONT */
    .community-wrapper {
        background-color: #f8fafc;
        min-height: 100vh;
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    /* 2. HERO BANNER (Đồng bộ trang Khám Phá) */
    .community-hero {
        position: relative;
        height: 380px;
        background: linear-gradient(rgba(13, 148, 136, 0.4), rgba(15, 23, 42, 0.65)), 
                    url('https://cdn.vntrip.vn/cam-nang/wp-content/uploads/2021/02/xu-huong-du-lich-cong-dong-o-viet-nam-nam-2021-7-1536x1048.jpg'); 
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        text-align: center;
        margin-bottom: -60px; /* Đẩy nội dung đè lên banner */
    }

    .community-hero h1 {
        font-size: 48px;
        font-weight: 900;
        margin-bottom: 12px;
        letter-spacing: -1.5px;
    }

    .community-hero p {
        font-size: 18px;
        opacity: 0.95;
        max-width: 600px;
        line-height: 1.6;
    }

    /* 3. LAYOUT NỘI DUNG */
    .main-content-area {
        position: relative;
        z-index: 10;
        padding-bottom: 80px;
    }

    /* 4. GLASS CARD (Bo tròn 30px - Shadow mịn) */
    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 32px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.03);
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.06);
    }
    
    /* 5. INPUT & TEAL BUTTON */
    .post-input-box {
        width: 100%;
        border: 1px solid #f1f5f9;
        background-color: #f8fafc;
        border-radius: 20px;
        padding: 20px;
        font-size: 16px;
        outline: none;
        resize: none;
        transition: 0.3s;
    }

    .post-input-box:focus {
        background: white;
        border-color: #0d9488;
        box-shadow: 0 0 15px rgba(13, 148, 136, 0.1);
    }

    .btn-post-xinha {
    background: linear-gradient(90deg, #0ea5e9, #2dd4bf);
    color: white;
    padding: 14px 35px;
    border-radius: 50px;
    font-weight: 850;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden; /* Cần thiết để chứa hiệu ứng ánh kim */
    display: inline-flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2), 
                0 0 0 1px rgba(255, 255, 255, 0.1) inset;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
}

/* Hiệu ứng Ánh Kim chạy ngang khi Hover */
.btn-post-xinha::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        120deg, 
        transparent, 
        rgba(255, 255, 255, 0.4), 
        transparent
    );
    transition: all 0.6s;
}

.btn-post-xinha:hover {
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 15px 35px rgba(45, 212, 191, 0.5);
    letter-spacing: 2px;
}

.btn-post-xinha:hover::before {
    left: 100%;
}

.btn-post-xinha:active {
    transform: translateY(-1px) scale(1);
}

/* Hiệu ứng Icon máy bay giấy bay lên */
.btn-post-xinha i {
    transition: all 0.4s ease;
    font-size: 16px;
}

.btn-post-xinha:hover i {
    transform: translate(5px, -5px) rotate(10deg);
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
}

    /* 6. PILL INTERACTION */
    .interaction-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
        margin-top: 10px;
    }

    .pill-btn {
        background: #f1f5f9;
        border: none;
        padding: 10px 22px;
        border-radius: 50px;
        color: #475569;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center; gap: 8px;
        text-decoration: none;
        transition: 0.3s;
    }

    .pill-btn:hover { background: #e2e8f0; color: #0d9488; }
    .pill-btn.active { background: #ecfdf5; color: #0d9488; }

    /* Reaction Picker */
    .react-container { position: relative; display: inline-block; }
    .react-box {
        position: absolute; bottom: 120%; left: 0;
        background: #fff; border-radius: 50px; padding: 10px 20px;
        display: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        gap: 15px; z-index: 100; border: 1px solid #e2e8f0;
    }
    .react-container:hover .react-box { display: flex; animation: fadeInUp 0.3s ease; }
    .react-icon-btn { border: none; background: none; font-size: 24px; cursor: pointer; transition: 0.2s; }
    .react-icon-btn:hover { transform: scale(1.3); }

    /* Delete icon style */
    .btn-delete-trash { color: #cbd5e1; background: none; border: none; cursor: pointer; transition: 0.2s; font-size: 14px; }
    .btn-delete-trash:hover { color: #ff4d4d; }

    /* Comment area */
    .comment-list-area { margin-top: 20px; padding: 25px; background: #f8fafc; border-radius: 25px; }
    .comment-bubble { background: #fff; padding: 12px 20px; border-radius: 22px; flex: 1; border: 1px solid #f1f5f9; box-shadow: 0 2px 10px rgba(0,0,0,0.01); }

    /* Sentinel Popup (SweetAlert) */
    .sentinel-popup { border-radius: 30px !important; background: #0f172a !important; color: #fff !important; padding: 20px !important; }
    .sentinel-select { width: 100%; padding: 12px; border-radius: 15px; background: rgba(255,255,255,0.05); color: #fff; border: 1px solid #334155; margin-top: 10px; outline: none; }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="community-wrapper">
    <!-- 1. BANNER HERO CAO CẤP -->
    <section class="community-hero">
        <div class="container">
            <span style="background: rgba(255,255,255,0.15); padding: 6px 18px; border-radius: 50px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; display: inline-block; backdrop-filter: blur(10px);">Vietnam Travel Forum</span>
            <h1>Cộng Đồng <span style="color: #2dd4bf;">Giao Lưu</span></h1>
            <p>Nơi kết nối đam mê, chia sẻ những khoảnh khắc và kinh nghiệm du lịch đáng nhớ trên dải đất hình chữ S.</p>
        </div>
    </section>

    <!-- 2. NỘI DUNG CHÍNH -->
    <div class="main-content-area">
        <div class="container" style="max-width: 850px;">
            
            <!-- KHUNG ĐĂNG BÀI -->
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="glass-card" style="padding: 35px;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <img src="<?= $_SESSION['avatar'] ?? '/assets/images/default-avatar.png' ?>" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover;">
                    <span style="font-weight: 700; color: #1e293b;">Chào <?= $_SESSION['username'] ?>, bạn muốn chia sẻ điều gì?</span>
                </div>
                <form action="/community/store" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <textarea name="content" class="post-input-box" placeholder="Hôm nay bạn đã đi đâu?" rows="3" required></textarea>
                   <div style="text-align: right; margin-top: 20px;">
    <button type="submit" class="btn-post-xinha">
        <i class="fas fa-paper-plane"></i>
        <span>ĐĂNG LÊN DIỄN ĐÀN</span>
    </button>
</div>
                </form>
            </div>
            <?php endif; ?>

            <!-- FEED BÀI VIẾT -->
            <div class="community-feed">
                <?php foreach ($posts as $post): ?>
                <article class="glass-card" id="post-<?= $post['id'] ?>">
                    
                    <!-- Header -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                            <img src="<?= $post['avatar'] ?? '/assets/images/default-avatar.png' ?>" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                            <div>
                                <strong style="display: block; font-size: 16px; color: #1e293b;"><?= htmlspecialchars($post['username']) ?></strong>
                                <small style="color: #94a3b8; font-weight: 500;"><?= date('H:i - d/m/Y', strtotime($post['created_at'])) ?></small>
                            </div>
                        </div>
                        
                        <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] === 'admin' || $_SESSION['user_id'] == $post['user_id'])): ?>
                        <form action="/community/post/delete" method="POST" onsubmit="return confirm('Xác nhận xóa bài viết?')">
                            <input type="hidden" name="id" value="<?= $post['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <button type="submit" class="btn-delete-trash"><i class="fas fa-trash-alt"></i></button>
                        </form>
                        <?php endif; ?>
                    </div>

                    <!-- Nội dung -->
                    <div style="font-size: 17px; color: #334155; line-height: 1.8; margin-bottom: 25px;">
                        <?= nl2br(htmlspecialchars($post['content'])) ?>
                    </div>

                    <!-- Interaction Bar -->
                    <div class="interaction-bar">
                        <div style="display: flex; gap: 12px;">
                            <!-- Thảo luận -->
                            <button class="pill-btn" onclick="this.closest('.glass-card').querySelector('details').toggleAttribute('open')">
                                <i class="far fa-comment-dots"></i> Thảo luận (<?= $post['comment_count'] ?>)
                            </button>

                            <!-- Reaction -->
                            <div class="react-container">
                                <div class="react-box">
                                    <form action="/community/react" method="POST" style="display:inline;">
                                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>"><input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <button type="submit" name="icon_type" value="❤️" class="react-icon-btn">❤️</button>
                                        <button type="submit" name="icon_type" value="📍" class="react-icon-btn">📍</button>
                                        <button type="submit" name="icon_type" value="🔥" class="react-icon-btn">🔥</button>
                                        <button type="submit" name="icon_type" value="⭐" class="react-icon-btn">⭐</button>
                                    </form>
                                </div>
                                <span class="pill-btn <?= !empty($post['user_reaction']) ? 'active' : '' ?>">
                                    <?= $post['user_reaction'] ?? '<i class="far fa-heart"></i>' ?> Quan tâm
                                </span>
                            </div>
                        </div>

                        <!-- Report -->
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $post['user_id']): ?>
                            <?php if (isset($post['has_reported']) && $post['has_reported'] > 0): ?>
                                <span style="color: #ff4d4d; font-size: 12px; font-weight: 800; padding: 8px 15px; background: rgba(255, 77, 77, 0.1); border-radius: 50px;"><i class="fas fa-check-circle"></i> ĐÃ BÁO CÁO</span>
                            <?php else: ?>
                                <button onclick="openSentinelReport(<?= $post['id'] ?>)" class="btn-delete-trash" title="Báo cáo">
                                    <i class="fas fa-flag"></i>
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Comments Area -->
                    <?php $isOpen = ($openPostId == $post['id']) ? 'open' : ''; ?>
                    <details <?= $isOpen ?> style="margin-top: 15px;">
                        <summary style="display:none;"></summary>
                        <div class="comment-list-area">
                            <?php 
                                $commentModel = new Comment();
                                $comments = $commentModel->getByCommunityPost($post['id']);
                                foreach($comments as $c):
                            ?>
                            <div style="display: flex; gap: 12px; margin-bottom: 15px;">
                                <img src="<?= $c['avatar'] ?? '/assets/images/default-avatar.png' ?>" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover;">
                                <div class="comment-bubble">
                                    <div style="display: flex; justify-content: space-between;">
                                        <b style="font-size: 13px; color: #1e293b;"><?= htmlspecialchars($c['username']) ?></b>
                                        <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] === 'admin' || $_SESSION['user_id'] == $c['user_id'])): ?>
                                        <form action="/community/comment/delete" method="POST" onsubmit="return confirm('Xóa bình luận?')">
                                            <input type="hidden" name="id" value="<?= $c['id'] ?>"><input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <button type="submit" class="btn-delete-trash" style="font-size: 11px;"><i class="fas fa-trash"></i></button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                    <p style="font-size: 14.5px; margin: 4px 0; color: #475569;"><?= nl2br(htmlspecialchars($c['content'])) ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            <?php if (isset($_SESSION['user_id'])): ?>
                            <form action="/community/comment" method="POST" style="display: flex; gap: 12px; margin-top: 20px;">
                                <input type="hidden" name="post_id" value="<?= $post['id'] ?>"><input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                <input type="text" name="content" placeholder="Chia sẻ ý kiến của bạn..." style="flex:1; border-radius: 50px; border: 1px solid #e2e8f0; padding: 10px 20px; outline: none; font-size: 14px;" required>
                                <button type="submit" class="btn-teal-main" style="padding: 0 25px; height: 40px; font-size: 13px;">GỬI</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </details>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Logic Báo cáo Sentinel (SweetAlert2)
async function openSentinelReport(postId) {
    const { value: reason } = await Swal.fire({
        title: 'BÁO CÁO VI PHẠM',
        html: `
            <div style="text-align:left; font-size:13px; color:#94a3b8; margin-bottom:10px;">Chọn lý do gửi đến hệ thống giám sát:</div>
            <select id="reportReason" class="sentinel-select">
                <option value="Nội dung rác">Nội dung rác (Spam)</option>
                <option value="Ngôn từ không phù hợp">Ngôn từ không phù hợp</option>
                <option value="Thông tin sai sự thật">Thông tin sai sự thật</option>
                <option value="Xúc phạm người khác">Xúc phạm người khác</option>
            </select>
        `,
        icon: 'warning', iconColor: '#ff4d4d', background: '#0f172a', color: '#fff',
        showCancelButton: true, confirmButtonText: '[ SEND_REPORT ]', cancelButtonText: '[ ABORT ]', confirmButtonColor: '#ff4d4d',
        preConfirm: () => document.getElementById('reportReason').value,
        customClass: { popup: 'sentinel-popup' }
    });

    if (reason) {
        const params = new URLSearchParams();
        params.append('post_id', postId); params.append('reason', reason); params.append('csrf_token', '<?= $csrf_token ?>');
        fetch('/community/report', { method: 'POST', body: params })
        .then(res => res.json()).then(data => {
            if(data.success) {
                Swal.fire({ title: 'LOGGED', text: 'Báo cáo đã được ghi nhận.', icon: 'success', background: '#0f172a', color: '#fff' }).then(() => location.reload());
            }
        });
    }
}
</script>
<?php require_once __DIR__ . '/layouts/footer.php'; ?>
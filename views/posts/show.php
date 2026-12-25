<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<!-- TỰ THÊM KHỐI STYLE NÀY VÀO ĐẦU FILE -->
<style>
    /* 1. Khung kính mờ cho thông báo */
    /* Fix lỗi hình tròn và dấu tích bị lệch, hiện đường gạch */
.swal2-icon.swal2-success [class^='swal2-success-circular-line'],
.swal2-icon.swal2-success .swal2-success-fix {
    background-color: transparent !important; /* Xóa cái đường gạch chéo mờ mờ */
}

.swal2-icon.swal2-success .swal2-success-ring {
    border: .25em solid rgba(13, 148, 136, 0.2) !important; /* Làm vòng tròn ngoài mờ lại cho sang */
}

.swal2-icon.swal2-success {
    border-color: #0d9488 !important; /* Màu của vòng tròn chính */
}

/* Căn chỉnh lại vị trí toàn bộ icon cho chuẩn tâm */
.swal2-icon {
    margin: 10px auto 20px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

/* Làm cho cái bảng kính mờ trắng hơn một chút để dễ nhìn dấu tích */
.glass-popup {
    background: rgba(255, 255, 255, 0.7) !important; 
    border: 1px solid rgba(255, 255, 255, 0.8) !important;
}
    
</style>
<main class="post-view-page" style="padding-top: 120px; background: #f8fafc; padding-bottom: 80px;">
    <div class="container">
        
        <!-- BREADCRUMB -->
        <nav class="post-breadcrumb" style="margin-bottom: 25px; font-size: 14px; color: #94a3b8;" >
            <a href="/">Trang chủ</a> <i class="fas fa-chevron-right" style="font-size: 10px; margin: 0 10px;"></i> 
            <a href="/posts">Khám phá</a> <i class="fas fa-chevron-right" style="font-size: 10px; margin: 0 10px;"></i>
            <span>Chi tiết hành trình</span>
        </nav>

        <!-- CONTAINER CHIA 2 CỘT CÂN XỨNG -->
        <div class="post-split-container" style="display: flex; gap: 50px; background: #fff; padding: 40px; border-radius: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.03); align-items: flex-start; margin-bottom: 50px;">
            
            <!-- CỘT TRÁI: HÌNH ẢNH & GALLERY -->
            <div class="post-visual-side" style="flex: 0 0 60%; min-width: 0; position: sticky; top: 100px;">
                <div class="main-featured-wrapper" style="position: relative; width: 100%; aspect-ratio: 16/10; border-radius: 24px; overflow: hidden; background: #000; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <?php if ($post['category_name']): ?>
                        <span class="category-badge-float" style="position: absolute; top: 20px; left: 20px; background: var(--primary); color: #fff; padding: 6px 16px; border-radius: 50px; font-weight: 700; font-size: 12px; z-index: 10; box-shadow: 0 4px 10px rgba(13, 148, 136, 0.3);"><?= htmlspecialchars($post['category_name']) ?></span>
                    <?php endif; ?>
                    
                    <button class="nav-arrow prev" onclick="moveSlide(-1)" style="position: absolute; top: 50%; left: 20px; transform: translateY(-50%); z-index: 10; background: rgba(255,255,255,0.2); border: none; width: 45px; height: 45px; border-radius: 50%; color: #fff; cursor: pointer; backdrop-filter: blur(5px);"><i class="fas fa-chevron-left"></i></button>
                    <button class="nav-arrow next" onclick="moveSlide(1)" style="position: absolute; top: 50%; right: 20px; transform: translateY(-50%); z-index: 10; background: rgba(255,255,255,0.2); border: none; width: 45px; height: 45px; border-radius: 50%; color: #fff; cursor: pointer; backdrop-filter: blur(5px);"><i class="fas fa-chevron-right"></i></button>

                    <img src="<?= htmlspecialchars($post['image']) ?>" id="mainDisplayImage" style="width: 100%; height: 100%; object-fit: cover; transition: 0.4s ease-in-out;">
                </div>

                <!-- Gallery ảnh nhỏ -->
                <?php if (isset($galleryImages) && !empty($galleryImages)): ?>
                    <div class="mini-gallery" style="display: flex; gap: 12px; margin-top: 20px; overflow-x: auto; padding-bottom: 10px;">
                        <?php foreach ($galleryImages as $index => $image): ?>
                            <div class="mini-item <?= ($image['image_path'] == $post['image']) ? 'active' : '' ?>" onclick="jumpToSlide(<?= $index ?>)" style="flex: 0 0 100px; height: 70px; border-radius: 12px; overflow: hidden; cursor: pointer; border: 3px solid transparent; transition: 0.3s;">
                                <img src="<?= htmlspecialchars($image['image_path']) ?>" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: 0.3s;">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- CỘT PHẢI: NỘI DUNG & TƯƠNG TÁC -->
            <div class="post-info-side" style="flex: 1; min-width: 0;">
                <h1 style="font-size: 32px; font-weight: 850; line-height: 1.3; margin-bottom: 25px; color: #1e293b;"><?= htmlspecialchars($post['title']) ?></h1>
                
                <div class="meta-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9;">
                    <div class="author-pill" style="display: flex; align-items: center; gap: 12px; background: #f8fafc; padding: 8px 18px; border-radius: 50px; border: 1px solid #eee;">
                        <img src="<?= htmlspecialchars($post['avatar'] ?? '/assets/images/default-avatar.png') ?>" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                        <div style="display: flex; flex-direction: column;">
                            <strong style="font-size: 14px; color: #1e293b;"><?= htmlspecialchars($post['username']) ?></strong>
                            <span style="font-size: 11px; color: #94a3b8;"><?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                        </div>
                    </div>
                    <?php if ($post['location']): ?>
                        <div style="color: var(--primary); font-weight: 700; font-size: 14px;">
                            <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($post['location']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- NỘI DUNG BÀI VIẾT -->
                <div class="post-main-content-text" style="font-size: 17px; line-height: 1.8; color: #475569; text-align: justify; margin-bottom: 40px;">
                    <?= html_entity_decode($post['content']) ?>
                </div>

                <!-- THANH TƯƠNG TÁC (QUAN TRỌNG: Đã thêm lại) -->
                <div class="interaction-bar" style="display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-top: 2px solid #f8fafc;">
                    <div style="display: flex; gap: 12px;">
                   <button type="button" class="interact-btn like-btn <?= $userLiked ? 'active' : '' ?>" 
        data-id="<?= $post['real_post_id'] ?>" 
        style="background: none; border: none; display: flex; align-items: center; gap: 8px; cursor: pointer;">
    <i class="<?= $userLiked ? 'fas' : 'far' ?> fa-heart" style="<?= $userLiked ? 'color:#f43f5e' : '' ?>"></i>
    <span class="like-count"><?= $post['like_count'] ?? 0 ?></span>
</button>
<button onclick="document.getElementById('comments').scrollIntoView({behavior:'smooth'})" 
        style="background: #f1f5f9; border: none; padding: 10px 20px; border-radius: 50px; font-weight: 700; color: #64748b; cursor: pointer; display: flex; align-items: center; gap: 8px;">
    <i class="far fa-comment"></i>
    <span class="comment-total-count"><?= count($comments) ?></span>
</button>
                    </div>
                    <div style="color: #94a3b8; font-size: 13px; font-weight: 600;">
                        <i class="far fa-eye"></i> <?= number_format($post['views']) ?> lượt xem
                    </div>
                </div>

                <!-- THÔNG BÁO TÁC GIẢ -->
                <?php if ($user && $user['id'] == $post['user_id']): ?>
                    <div style="background: #f1f5f9; padding: 20px; border-radius: 15px; margin-top: 30px; border: 1px dashed #cbd5e1;">
                        <div style="display: flex; align-items: center; gap: 10px; color: #64748b; font-size: 14px; font-weight: 600; margin-bottom: 15px;">
                            <i class="fas fa-shield-alt"></i> Bạn là tác giả. Bài viết đã duyệt & khóa sửa.
                        </div>
                        <button class="btn btn-danger btn-block" onclick="handleDeletePost('<?= $post['slug'] ?>')">
                            <i class="fas fa-trash-alt"></i> Xóa bài viết này
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 3. PHẦN BÌNH LUẬN (ĐÃ THÊM LẠI) -->
        <section id="comments" class="comments-section" style="max-width: 900px; margin: 0 auto;">
            <h3 style="font-size: 22px; font-weight: 800; margin-bottom: 30px; color: #1e293b;">
                <i class="fas fa-comments" style="color: var(--primary);"></i> Thảo luận (<span class="comment-total-count"><?= count($comments) ?></span>)
            </h3>

            <?php if ($user): ?>
                <form class="comment-form-modern" id="commentForm" data-post-id="<?= $post['id'] ?>" style="display: flex; gap: 20px; margin-bottom: 40px; background: #fff; padding: 25px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <img src="<?= htmlspecialchars($user['avatar']) ?>" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover;">
                    <div style="flex: 1; position: relative;">
                        <textarea name="content" placeholder="Chia sẻ cảm nghĩ của bạn..." style="width: 100%; border: 1px solid #e2e8f0; border-radius: 15px; padding: 15px 50px 15px 20px; min-height: 80px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='var(--primary)'"></textarea>
                        <button type="submit" style="position: absolute; bottom: 12px; right: 12px; background: var(--primary); color: #fff; width: 40px; height: 40px; border-radius: 50%; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
            <?php else: ?>
                <div style="background: #fff; padding: 30px; border-radius: 20px; text-align: center; margin-bottom: 40px; border: 1px solid #f1f5f9;">
                    <p style="color: #64748b;">Vui lòng <a href="/login" style="color: var(--primary); font-weight: 700; text-decoration: none;">đăng nhập</a> để tham gia thảo luận cùng cộng đồng.</p>
                </div>
            <?php endif; ?>

            <div class="comments-list" id="commentsList">
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-item" style="display: flex; gap: 20px; margin-bottom: 25px; animation: fadeInUp 0.5s ease;">
    <img src="<?= htmlspecialchars($comment['avatar'] ?? '/assets/images/default-avatar.png') ?>" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
    
    <div style="background: #fff; padding: 18px 22px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); border: 1px solid #f1f5f9; flex: 1;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; align-items: center;">
            <div>
                <strong style="color: #1e293b; font-size: 15px;"><?= htmlspecialchars($comment['username']) ?></strong>
                <span style="font-size: 11px; color: #94a3b8; margin-left: 10px;"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
            </div>

            <!-- NÚT XÓA: Chỉ hiện nếu là chủ bình luận HOẶC là Admin -->
            <?php if (isset($user) && ($user['id'] == $comment['user_id'] || $user['role'] === 'admin')): ?>
                <button class="delete-comment-btn" 
                        data-comment-id="<?= $comment['id'] ?>" 
                        title="Xóa bình luận"
                        style="background: #fff5f5; border: none; color: #ff4d4d; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                </button>
            <?php endif; ?>
        </div>
        
        <p style="color: #475569; font-size: 14px; line-height: 1.6; margin: 0;">
            <?= nl2br(htmlspecialchars($comment['content'])) ?>
        </p>
    </div>
</div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</main>

<!-- SCRIPT GALLERY TỰ ĐỘNG CHẠY -->
<script>
    // --- CẤU HÌNH GALLERY ---
    const allImages = [ 
        "<?= $post['image'] ?>",
        <?php if (!empty($galleryImages)): ?>
            <?php foreach ($galleryImages as $img): ?>
                "<?= $img['image_path'] ?>",
            <?php endforeach; ?>
        <?php endif; ?>
    ];
    // Loại bỏ ảnh trùng nếu có
    const uniqueImages = [...new Set(allImages.filter(img => img !== ""))];
    
    let currentIndex = 0;
    let autoSlide;
    
    // --- HÀM CẬP NHẬT SỐ LƯỢNG BÌNH LUẬN ---
    function updateCounter(amount) {
        document.querySelectorAll('.comment-total-count').forEach(el => {
            let current = parseInt(el.innerText) || 0;
            el.innerText = Math.max(0, current + amount);
        });
    }
    function updateGallery() {
        const mainImg = document.getElementById('mainDisplayImage');
        const miniItems = document.querySelectorAll('.mini-item');
        if(!mainImg) return;

        mainImg.style.opacity = '0.4';
        setTimeout(() => {
            mainImg.src = uniqueImages[currentIndex];
            mainImg.style.opacity = '1';
        }, 150);

        miniItems.forEach((item, idx) => {
            item.style.borderColor = (idx === currentIndex) ? 'var(--primary)' : 'transparent';
            item.style.opacity = (idx === currentIndex) ? '1' : '0.6';
        });
    }

    function moveSlide(step) {
        currentIndex = (currentIndex + step + uniqueImages.length) % uniqueImages.length;
        updateGallery();
        resetAutoSlide();
    }

    function jumpToSlide(index) {
        currentIndex = index;
        updateGallery();
        resetAutoSlide();
    }

    function startAutoSlide() {
        if(uniqueImages.length > 1) {
            autoSlide = setInterval(() => { moveSlide(1); }, 3000);
        }
    }

    function resetAutoSlide() {
        clearInterval(autoSlide);
        startAutoSlide();
    }

   
document.addEventListener('DOMContentLoaded', function() {
    startAutoSlide();

    // --- XỬ LÝ LIKE ---
    const likeBtn = document.querySelector('.like-btn');
    if (likeBtn) {
        likeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const postId = parseInt(this.getAttribute('data-id'));
            console.log('Like button clicked, postId:', postId);

            if (!postId || postId === 0) {
                alert("Lỗi: Không tìm thấy ID bài viết! Hãy F5 lại trang.");
                return;
            }

            fetch('/api/likes/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `post_id=${postId}&csrf_token=<?= $csrf_token ?>`
            })
            .then(res => res.json())
            .then(data => {
                console.log('Like response:', data);
                if (data.success) {
                    const icon = likeBtn.querySelector('i');
                    const span = likeBtn.querySelector('.like-count');
                    if (data.action === 'liked') {
                        icon.className = 'fas fa-heart';
                        icon.style.color = '#f43f5e';
                    } else {
                        icon.className = 'far fa-heart';
                        icon.style.color = '';
                    }
                    span.innerText = data.likeCount;
                } else {
                    alert(data.error || 'Lỗi không xác định');
                }
            })
            .catch(err => {
                console.error('Fetch error:', err);
                alert('Có lỗi xảy ra: ' + err.message);
            });
        });
    }

    // --- XỬ LÝ GỬI BÌNH LUẬN ---
    let isSubmittingComment = false;
    const commentForm = document.getElementById('commentForm');
    if (commentForm) {
        // Clone and replace form to remove old listeners
        const newForm = commentForm.cloneNode(true);
        commentForm.parentNode.replaceChild(newForm, commentForm);
        
        document.getElementById('commentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            if (isSubmittingComment) {
                console.log('Submit đã bị chặn - isSubmittingComment = true');
                return;
            }
            
            const textarea = this.querySelector('textarea[name="content"]');
            const content = textarea.value.trim();
            if (!content) return;

            isSubmittingComment = true;
            console.log(' Gửi bình luận...');
            const formData = new FormData(this);
            formData.append('post_id', this.getAttribute('data-post-id'));

            fetch('/api/comments/store', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                console.log('📨 Response từ server:', data);
                isSubmittingComment = false;
                if (data.success) {
                    textarea.value = '';
                    const list = document.getElementById('commentsList');
                    const newItem = document.createElement('div');
                    newItem.className = 'comment-item';
                    newItem.style.cssText = 'display: flex; gap: 20px; margin-bottom: 25px; animation: fadeInUp 0.5s ease;';
                    newItem.innerHTML = `
                        <img src="${data.comment.avatar}" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                        <div style="background: #fff; padding: 18px 22px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); border: 1px solid #f1f5f9; flex: 1;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                <strong>${data.comment.username}</strong>
                                <button class="delete-comment-btn" data-comment-id="${data.comment.id}" style="background:none; border:none; color:#ff4d4d; cursor:pointer;"><i class="fas fa-trash-alt"></i></button>
                            </div>
                            <p>${data.comment.content}</p>
                        </div>`;
                    list.prepend(newItem);
                    console.log(' Bình luận thêm thành công');
                   Swal.fire({
    title: 'TUYỆT VỜI!',
    text: 'Bình luận của bạn đã được đăng tải.',
    icon: 'success',
    iconColor: '#0d9488', // Màu xanh chủ đạo của bạn
    background: 'transparent', // Phải để transparent để thấy hiệu ứng kính bên dưới
    showConfirmButton: false, // Ẩn nút cho gọn gàng
    timer: 2000, // Tự biến mất sau 2 giây
    timerProgressBar: true,
    customClass: {
        popup: 'glass-popup',    // Gọi class CSS đã viết ở trên
        title: 'glass-title',
        htmlContainer: 'glass-content'
    }
}).then(() => {
    updateCounter(1); // Nhảy số tự động
});
                } else {
                    alert('Lỗi: ' + (data.error || 'Không thêm được bình luận'));
                }
            })
            .catch(err => {
                isSubmittingComment = false;
                console.error(' Fetch error:', err);
                alert('Có lỗi xảy ra');
            });
        });
    }

    // --- XỨ LÝ XÓA BÌNH LUẬN ---
    let isDeletingComment = false;
    
    // Event delegation - gắn 1 lần duy nhất trên parent
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.delete-comment-btn');
        if (!btn || isDeletingComment) return;

        const commentId = btn.getAttribute('data-comment-id');
        const item = btn.closest('.comment-item');

        console.log('🗑️ Delete button clicked for comment:', commentId);

        // Dialog xác nhận SweetAlert
        Swal.fire({
    title: 'XÓA BÌNH LUẬN?',
    text: 'Hành động này sẽ gỡ bỏ nội dung vĩnh viễn.',
    icon: 'warning',
    iconColor: '#ef4444', // Màu đỏ cảnh báo
    background: 'transparent', // Quan trọng để hiện hiệu ứng kính mờ
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'XÓA NGAY',
    cancelButtonText: 'HỦY',
    reverseButtons: true, // Đảo vị trí nút để "Hủy" nằm bên trái, "Xóa" bên phải
    customClass: {
        popup: 'glass-popup',    // Gọi class CSS bạn vừa thêm ở đầu file
        title: 'glass-title',
        htmlContainer: 'glass-content'
    }
}).then((result) => {
            if (!result.isConfirmed) {
                console.log('Người dùng bấm Hủy - không xóa');
                return;
            }

            console.log('✅ Người dùng bấm Xóa - tiến hành xóa');
            isDeletingComment = true;
            const formData = new FormData();
            formData.append('comment_id', commentId);
            formData.append('csrf_token', '<?= $csrf_token ?>');

            fetch('/api/comments/delete', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                isDeletingComment = false;
                console.log('Server response:', data);
                
                if (data.success) {
                    item.remove();
                    console.log('✅ Bình luận đã bị xóa từ DOM');
                    
                   Swal.fire({
    title: 'Đã xóa!',
    text: 'Bình luận đã được gỡ bỏ.',
    icon: 'success',
    background: 'transparent',
    showConfirmButton: false,
    timer: 1500,
    customClass: {
        popup: 'glass-popup',
        title: 'glass-title',
        htmlContainer: 'glass-content'
    }
}).then(() => {
    updateCounter(-1); // Trừ số tự động
});
                } else {
                    alert('Lỗi: ' + (data.error || 'Không xóa được'));
                }
            })
            .catch(err => {
                isDeletingComment = false;
                console.error('Fetch error:', err);
                alert('Có lỗi xảy ra');
            });
        });
    }, false);
});


// D. XÓA BÀI VIẾT (Admin/Tác giả)
function handleDeletePost(slug) {
    Swal.fire({
        title: 'Xóa bài viết?',
        text: 'Hành động này không thể khôi phục!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            const f = new FormData(); 
            f.append('slug', slug); 
            f.append('csrf_token', '<?= $csrf_token ?>');
            fetch('/api/posts/delete', { method: 'POST', body: f })
            .then(res => res.json())
            .then(data => { 
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã xóa!',
                        text: 'Bài viết đã được xóa thành công.',
                        confirmButtonColor: '#0d9488',
                        confirmButtonText: 'OK',
                        timer: 3000
                    }).then(() => {
                        window.location.href = '/posts';
                    });
                } else {
                    alert('Lỗi: ' + (data.error || 'Không xóa được'));
                }
            });
        }
    });
}
</script>



<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
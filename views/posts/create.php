<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Chia Sẻ Hành Trình</h1>
        <p>Viết bài chia sẻ trải nghiệm du lịch của bạn</p>
    </div>
</section>

<section class="form-section">
    <div class="container">
        <div class="form-card">
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <form action="/posts/store" method="POST" enctype="multipart/form-data" class="post-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <div class="form-group">
                    <label for="title"><i class="fas fa-heading"></i> Tiêu đề bài viết *</label>
                    <input type="text" id="title" name="title" required placeholder="Nhập tiêu đề hấp dẫn cho bài viết">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category_id"><i class="fas fa-folder"></i> Danh mục</label>
                        <select id="category_id" name="category_id">
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="location"><i class="fas fa-map-marker-alt"></i> Địa điểm</label>
                        <input type="text" id="location" name="location" placeholder="VD: Hạ Long, Quảng Ninh">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image"><i class="fas fa-image"></i> Ảnh đại diện</label>
                    <div class="file-upload">
                        <input type="file" id="image" name="image" accept="image/*">
                        <div class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Kéo thả hoặc click để chọn ảnh</span>
                        </div>
                        <div class="image-preview" id="imagePreview"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="content"><i class="fas fa-pen"></i> Nội dung bài viết *</label>
                    <textarea id="content" name="content" rows="12" required placeholder="Chia sẻ trải nghiệm, cảm nhận của bạn về chuyến đi..."></textarea>
                </div>
                
                <div class="form-actions">
                    <a href="/posts" class="btn btn-outline">Hủy</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Đăng Bài
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

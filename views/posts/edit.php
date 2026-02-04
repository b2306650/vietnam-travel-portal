<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Chỉnh Sửa Bài Viết</h1>
        <p>Cập nhật nội dung bài viết của bạn</p>
    </div>
</section>

<section class="form-section">
    <div class="container">
        <div class="form-card">
            <form action="/post/<?= htmlspecialchars($post['slug']) ?>/update" method="POST" enctype="multipart/form-data" class="post-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <div class="form-group">
                    <label for="title"><i class="fas fa-heading"></i> Tiêu đề bài viết *</label>
                    <input type="text" id="title" name="title" required value="<?= htmlspecialchars($post['title']) ?>">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category_id"><i class="fas fa-folder"></i> Danh mục</label>
                        <select id="category_id" name="category_id">
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" <?= $post['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="location"><i class="fas fa-map-marker-alt"></i> Địa điểm</label>
                        <input type="text" id="location" name="location" value="<?= htmlspecialchars($post['location'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image"><i class="fas fa-image"></i> Ảnh đại diện</label>
                    <?php if ($post['image']): ?>
                        <div class="current-image">
                            <img src="<?= htmlspecialchars($post['image']) ?>" alt="Current image">
                            <p>Ảnh hiện tại</p>
                        </div>
                    <?php endif; ?>
                    <div class="file-upload">
                        <input type="file" id="image" name="image" accept="image/*">
                        <div class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Chọn ảnh mới (để trống nếu giữ nguyên)</span>
                        </div>
                        <div class="image-preview" id="imagePreview"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="content"><i class="fas fa-pen"></i> Nội dung bài viết *</label>
                    <textarea id="content" name="content" rows="12" required><?= htmlspecialchars($post['content']) ?></textarea>
                </div>
                
                <div class="form-actions">
                    <a href="/post/<?= htmlspecialchars($post['slug']) ?>" class="btn btn-outline">Hủy</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu Thay Đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

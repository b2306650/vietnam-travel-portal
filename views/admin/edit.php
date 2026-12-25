<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
/* --- GIỮ NGUYÊN CSS CŨ CỦA BẠN VÀ THÊM MỘT CHÚT CHO NÚT XÓA ẢNH MỚI --- */
.admin-cms-container { display: grid; grid-template-columns: 1fr 360px; gap: 30px; align-items: flex-start; }
.main-editor-card { background: #fff; border-radius: 24px; padding: 35px; box-shadow: 0 10px 40px rgba(0,0,0,0.02); border: 1px solid #f1f5f9; }
.sidebar-sticky { position: sticky; top: 20px; display: flex; flex-direction: column; gap: 20px; }
.sidebar-card { background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }

.form-label-modern { display: block; font-weight: 800; font-size: 12px; text-transform: uppercase; color: #64748b; margin-bottom: 10px; letter-spacing: 0.5px; }
.input-modern { width: 100%; padding: 12px 15px; border: 2px solid #f1f5f9; border-radius: 12px; font-size: 15px; background: #f8fafc; outline: none; transition: 0.3s; }
.input-modern:focus { border-color: var(--admin-primary); background: #fff; }

.image-management-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px; }
.img-edit-item { position: relative; border-radius: 12px; overflow: hidden; aspect-ratio: 4/3; border: 3px solid #f1f5f9; transition: 0.3s; cursor: pointer; }
.img-edit-item img { width: 100%; height: 100%; object-fit: cover; }

.cover-radio { position: absolute; top: 8px; left: 8px; width: 18px; height: 18px; z-index: 20; accent-color: #0d9488; }
.img-edit-item.is-selected { border-color: #0d9488; }
.cover-label { position: absolute; bottom: 0; left: 0; right: 0; background: #0d9488; color: #fff; font-size: 9px; font-weight: 800; text-align: center; padding: 4px 0; opacity: 0; transition: 0.2s; z-index: 15; }
.img-edit-item.is-selected .cover-label { opacity: 1; }

/* Nút xóa chung cho cả ảnh cũ và ảnh mới */
.btn-remove-img-v5 { position: absolute; top: 8px; right: 8px; background: rgba(244, 63, 94, 0.9); color: #fff; width: 24px; height: 24px; border-radius: 8px; border: none; cursor: pointer; z-index: 30; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
.btn-remove-img-v5:hover { background: #f43f5e; transform: scale(1.1); }

.img-edit-item.to-delete { filter: grayscale(1); opacity: 0.4; border-color: #f43f5e; }
.delete-text { position: absolute; inset: 0; display: none; align-items: center; justify-content: center; color: #f43f5e; font-weight: 900; font-size: 12px; z-index: 25; }
.img-edit-item.to-delete .delete-text { display: flex; }

.btn-publish-final { width: 100%; background: linear-gradient(135deg, #0d9488, #0f766e); color: white; padding: 16px; border-radius: 16px; font-weight: 800; border: none; cursor: pointer; box-shadow: 0 10px 25px rgba(13, 148, 136, 0.3); }
.upload-zone { border: 2px dashed #e2e8f0; padding: 20px; border-radius: 15px; text-align: center; cursor: pointer; background: #f8fafc; transition: 0.3s; }
.upload-zone:hover { border-color: #0d9488; background: #f0fdfa; }
</style>

<form method="POST" action="/admin/post/update/<?= $post['id'] ?>" enctype="multipart/form-data">
    <div class="admin-cms-container">
        
        <!-- CỘT TRÁI: SOẠN THẢO -->
        <div class="main-editor-card">
            <div class="form-group" style="margin-bottom: 30px;">
                <label class="form-label-modern">Tiêu đề bài viết</label>
                <input type="text" name="title" class="input-modern" value="<?= htmlspecialchars($post['title']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label-modern">Nội dung chi tiết</label>
                <textarea name="content" id="editor"><?= $post['content'] ?></textarea>
            </div>
        </div>

        <!-- CỘT PHẢI: SIDEBAR -->
        <div class="sidebar-sticky">
            
            <div class="sidebar-card">
                <button type="submit" class="btn-publish-final">
                    <i class="fas fa-save"></i> LƯU THAY ĐỔI
                </button>
                <a href="/admin/my-posts" style="display:block; text-align:center; margin-top:15px; color:#94a3b8; font-size:13px; text-decoration:none;">Hủy và quay lại</a>
            </div>

            <!-- Quản lý Ảnh hiện tại -->
            <div class="sidebar-card">
                <label class="form-label-modern">Thư viện ảnh hiện tại</label>
                <div class="image-management-grid">
                    <?php if (!empty($galleryImages)): ?>
                        <?php foreach ($galleryImages as $img): ?>
                            <div class="img-edit-item <?= ($img['image_path'] == $post['image']) ? 'is-selected' : '' ?>" id="old-img-<?= $img['id'] ?>">
                                <input type="radio" name="cover_selection" value="old:<?= $img['image_path'] ?>" 
                                       class="cover-radio" <?= ($img['image_path'] == $post['image']) ? 'checked' : '' ?>
                                       onclick="updateCoverStyle(this)">
                                
                                <img src="<?= htmlspecialchars($img['image_path']) ?>">
                                
                                <button type="button" class="btn-remove-img-v5" onclick="markDelete(<?= $img['id'] ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                                
                                <div class="cover-label">ẢNH BÌA</div>
                                <div class="delete-text">SẼ XÓA</div>
                                <input type="checkbox" name="delete_images[]" value="<?= $img['id'] ?>" id="check-<?= $img['id'] ?>" hidden>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Thêm Ảnh mới (ĐÃ FIX: CHO PHÉP XÓA ẢNH CHỌN SAI) -->
            <div class="sidebar-card">
                <label class="form-label-modern">Tải thêm ảnh mới</label>
                <div class="upload-zone" onclick="document.getElementById('newImagesInput').click()">
                    <i class="fas fa-plus-circle" style="color: #0d9488; font-size: 20px;"></i>
                    <p style="font-size: 12px; font-weight: 600; margin-top: 5px;">Chọn ảnh để thêm</p>
                    <input type="file" id="newImagesInput" hidden multiple accept="image/*">
                </div>
                
                <!-- Input ẩn thực sự để gửi file lên Server -->
                <input type="file" name="images[]" id="finalFiles" hidden multiple>

                <div id="newImagePreview" class="image-management-grid" style="margin-top: 15px;"></div>
            </div>

            <!-- Phân loại -->
            <div class="sidebar-card">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label-modern">Danh mục</label>
                    <select name="category_id" class="input-modern">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $post['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label-modern">Địa điểm</label>
                    <input type="text" name="location" class="input-modern" value="<?= htmlspecialchars($post['location'] ?? '') ?>" placeholder="VD: Sapa, Lào Cai">
                </div>
            </div>

        </div>
    </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
<script>
tinymce.init({ selector: '#editor', height: 450, branding: false, promotion: false });

function updateCoverStyle(radio) {
    document.querySelectorAll('.img-edit-item').forEach(el => el.classList.remove('is-selected'));
    radio.parentElement.classList.add('is-selected');
}

// Logic đánh dấu xóa ảnh cũ
function markDelete(id) {
    const container = document.getElementById('old-img-' + id);
    const checkbox = document.getElementById('check-' + id);
    container.classList.toggle('to-delete');
    checkbox.checked = !checkbox.checked;
}

// --- LOGIC XỬ LÝ ẢNH MỚI CHỌN ---
let masterFiles = []; // Mảng chứa các file thực tế

document.getElementById('newImagesInput').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    
    files.forEach(file => {
        // Tránh trùng lặp
        const isDuplicate = masterFiles.some(f => f.name === file.name && f.size === file.size);
        if (!isDuplicate && masterFiles.length < 10) {
            masterFiles.push(file);
        }
    });

    renderUI();
    this.value = ''; // Reset để chọn lại được
});

function renderUI() {
    const grid = document.getElementById('newImagePreview');
    grid.innerHTML = '';

    masterFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const div = document.createElement('div');
            div.className = 'img-edit-item';
            div.innerHTML = `
                <input type="radio" name="cover_selection" value="new:${index}" class="cover-radio" onclick="updateCoverStyle(this)">
                <button type="button" class="btn-remove-img-v5" onclick="removeNewImg(${index})">
                    <i class="fas fa-times"></i>
                </button>
                <img src="${e.target.result}">
                <div class="cover-label">BÌA MỚI</div>
            `;
            grid.appendChild(div);
        }
        reader.readAsDataURL(file);
    });

    syncToInput();
}

function removeNewImg(index) {
    masterFiles.splice(index, 1); // Xóa khỏi mảng lưu trữ
    renderUI(); // Vẽ lại giao diện
}

function syncToInput() {
    // Đồng bộ mảng masterFiles vào input finalFiles để gửi form
    const transfer = new DataTransfer();
    masterFiles.forEach(file => transfer.items.add(file));
    document.getElementById('finalFiles').files = transfer.files;
}
</script>
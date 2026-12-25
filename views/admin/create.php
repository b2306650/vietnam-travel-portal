<style>
    /* --- RESET & CẤU TRÚC CMS --- */
    .admin-cms-page { 
        margin-top: -20px; /* Bù trừ khoảng trống */
    }
    
    .admin-grid { 
        display: grid; 
        grid-template-columns: 1fr 380px; 
        gap: 25px; 
        align-items: flex-start; 
    }

    /* --- CARD STYLE (Đồng bộ hiệu ứng kính mờ) --- */
    .cms-card { 
        background: rgba(255, 255, 255, 0.7); 
        backdrop-filter: blur(10px);
        border-radius: 20px; 
        padding: 30px; 
        border: 1px solid rgba(255, 255, 255, 0.5); 
        box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
        margin-bottom: 25px; 
    }

    .sidebar-sticky { 
        position: sticky; 
        top: 100px; 
    }

    /* --- INPUTS --- */
    .label-modern { 
        display: block; 
        font-weight: 700; 
        font-size: 12px; 
        text-transform: uppercase; 
        color: #64748b; 
        margin-bottom: 10px; 
        letter-spacing: 0.5px; 
    }

    .title-input-large { 
        width: 100%; 
        border: none; 
        font-size: 32px; 
        font-weight: 800; 
        outline: none; 
        margin-bottom: 25px; 
        color: #0c4a6e; 
        background: transparent; 
        border-bottom: 2px solid rgba(56, 189, 248, 0.2); 
        padding-bottom: 10px; 
        transition: 0.3s;
    }
    .title-input-large:focus { 
        border-bottom-color: var(--admin-primary); 
    }

    .input-modern { 
        width: 100%; 
        padding: 14px 18px; 
        border: 1px solid rgba(0,0,0,0.05); 
        border-radius: 12px; 
        font-size: 14px; 
        background: rgba(255, 255, 255, 0.8); 
        transition: 0.3s; 
        outline: none; 
        font-family: inherit;
    }
    .input-modern:focus { 
        border-color: var(--admin-primary); 
        background: #fff; 
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
    }

    /* --- BỘ QUẢN LÝ ẢNH --- */
    .upload-zone-modern { 
        border: 2px dashed rgba(56, 189, 248, 0.3); 
        padding: 30px; 
        border-radius: 16px; 
        text-align: center; 
        cursor: pointer; 
        background: rgba(56, 189, 248, 0.03); 
        transition: 0.3s; 
    }
    .upload-zone-modern:hover { 
        border-color: var(--admin-primary); 
        background: rgba(56, 189, 248, 0.08); 
    }
    .upload-zone-modern i { 
        font-size: 28px; 
        color: var(--admin-primary); 
        margin-bottom: 10px; 
        display: block; 
    }

    .image-management-grid { 
        display: grid; 
        grid-template-columns: repeat(2, 1fr); 
        gap: 12px; 
        margin-top: 20px; 
    }
    .img-prev-card { 
        position: relative; 
        border-radius: 12px; 
        overflow: hidden; 
        aspect-ratio: 4/3; 
        border: 2px solid transparent; 
        transition: 0.3s; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .img-prev-card img { width: 100%; height: 100%; object-fit: cover; }
    .img-prev-card.is-cover-selected { 
        border-color: var(--admin-primary); 
        transform: scale(0.98);
    }

    .img-radio { position: absolute; top: 8px; left: 8px; width: 20px; height: 20px; accent-color: #0ea5e9; z-index: 10; cursor: pointer; }
    .btn-remove-img { position: absolute; top: 8px; right: 8px; background: rgba(244, 63, 94, 0.9); color: #fff; width: 26px; height: 26px; border-radius: 8px; border: none; cursor: pointer; z-index: 20; display: flex; align-items: center; justify-content: center; }

    .img-badge { 
        position: absolute; bottom: 0; left: 0; right: 0; 
        background: var(--admin-primary); color: #fff; 
        font-size: 9px; font-weight: 800; text-align: center; 
        padding: 4px 0; display: none; 
    }
    .img-prev-card.is-cover-selected .img-badge { display: block; }

    /* --- BUTTON --- */
    .btn-publish-now { 
        width: 100%; 
        background: linear-gradient(135deg, #0ea5e9, #2dd4bf); 
        color: white; 
        padding: 16px; 
        border-radius: 15px; 
        font-weight: 800; 
        font-size: 15px; 
        border: none; 
        cursor: pointer; 
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2); 
        transition: 0.3s; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        gap: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-publish-now:hover { 
        transform: translateY(-3px); 
        box-shadow: 0 15px 30px rgba(14, 165, 233, 0.3); 
    }

    /* Tùy chỉnh thanh cuộn của TinyMCE để đồng bộ */
    .tox-tinymce {
        border: 1px solid rgba(0,0,0,0.05) !important;
        border-radius: 12px !important;
    }

    @media (max-width: 1100px) { .admin-grid { grid-template-columns: 1fr; } }
</style>

<div class="admin-cms-page">
    <form id="postForm" method="POST" action="/admin/posts/store" enctype="multipart/form-data">
        <!-- Nếu có CSRF token thì bỏ comment dòng dưới -->
        <!-- <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>"> -->
        
        <div class="admin-grid">
            
            <!-- CỘT CHÍNH: NỘI DUNG -->
            <div class="main-content-side">
                <div class="cms-card">
                    <input type="text" name="title" class="title-input-large" placeholder="Tiêu đề hành trình của bạn..." required autofocus>
                    
                    <label class="label-modern">Nội dung chi tiết hành trình</label>
                    <textarea id="editor" name="content"></textarea>
                </div>
            </div>

            <!-- CỘT PHỤ: CÀI ĐẶT -->
            <aside class="sidebar-sticky">
                
                <!-- Khối Xuất Bản -->
                <div class="cms-card" style="padding: 20px;">
                    <button type="submit" class="btn-publish-now">
                        <i class="fas fa-paper-plane"></i> Xuất bản ngay
                    </button>
                    <p style="text-align: center; font-size: 11px; color: #94a3b8; margin-top: 12px; font-weight: 500;">
                        Lưu ý: Kiểm tra kỹ nội dung trước khi đăng.
                    </p>
                </div>

                <!-- Khối Hình Ảnh -->
                <div class="cms-card">
                    <label class="label-modern">Hình ảnh & Ảnh bìa</label>
                    <div class="upload-zone-modern" onclick="document.getElementById('fileInput').click()">
                        <i class="fas fa-images"></i>
                        <p style="font-size: 13px; font-weight: 700; color: #0c4a6e;">Tải ảnh hành trình</p>
                        <p style="font-size: 11px; color: #64748b;">(Tối đa 10 ảnh)</p>
                        <input type="file" id="fileInput" hidden multiple accept="image/*">
                    </div>
                    
                    <input type="file" name="images[]" id="hiddenFiles" hidden multiple>

                    <div id="previewGrid" class="image-management-grid">
                        <!-- Ảnh xem trước hiện ở đây -->
                    </div>
                    
                    <div style="background: rgba(56, 189, 248, 0.05); padding: 12px; border-radius: 10px; margin-top: 15px;">
                        <p style="font-size: 11px; color: #0369a1; font-style: italic; line-height: 1.4; margin: 0;">
                            <strong>Mẹo:</strong> Tích vào ô tròn trên ảnh để chọn làm hình đại diện (Thumbnail) cho bài viết.
                        </p>
                    </div>
                </div>

                <!-- Khối Phân Loại -->
                <div class="cms-card">
                    <div style="margin-bottom: 20px;">
                        <label class="label-modern">Danh mục vùng miền</label>
                        <select name="category_id" class="input-modern" required>
                            <option value="">Chọn danh mục...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label class="label-modern">Địa điểm cụ thể</label>
                        <div style="position: relative;">
                            <i class="fas fa-map-marker-alt" style="position: absolute; left: 15px; top: 15px; color: #38bdf8;"></i>
                            <input type="text" name="location" class="input-modern" placeholder="Ví dụ: Sa Pa, Lào Cai" style="padding-left: 40px;">
                        </div>
                    </div>

                    <div>
                        <label class="label-modern">Từ khóa (Tags)</label>
                        <input type="text" name="tags" class="input-modern" placeholder="du lich, phu phuot, bien dao...">
                    </div>
                </div>

            </aside>

        </div>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
<script>
// 1. KHỞI TẠO TINYMCE
tinymce.init({
    selector: '#editor',
    height: 600,
    plugins: 'lists link image emoticons wordcount table code help',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor | alignleft aligncenter alignright alignjustify | bullist numlist | emoticons | removeformat',
    content_style: 'body { font-family: "Be Vietnam Pro", sans-serif; font-size: 15px; color: #334155; }',
    branding: false,
    promotion: false,
    setup: function (editor) {
        editor.on('init', function () {
            editor.getContainer().style.transition = "border-color 0.2s";
        });
    }
});

// 2. QUẢN LÝ FILE ẢNH
let masterFiles = [];
let coverIndex = 0;

document.getElementById('fileInput').addEventListener('change', function(e) {
    const newFiles = Array.from(e.target.files);
    
    newFiles.forEach(file => {
        const isDuplicate = masterFiles.some(f => f.name === file.name && f.size === file.size);
        if (!isDuplicate && masterFiles.length < 10) {
            masterFiles.push(file);
        }
    });

    renderUI();
    this.value = ''; 
});

function renderUI() {
    const grid = document.getElementById('previewGrid');
    grid.innerHTML = '';

    if (coverIndex >= masterFiles.length) coverIndex = 0;

    masterFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const isCover = (index === coverIndex);
            const div = document.createElement('div');
            div.className = 'img-prev-card' + (isCover ? ' is-cover-selected' : '');
            div.id = 'img-box-' + index;

            div.innerHTML = `
                <input type="radio" name="cover_index" value="${index}" 
                       class="img-radio" ${isCover ? 'checked' : ''} 
                       onclick="setAsCover(${index})">
                <button type="button" class="btn-remove-img" onclick="removeImg(${index})">
                    <i class="fas fa-times"></i>
                </button>
                <img src="${e.target.result}">
                <div class="img-badge">ẢNH ĐẠI DIỆN</div>
            `;
            grid.appendChild(div);
        }
        reader.readAsDataURL(file);
    });

    syncToInput();
}

function setAsCover(index) {
    coverIndex = index;
    document.querySelectorAll('.img-prev-card').forEach(el => el.classList.remove('is-cover-selected'));
    const target = document.getElementById('img-box-' + index);
    if(target) target.classList.add('is-cover-selected');
}

function removeImg(index) {
    masterFiles.splice(index, 1);
    renderUI();
}

function syncToInput() {
    const transfer = new DataTransfer();
    masterFiles.forEach(file => transfer.items.add(file));
    document.getElementById('hiddenFiles').files = transfer.files;
}
</script>
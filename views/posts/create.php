<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Viết hành trình mới | Vietnam Travel</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #0d9488; --primary-dark: #0f766e; --bg: #f8fafc; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Be Vietnam Pro', sans-serif; background: var(--bg); color: #1e293b; }

        /* --- HEADER --- */
        .editor-navbar { background: #fff; height: 70px; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
        .editor-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--primary); font-weight: 800; font-size: 20px; }
        .exit-btn { text-decoration: none; color: #64748b; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; }

        /* --- BỐ CỤC 2 CỘT --- */
        .editor-container { max-width: 1200px; margin: 40px auto; display: grid; grid-template-columns: 1fr 380px; gap: 30px; padding: 0 20px; }
        .main-write-card { background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.02); border: 1px solid #f1f5f9; }
        .side-config-sticky { position: sticky; top: 100px; display: flex; flex-direction: column; gap: 20px; }
        .side-card { background: #fff; border-radius: 20px; padding: 25px; border: 1px solid #f1f5f9; }

        /* --- INPUTS --- */
        .label-style { display: block; font-weight: 800; font-size: 12px; text-transform: uppercase; color: #94a3b8; margin-bottom: 12px; letter-spacing: 1px; }
        .title-input { width: 100%; border: none; font-size: 32px; font-weight: 850; outline: none; margin-bottom: 30px; color: #1e293b; }
        .input-box { width: 100%; padding: 12px 15px; border: 2px solid #f1f5f9; border-radius: 12px; font-size: 15px; outline: none; }

        /* --- QUẢN LÝ ẢNH (Bản nâng cấp) --- */
        .upload-trigger { border: 2px dashed #cbd5e1; padding: 30px; border-radius: 18px; text-align: center; cursor: pointer; background: #f8fafc; transition: 0.3s; }
        .upload-trigger:hover { border-color: var(--primary); background: #f0fdfa; }
        
        .image-preview-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 20px; }
        .img-item { position: relative; border-radius: 15px; overflow: hidden; aspect-ratio: 4/3; border: 3px solid #f1f5f9; transition: 0.3s; }
        .img-item img { width: 100%; height: 100%; object-fit: cover; }
        .img-item.is-cover { border-color: var(--primary); box-shadow: 0 0 15px rgba(13,148,136,0.3); }

        .cover-radio { position: absolute; top: 8px; left: 8px; accent-color: var(--primary); z-index: 10; width: 20px; height: 20px; cursor: pointer; }
        .btn-remove { position: absolute; top: 8px; right: 8px; background: rgba(244, 63, 94, 0.9); color: #fff; width: 24px; height: 24px; border-radius: 8px; border: none; cursor: pointer; z-index: 20; display: flex; align-items: center; justify-content: center; font-size: 10px; }
        .cover-label { position: absolute; bottom: 0; left: 0; right: 0; background: var(--primary); color: #fff; font-size: 9px; font-weight: 800; text-align: center; padding: 4px 0; display: none; }
        .img-item.is-cover .cover-label { display: block; }

        /* --- BUTTONS --- */
        .btn-publish { width: 100%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 16px; border-radius: 16px; font-weight: 800; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.3s; }
        .btn-publish:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(13, 148, 136, 0.3); }

        @media (max-width: 1000px) { .editor-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <header class="editor-navbar">
        <a href="/" class="editor-logo"><i class="fas fa-paper-plane"></i> Vietnam Travel</a>
        <div style="font-weight: 700; color: #94a3b8; font-size: 14px;">Chế độ Traveler Editor</div>
        <a href="javascript:history.back()" class="exit-btn"><i class="fas fa-times-circle"></i> Thoát</a>
    </header>

    <form id="postForm" action="/posts/store" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
        
        <div class="editor-container">
            <!-- CỘT CHÍNH -->
            <div class="main-write-card">
                <input type="text" name="title" class="title-input" placeholder="Tiêu đề hành trình..." required autofocus>
                <label class="label-style">Câu chuyện của bạn</label>
                <textarea name="content" id="userEditor"></textarea>
            </div>

            <!-- CỘT PHỤ -->
            <aside class="side-config-sticky">
                <div class="side-card">
                    <button type="submit" class="btn-publish">CHIA SẺ HÀNH TRÌNH</button>
                </div>

                <div class="side-card">
                    <label class="label-style">Hình ảnh chuyến đi</label>
                    <div class="upload-trigger" onclick="document.getElementById('imgFiles').click()">
                        <i class="fas fa-images"></i>
                        <p style="font-size: 13px; font-weight: 600;">Bấm để chọn nhiều ảnh</p>
                        <input type="file" id="imgFiles" hidden multiple accept="image/*">
                    </div>
                    
                    <!-- Input ẩn thực sự để gửi mảng file sang PHP -->
                    <input type="file" name="images[]" id="finalFiles" hidden multiple>

                    <div id="imagePreviewGrid" class="image-preview-grid"></div>
                    <p style="font-size: 11px; color: #94a3b8; margin-top: 15px; font-style: italic;">* Chọn ít nhất 1 ảnh. Tích vào ô tròn để làm ảnh đại diện.</p>
                </div>

                <div class="side-card">
                    <div style="margin-bottom: 20px;">
                        <label class="label-style">Danh mục</label>
                        <select name="category_id" class="input-box" required>
                            <option value="">Chọn vùng miền...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="label-style">Địa điểm (Tỉnh/Thành)</label>
                        <input type="text" name="location" class="input-box" placeholder="Ví dụ: Ninh Bình">
                    </div>
                </div>
            </aside>
        </div>
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: '#userEditor',
            height: 500,
            plugins: 'lists link image emoticons wordcount',
            toolbar: 'bold italic underline | bullist numlist | emoticons | removeformat',
            branding: false, promotion: false
        });

        // QUẢN LÝ DANH SÁCH FILE
        let storageFiles = [];
        let coverIdx = 0;

        document.getElementById('imgFiles').addEventListener('change', function(e) {
            const newFiles = Array.from(e.target.files);
            newFiles.forEach(file => {
                const isDup = storageFiles.some(f => f.name === file.name && f.size === file.size);
                if (!isDup && storageFiles.length < 10) storageFiles.push(file);
            });
            renderImages();
            this.value = ''; 
        });

        function renderImages() {
            const grid = document.getElementById('imagePreviewGrid');
            grid.innerHTML = '';
            if (coverIdx >= storageFiles.length) coverIdx = 0;

            storageFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const isCover = (index === coverIdx);
                    const div = document.createElement('div');
                    div.className = 'img-item' + (isCover ? ' is-cover' : '');
                    div.id = 'img-box-' + index;

                    div.innerHTML = `
                        <input type="radio" name="cover_index" value="${index}" class="cover-radio" ${isCover ? 'checked' : ''} onclick="setCover(${index})">
                        <button type="button" class="btn-remove" onclick="removeImg(${index})"><i class="fas fa-times"></i></button>
                        <img src="${e.target.result}">
                        <div class="cover-label">ẢNH ĐẠI DIỆN</div>
                    `;
                    grid.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
            syncFiles();
        }

        function setCover(index) {
            coverIdx = index;
            document.querySelectorAll('.img-item').forEach(el => el.classList.remove('is-cover'));
            document.getElementById('img-box-' + index).classList.add('is-cover');
        }

        function removeImg(index) {
            storageFiles.splice(index, 1);
            renderImages();
        }

        function syncFiles() {
            const dt = new DataTransfer();
            storageFiles.forEach(file => dt.items.add(file));
            document.getElementById('finalFiles').files = dt.files;
        }
    </script>
</body>
</html>
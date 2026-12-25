<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- TOÀN BỘ CSS CAO CẤP LỒNG TRỰC TIẾP -->
<style>
    .explore-page { background: #f8fafc; padding-bottom: 100px; }

    /* 1. HERO SECTION (GIỐNG TRANG ABOUT) */
    .explore-hero { 
        position: relative; padding: 120px 0 80px; text-align: center; color: white; overflow: hidden; 
        background: #0d9488;
    }
    .hero-bg { 
        position: absolute; inset: 0; 
        background: url('https://images.unsplash.com/photo-1528127269322-539801943592?w=1600') center/cover; 
        filter: brightness(0.5); z-index: 1; 
    }
    .hero-content-box { position: relative; z-index: 5; }
    .hero-content-box h1 { font-size: 52px; font-weight: 900; line-height: 1.2; margin: 20px 0; }
    .text-gradient-teal { background: linear-gradient(90deg, #2dd4bf, #fff); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .badge-mini { background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 50px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }

    /* 2. TOOLBAR TINH TẾ (STICKY) */
    .explore-toolbar { margin-top: -40px; position: relative; z-index: 100; }
    .toolbar-card { 
        background: white; padding: 20px 40px; border-radius: 24px; 
        box-shadow: 0 15px 40px rgba(0,0,0,0.06); border: 1px solid #f1f5f9;
        display: flex; justify-content: space-between; align-items: center; 
    }

    /* Custom Dropdown Danh mục */
    .custom-dropdown { position: relative; display: inline-block; }
    .drop-btn { 
        background: #f8fafc; border: 1.5px solid #e2e8f0; padding: 12px 25px; border-radius: 12px;
        font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 12px; cursor: pointer; min-width: 220px; justify-content: space-between;
    }
    .drop-content { 
        position: absolute; top: 110%; left: 0; width: 100%; background: white; border-radius: 15px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.1); padding: 10px 0; z-index: 1000; opacity: 0; visibility: hidden; transform: translateY(10px); transition: 0.3s;
    }
    .custom-dropdown:hover .drop-content { opacity: 1; visibility: visible; transform: translateY(0); }
    .drop-content a { display: block; padding: 12px 20px; text-decoration: none; color: #475569; font-weight: 600; font-size: 14px; text-align: left; }
    .drop-content a:hover { background: #f0fdfa; color: #0d9488; padding-left: 25px; }

    /* 3. LƯỚI BÀI VIẾT (3 CỘT) */
    .posts-premium-grid { 
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 35px; padding: 60px 0; 
    }

    .premium-card { 
        background: white; border-radius: 28px; overflow: hidden; 
        border: 1px solid #f1f5f9; transition: 0.4s; position: relative;
    }
    .premium-card:hover { transform: translateY(-12px); box-shadow: 0 25px 50px rgba(13, 148, 136, 0.1); }

    .card-thumb { position: relative; height: 220px; overflow: hidden; background: #e2e8f0; }
    .card-thumb img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
    .premium-card:hover .card-thumb img { transform: scale(1.1); }

    /* Badge danh mục kính mờ trên ảnh */
    .status-badge-modern {
        position: absolute; top: 15px; left: 15px; z-index: 10;
        background: rgba(13, 148, 136, 0.85); backdrop-filter: blur(8px);
        color: #fff; padding: 6px 14px; border-radius: 10px;
        font-size: 11px; font-weight: 800; text-transform: uppercase;
    }

    .card-main { padding: 25px; }
    .card-author-row { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; font-size: 13px; color: #94a3b8; font-weight: 600; }
    .card-author-row img { width: 30px; height: 30px; border-radius: 50%; border: 2px solid #f1f5f9; }

    .card-main h3 { font-size: 20px; font-weight: 800; line-height: 1.4; margin-bottom: 20px; height: 56px; overflow: hidden; }
    .card-main h3 a { color: #1e293b; text-decoration: none; }
    .card-main h3 a:hover { color: #0d9488; }

    .card-footer-info { display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid #f8fafc; }
    .loc { color: #0d9488; font-weight: 700; font-size: 13px; }
    .card-stats { display: flex; gap: 12px; color: #94a3b8; font-size: 12px; font-weight: 700; }

    /* 4. PHÂN TRANG HIỆN ĐẠI */
    .pagination-modern { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
    .page-node { 
        width: 45px; height: 45px; background: #fff; border-radius: 12px; 
        display: flex; align-items: center; justify-content: center; 
        text-decoration: none; color: #475569; font-weight: 700; 
        border: 1px solid #e2e8f0; transition: 0.3s; 
    }
    .page-node.active, .page-node:hover { background: #0d9488; color: #fff; border-color: #0d9488; box-shadow: 0 8px 20px rgba(13, 148, 136, 0.2); }

    @media (max-width: 1024px) { .posts-premium-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 768px) { .posts-premium-grid { grid-template-columns: 1fr; } .toolbar-card { flex-direction: column; gap: 20px; } }
</style>

<main class="explore-page">
    
    <!-- 1. HERO SECTION -->
    <section class="explore-hero">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content-box">
                <span class="badge-mini">Vietnam Travel Journal</span>
                <h1>Hành trình <span class="text-gradient-teal">Khám Phá</span></h1>
                <p>Khám phá vẻ đẹp Việt Nam qua góc nhìn chân thực của cộng đồng</p>
            </div>
        </div>
    </section>

    <!-- 2. TOOLBAR -->
    <section class="explore-toolbar">
        <div class="container">
            <div class="toolbar-card">
                <!-- Dropdown Danh mục -->
                <div class="custom-dropdown">
                    <button class="drop-btn">
                        <i class="fas fa-map-marked-alt"></i>
                        <span><?= isset($category) ? htmlspecialchars($category['name']) : 'Tất cả danh mục' ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="drop-content">
                        <a href="/posts">Tất cả bài viết</a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="/category/<?= $cat['slug'] ?>"><?= htmlspecialchars($cat['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Bộ lọc sắp xếp (Đã sửa lỗi biến $currentSort) -->
                <div class="sort-options" style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-weight: 700; color: #64748b; font-size: 14px;">Sắp xếp:</span>
                    <select onchange="location = this.value;" class="modern-select" style="padding: 10px; border-radius: 10px; border: 1.5px solid #e2e8f0; font-weight: 700; color: #1e293b; outline: none; cursor: pointer;">
                        <option value="?sort=newest" <?= ($currentSort ?? 'newest') == 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="?sort=popular" <?= ($currentSort ?? 'newest') == 'popular' ? 'selected' : '' ?>>Xem nhiều nhất</option>
                        <option value="?sort=liked" <?= ($currentSort ?? 'newest') == 'liked' ? 'selected' : '' ?>>Yêu thích nhất</option>
                        <option value="?sort=oldest" <?= ($currentSort ?? 'newest') == 'oldest' ? 'selected' : '' ?>>Từ sớm nhất</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. LƯỚI BÀI VIẾT (6 BÀI/TRANG) -->
    <section class="explore-grid-area">
        <div class="container">
            <?php if (empty($posts)): ?>
                <div style="text-align: center; padding: 100px 0; background: #fff; border-radius: 30px; border: 2px dashed #e2e8f0;">
                    <i class="fas fa-feather-alt" style="font-size: 48px; color: #e2e8f0; margin-bottom: 20px;"></i>
                    <h3 style="color: #64748b;">Chưa có bài viết nào</h3>
                </div>
            <?php else: ?>
                <div class="posts-premium-grid">
                    <?php foreach ($posts as $post): ?>
                        <article class="premium-card">
                            <div class="card-thumb">
                                <a href="/post/<?= $post['slug'] ?>">
                                    <img src="<?= !empty($post['image']) ? $post['image'] : '/assets/images/placeholder.jpg' ?>" alt="Post">
                                </a>
                                <span class="status-badge-modern">
                                    <?php 
                                        $cn = mb_strtolower($post['category_name'] ?? '');
                                        $icon = 'fa-tag';
                                        if (str_contains($cn, 'miền bắc')) $icon = 'fa-mountain';
                                        if (str_contains($cn, 'biển')) $icon = 'fa-umbrella-beach';
                                        if (str_contains($cn, 'ẩm thực')) $icon = 'fa-utensils';
                                    ?>
                                    <i class="fas <?= $icon ?>"></i> <?= htmlspecialchars($post['category_name'] ?? 'Du lịch') ?>
                                </span>
                            </div>

                            <div class="card-main">
                                <div class="card-author-row">
                                    <img src="<?= $post['avatar'] ?? '/assets/images/default-avatar.png' ?>">
                                    <span><?= htmlspecialchars($post['username'] ?? 'Thành viên') ?></span>
                                    <small>• <?= date('d/m/Y', strtotime($post['created_at'])) ?></small>
                                </div>

                                <h3><a href="/post/<?= $post['slug'] ?>"><?= htmlspecialchars($post['title']) ?></a></h3>

                                <div class="card-footer-flex">
                                    <div class="loc">
                                        <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($post['location'] ?? 'Việt Nam') ?>
                                    </div>
                                    <div class="card-stats">
                                        <button class="like-btn" data-id="<?= $post['id'] ?>" style="background:none; border:none; cursor:pointer; color:#94a3b8; font-weight:700; display:flex; align-items:center; gap:5px; padding:0;">
        <i class="far fa-heart"></i> 
        <span class="like-count"><?= $post['like_count'] ?? 0 ?></span>
    </button>
                                        <span><i class="far fa-comment"></i> <?= $post['comment_count'] ?? 0 ?></span>
                                        <span><i class="far fa-eye"></i> <?= $post['views'] ?? 0 ?></span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- 4. PHÂN TRANG -->
                <?php if (isset($totalPages) && $totalPages > 1): ?>
                    <div class="pagination-modern">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php 
                                $sortParam = ($currentSort ?? 'newest') !== 'newest' ? "&sort=$currentSort" : "";
                                $url = isset($category) ? "/category/{$category['slug']}?page=$i$sortParam" : "/posts?page=$i$sortParam";
                            ?>
                            <a href="<?= $url ?>" class="page-node <?= ($i == $currentPage) ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
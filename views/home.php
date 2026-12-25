<?php require_once __DIR__ . '/layouts/header.php'; ?>

<!-- TOÀN BỘ CSS CAO CẤP DÀNH RIÊNG CHO TRANG CHỦ -->
<style>
    /* 1. HERO SECTION */
    .home-hero {
        position: relative; height: 90vh; min-height: 700px;
        display: flex; align-items: center; color: white; overflow: hidden;
    }
    .hero-video-bg { position: absolute; top:0; left:0; width:100%; height:100%; z-index: 1; }
    .hero-video-bg img { width:100%; height:100%; object-fit: cover; filter: brightness(0.45); }
    .hero-content-modern { position: relative; z-index: 5; max-width: 900px; }
    .hero-subtitle { 
        background: rgba(20, 184, 166, 0.2); color: #2dd4bf; 
        padding: 8px 20px; border-radius: 50px; font-weight: 700; font-size: 13px; 
        text-transform: uppercase; letter-spacing: 2px; border: 1px solid rgba(45, 212, 191, 0.3);
    }
    .home-hero h1 { font-size: 68px; font-weight: 900; line-height: 1.1; margin: 25px 0; letter-spacing: -2px; }
    .text-gradient { background: linear-gradient(90deg, #2dd4bf, #fff); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero-btns { display: flex; gap: 20px; margin-top: 40px; }
    .btn-white-outline { border: 2.5px solid white; color: white; padding: 12px 35px; border-radius: 50px; font-weight: 800; transition: 0.3s; }
    .btn-white-outline:hover { background: white; color: var(--primary); }
    .hero-wave-bottom { position: absolute; bottom: -2px; left: 0; width: 100%; z-index: 6; line-height: 0; }

    /* 2. FEATURED SECTION (Vẻ đẹp VN) */
    .featured-destinations { padding: 100px 0; background: #fff; }
    .section-header-premium { margin-bottom: 60px; border-left: 6px solid var(--primary); padding-left: 30px; }
    .section-header-premium .top-tag { color: var(--primary); font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; display: block; }
    .section-header-premium h2 { font-size: 42px; font-weight: 900; color: #1e293b; margin: 0; }
    
    .destination-grid-premium { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px; }
    .dest-card-premium { 
        position: relative; border-radius: 30px; overflow: hidden; height: 500px; 
        box-shadow: 0 15px 40px rgba(0,0,0,0.08); transition: 0.5s cubic-bezier(0.2, 1, 0.3, 1);
    }
    .dest-card-premium:hover { transform: translateY(-15px); box-shadow: 0 25px 60px rgba(13, 148, 136, 0.2); }
    .dest-card-premium img { width: 100%; height: 100%; object-fit: cover; transition: 0.8s ease; }
    .dest-card-premium:hover img { transform: scale(1.1); }
    
    .dest-overlay-premium {
        position: absolute; bottom: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);
        display: flex; flex-direction: column; justify-content: flex-end; padding: 40px; color: white; z-index: 2;
    }
    .dest-overlay-premium .badge { background: var(--primary); padding: 5px 15px; border-radius: 50px; font-size: 10px; font-weight: 800; margin-bottom: 15px; width: fit-content; }
    .dest-overlay-premium h3 { font-size: 26px; font-weight: 800; margin-bottom: 10px; line-height: 1.2; }
    .dest-overlay-premium p { font-size: 15px; opacity: 0.8; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    /* 3. MAP PROMOTION (Quảng bá bản đồ) */
    .vietnam-map-promotion { padding: 120px 0; background: #f8fafc; }
    .promo-wrapper { display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
    .promo-image { position: relative; }
    .promo-image img { width: 100%; border-radius: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
    .promo-info h2 { font-size: 46px; font-weight: 900; line-height: 1.1; color: #1e293b; margin-bottom: 30px; }
    .m-feat { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; font-weight: 700; color: #475569; }
    .m-feat i { color: var(--primary); background: #fff; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

    /* 4. CATEGORIES (Khám phá vùng miền) */
    .categories-explorer { padding: 100px 0; background: #fff; }
    .section-header-center { text-align: center; margin-bottom: 60px; }
    .section-header-center h2 { font-size: 38px; font-weight: 900; margin-bottom: 15px; }
    .cat-grid-modern { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 30px; }
    .cat-card-new { 
        background: #f8fafc; padding: 50px 30px; border-radius: 28px; text-align: center; 
        border: 1px solid #f1f5f9; transition: 0.4s; text-decoration: none; color: inherit;
    }
    .cat-card-new:hover { background: #fff; transform: translateY(-15px); box-shadow: 0 20px 40px rgba(13, 148, 136, 0.1); border-color: var(--primary); }
    .cat-icon-box { 
        width: 70px; height: 70px; background: #fff; color: var(--primary); 
        border-radius: 20px; display: flex; align-items: center; justify-content: center; 
        margin: 0 auto 25px; font-size: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .cat-card-new:hover .cat-icon-box { background: var(--primary); color: white; transform: rotateY(180deg); }

    /* 5. POPULAR & CTA */
    .home-bottom-layout { padding: 100px 0; background: #f8fafc; }
    .bottom-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 50px; }
    .popular-posts-side { background: #fff; padding: 40px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
    .side-title { font-size: 22px; font-weight: 800; margin-bottom: 30px; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }
    .mini-post-card { display: flex; align-items: center; gap: 20px; padding: 15px 0; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: inherit; transition: 0.3s; }
    .mini-post-card:hover { padding-left: 10px; color: var(--primary); }
    .post-rank { font-size: 32px; font-weight: 900; color: #e2e8f0; min-width: 40px; }
    
    .cta-banner-side { 
        background: linear-gradient(rgba(13, 148, 136, 0.8), rgba(15, 23, 42, 0.8)), 
                    url('https://mangdendiscovery.vn/wp-content/uploads/2023/10/dia-diem-san-may-chup-anh-dep.jpg') center/cover;
        border-radius: 40px; display: flex; align-items: center; justify-content: center; text-align: center; color: white; padding: 60px;
    }
    .btn-white { background: white; color: var(--primary); padding: 15px 40px; border-radius: 50px; font-weight: 800; text-decoration: none; transition: 0.3s; }
    .btn-white:hover { transform: scale(1.05); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

   
</style>

<!-- 1. HERO SECTION -->
<section class="home-hero">
        <div class="hero-video-bg" style="overflow: hidden;">
        <div class="hero-slider-wrapper" id="heroSlider">
            <div class="hero-slide-item">
                <img src="https://static.vinwonders.com/2022/12/du-lich-viet-nam-05.jpg" alt="Vietnam 1">
            </div>
        </div>
    </div>

    <div class="container">
        <div class="hero-content-modern">
            <span class="hero-subtitle">Vietnam Travel Portal</span>
            <h1>Khám Phá <span class="text-gradient">Việt Nam</span> <br>Theo Cách Của Bạn</h1>
            <p>Hành trình khám phá vẻ đẹp thiên nhiên hùng vĩ và tinh hoa văn hóa ngàn năm từ Bắc vào Nam.</p>
            <div class="hero-btns">
                <a href="/posts" class="btn btn-primary btn-lg">Khám Phá Ngay</a>
                <?php if (!$user): ?>
                    <a href="/register" class="btn btn-white-outline btn-lg">Tham Gia Cộng Đồng</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="hero-wave-bottom">
        <svg viewBox="0 0 1440 120"><path fill="#ffffff" d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,48C840,43,960,53,1080,58.7C1200,64,1320,64,1380,64L1440,64L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z"></path></svg>
    </div>
</section>

<!-- 2. FEATURED DESTINATIONS: Vẻ đẹp Việt Nam -->
<section class="featured-destinations">
    <div class="container">
        <div class="section-header-premium">
            <span class="top-tag">Tiêu điểm du lịch</span>
            <h2>Vẻ Đẹp <span style="color: var(--primary);">Việt Nam</span></h2>
            <p>Những địa danh tuyệt mỹ được cộng đồng bình chọn nhiều nhất</p>
        </div>
        
        <div class="destination-grid-premium">
            <?php if (!empty($featuredPosts)): ?>
                <?php foreach ($featuredPosts as $post): ?>
                <article class="dest-card-premium">
                    <img src="<?= htmlspecialchars($post['image'] ?? '/assets/images/placeholder.jpg') ?>" alt="Travel">
                    <div class="dest-overlay-premium">
                        <span class="badge"><?= htmlspecialchars($post['category_name']) ?></span>
                        <h3><?= htmlspecialchars($post['title']) ?></h3>
                        <p><?= mb_substr(strip_tags($post['content']), 0, 80) ?>...</p>
                        <a href="/post/<?= $post['slug'] ?>" style="color: #2dd4bf; text-decoration: none; font-weight: 800; font-size: 13px; margin-top: 15px; display: inline-block;">KHÁM PHÁ NGAY →</a>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 3. MAP PROMOTION -->
<section class="vietnam-map-promotion">
    <div class="container">
        <div class="promo-wrapper">
            <div class="promo-image">
                <img src="https://togethertounknown.com/wp-content/uploads/2022/12/6-min-1024x1024.png.webp" alt="Bản đồ Việt Nam">
            </div>
            <div class="promo-info">
                <span class="tag-gold" style="color: #f59e0b; font-weight: 800; text-transform: uppercase; font-size: 13px;">Hành trình chữ S</span>
                <h2>Vẻ đẹp tiềm ẩn <br>đang chờ bạn</h2>
                <p>Khám phá 63 tỉnh thành Việt Nam qua những góc nhìn mới lạ và trải nghiệm thực tế từ những người đam mê xê dịch.</p>
                
                <div class="mini-features">
                    <div class="m-feat"><i class="fas fa-mountain"></i> <span>Kỳ quan hùng vĩ</span></div>
                    <div class="m-feat"><i class="fas fa-utensils"></i> <span>Ẩm thực độc đáo</span></div>
                    <div class="m-feat"><i class="fas fa-camera"></i> <span>Kỷ niệm vô giá</span></div>
                </div>
                <a href="/posts" class="btn btn-primary">Tìm Điểm Đến Ngay</a>
            </div>
        </div>
    </div>
</section>

<!-- 4. CATEGORIES EXPLORER -->
<section class="categories-explorer">
    <div class="container">
        <div class="section-header-center">
            <h2>Khám Phá Theo Vùng Miền</h2>
            <p>Tìm kiếm hành trình phù hợp với sở thích của bạn</p>
        </div>
        
        <div class="cat-grid-modern">
            <?php foreach ($categories as $category): ?>
                <a href="/category/<?= htmlspecialchars($category['slug']) ?>" class="cat-card-new">
                    <div class="cat-icon-box">
                        <?php 
                        $icons = ['mien-bac' => 'fa-mountain', 'mien-trung' => 'fa-sun', 'mien-nam' => 'fa-water', 'bien-dao' => 'fa-umbrella-beach'];
                        $icon = $icons[$category['slug']] ?? 'fa-map-signs';
                        ?>
                        <i class="fas <?= $icon ?>"></i>
                    </div>
                    <h4><?= htmlspecialchars($category['name']) ?></h4>
                    <span style="font-size: 13px; color: #94a3b8; font-weight: 600;"><?= $category['post_count'] ?> bài viết</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 5. POPULAR & CTA -->
<section class="home-bottom-layout">
    <div class="container">
        <div class="bottom-grid">
            <div class="popular-posts-side">
                <h3 class="side-title">Yêu thích nhất</h3>
                <?php if (!empty($popularPosts)): ?>
                    <?php foreach ($popularPosts as $index => $post): ?>
                        <a href="/post/<?= $post['slug'] ?>" class="mini-post-card">
                            <span class="post-rank"><?= $index + 1 ?></span>
                            <div class="mini-post-info">
                                <h4 style="font-weight: 700; margin-bottom: 5px;"><?= htmlspecialchars($post['title']) ?></h4>
                                <span style="font-size: 12px; color: #94a3b8;"><i class="fas fa-heart" style="color:#f43f5e"></i> <?= $post['like_count'] ?> lượt thích</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="cta-banner-side">
                <div class="cta-content" style="z-index: 2;">
                    <h2 style="font-size: 38px; font-weight: 900; margin-bottom: 20px;">Bạn có câu chuyện thú vị?</h2>
                    <p style="font-size: 18px; opacity: 0.9; margin-bottom: 35px;">Hãy chia sẻ hành trình của bạn với cộng đồng ngay hôm nay.</p>
                    <a href="/posts/create" class="btn-white">Viết bài ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
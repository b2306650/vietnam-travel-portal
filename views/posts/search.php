<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- 1. SEARCH HERO: Khối tiêu đề và thanh tìm kiếm tập trung -->
<section class="search-hero-enhanced">
    <div class="container">
        <div class="search-header-box">
            <span class="search-sub-tag">Hành trình tìm kiếm</span>
            <h1><?= !empty($keyword) ? 'Kết quả cho: "' . htmlspecialchars($keyword) . '"' : 'Tìm kiếm bài viết' ?></h1>
            
            <form action="/search" method="GET" class="search-form-premium">
                <div class="search-input-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" name="q" value="<?= htmlspecialchars($keyword ?? '') ?>" placeholder="Bạn muốn tìm địa điểm nào?">
                    <button type="submit" class="btn-search-main">Tìm ngay</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- 2. TRẠNG THÁI HIỂN THỊ -->
<main class="search-main-content">
    <div class="container">
        
        <?php if (empty($keyword)): ?>
            <!-- Trường hợp chưa nhập từ khóa -->
            <div class="search-status-card">
                <div class="status-icon"><i class="fas fa-keyboard"></i></div>
                <h3>Bắt đầu khám phá</h3>
                <p>Nhập tên địa điểm, vùng miền hoặc tiêu đề bài viết để tìm kiếm hành trình.</p>
            </div>

        <?php elseif (empty($posts)): ?>
            <!-- Trường hợp không tìm thấy bài viết -->
            <div class="search-status-card">
                <div class="status-icon"><i class="fas fa-map-signs"></i></div>
                <h3>Rất tiếc, không tìm thấy kết quả</h3>
                <p>Chúng tôi không tìm thấy bài viết nào phù hợp với từ khóa "<strong><?= htmlspecialchars($keyword) ?></strong>".</p>
                <div class="search-suggestions">
                    <span>Gợi ý dành cho bạn:</span>
                    <div class="suggest-tags">
                        <a href="/search?q=Hà Nội">#Hà Nội</a>
                        <a href="/search?q=Vịnh Hạ Long">#Hạ Long</a>
                        <a href="/search?q=Ẩm thực">#Ẩm thực</a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Trường hợp có dữ liệu: Hiển thị kết quả -->
            <div class="results-meta">
                <p><i class="fas fa-check-circle"></i> Tìm thấy <strong><?= count($posts) ?></strong> bài viết phù hợp</p>
                <hr>
            </div>

            <div class="posts-grid-standard">
                <?php foreach ($posts as $post): ?>
                    <article class="post-card-v2">
                        <div class="card-img-box">
                            <a href="/post/<?= htmlspecialchars($post['slug']) ?>">
                                <?php if ($post['image']): ?>
                                    <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                                <?php else: ?>
                                    <div class="card-placeholder"><i class="fas fa-mountain"></i></div>
                                <?php endif; ?>
                            </a>
                            <span class="card-cat-tag"><?= htmlspecialchars($post['category_name'] ?? 'Du lịch') ?></span>
                        </div>
                        
                        <div class="card-content-v2">
                            <div class="author-meta-v2">
                                <img src="<?= htmlspecialchars($post['avatar'] ?? '/assets/images/default-avatar.png') ?>" alt="">
                                <span><?= htmlspecialchars($post['username'] ?? 'Ẩn danh') ?></span>
                            </div>
                            
                            <h3 class="card-title-v2">
                                <a href="/post/<?= htmlspecialchars($post['slug']) ?>"><?= htmlspecialchars($post['title']) ?></a>
                            </h3>
                            
                            <div class="card-location-v2">
                                <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($post['location'] ?? 'Việt Nam') ?>
                            </div>
                            
                            <div class="card-footer-v2">
                                <span><i class="far fa-heart"></i> <?= $post['like_count'] ?? 0 ?></span>
                                <span><i class="far fa-comment"></i> <?= $post['comment_count'] ?? 0 ?></span>
                                <span><i class="far fa-eye"></i> <?= $post['views'] ?? 0 ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
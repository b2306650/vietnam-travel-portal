<?php require_once __DIR__ . '/layouts/header.php'; ?>

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Khám Phá Việt Nam</h1>
        <p>Hành trình khám phá vẻ đẹp thiên nhiên và văn hóa Việt Nam từ Bắc vào Nam</p>
        <div class="hero-buttons">
            <a href="/posts" class="btn btn-primary btn-lg">Bắt Đầu Khám Phá</a>
            <?php if (!$user): ?>
                <a href="/register" class="btn btn-outline btn-lg">Tham Gia Cộng Đồng</a>
            <?php else: ?>
                <a href="/posts/create" class="btn btn-outline btn-lg">Chia Sẻ Hành Trình</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="destination-showcase">
    <div class="container">
        <div class="section-header">
            <h2>Vẻ Đẹp Việt Nam</h2>
            <p>Những địa danh tuyệt mỹ không thể bỏ qua</p>
        </div>
        <div class="destination-grid">
            <div class="destination-card">
                <img src="/assets/images/halong.jpg" alt="Vịnh Hạ Long">
                <div class="destination-overlay">
                    <h3>Vịnh Hạ Long</h3>
                    <p>Di sản thiên nhiên thế giới với hàng ngàn đảo đá vôi kỳ vĩ trên làn nước xanh lục bảo.</p>
                </div>
            </div>
            <div class="destination-card">
                <img src="/assets/images/hoian.jpg" alt="Phố Cổ Hội An">
                <div class="destination-overlay">
                    <h3>Phố Cổ Hội An</h3>
                    <p>Vẻ đẹp hoài cổ với những con phố đèn lồng rực rỡ và kiến trúc đa văn hóa độc đáo.</p>
                </div>
            </div>
            <div class="destination-card">
                <img src="/assets/images/danang.jpg" alt="Đà Nẵng">
                <div class="destination-overlay">
                    <h3>Cầu Vàng Đà Nẵng</h3>
                    <p>Kiến trúc ấn tượng vươn ra từ sườn núi, mang lại góc nhìn toàn cảnh tuyệt đẹp của Bà Nà Hills.</p>
                </div>
            </div>
            <div class="destination-card">
                <img src="/assets/images/sapa.jpg" alt="Sapa">
                <div class="destination-overlay">
                    <h3>Ruộng Bậc Thang Sapa</h3>
                    <p>Những dải lụa xanh mướt uốn lượn giữa núi rừng Tây Bắc hùng vĩ và thơ mộng.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="info-section">
    <div class="container">
        <div class="info-grid">
            <div class="info-text">
                <h2>Chào Mừng Đến Với Vietnam Travel</h2>
                <p>Chúng tôi là cộng đồng chia sẻ kinh nghiệm du lịch Việt Nam lớn nhất. Nơi bạn có thể tìm thấy những bí kíp du lịch hữu ích và chia sẻ những khoảnh khắc đáng nhớ của mình.</p>
                <div class="info-features">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div>
                        <div class="feature-content">
                            <h4>Hướng Dẫn Chi Tiết</h4>
                            <p>Cung cấp lộ trình và điểm đến hấp dẫn trên khắp 63 tỉnh thành.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-users"></i></div>
                        <div class="feature-content">
                            <h4>Cộng Đồng Sôi Nổi</h4>
                            <p>Giao lưu và học hỏi kinh nghiệm từ những "phượt thủ" dày dặn kinh nghiệm.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="info-image">
                <img src="/assets/images/halong.jpg" alt="Vietnam Travel" style="border-radius: var(--radius); box-shadow: var(--shadow-lg);">
            </div>
        </div>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2>Điểm Đến Phổ Biến</h2>
            <p>Khám phá các vùng miền tuyệt đẹp của Việt Nam</p>
        </div>
        
        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
                <a href="/category/<?= htmlspecialchars($category['slug']) ?>" class="category-card">
                    <div class="category-icon">
                        <?php 
                        $icons = [
                            'mien-bac' => 'fa-mountain',
                            'mien-trung' => 'fa-sun',
                            'mien-nam' => 'fa-water',
                            'bien-dao' => 'fa-umbrella-beach',
                            'di-san' => 'fa-landmark',
                            'am-thuc' => 'fa-utensils'
                        ];
                        $icon = $icons[$category['slug']] ?? 'fa-location-dot';
                        ?>
                        <i class="fas <?= $icon ?>"></i>
                    </div>
                    <h3><?= htmlspecialchars($category['name']) ?></h3>
                    <span class="post-count"><?= $category['post_count'] ?> bài viết</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2>Bài Viết Mới Nhất</h2>
            <a href="/posts" class="view-all">Xem tất cả <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="fas fa-compass"></i>
                <h3>Chưa có bài viết nào</h3>
                <p>Hãy là người đầu tiên chia sẻ trải nghiệm du lịch của bạn!</p>
                <?php if ($user): ?>
                    <a href="/posts/create" class="btn btn-primary">Đăng Bài Viết</a>
                <?php else: ?>
                    <a href="/register" class="btn btn-primary">Đăng Ký Ngay</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <a href="/post/<?= htmlspecialchars($post['slug']) ?>" class="post-image">
                            <?php if ($post['image']): ?>
                                <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                            <?php else: ?>
                                <div class="placeholder-image">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <?php if ($post['category_name']): ?>
                                <span class="category-badge"><?= htmlspecialchars($post['category_name']) ?></span>
                            <?php endif; ?>
                        </a>
                        
                        <div class="post-content">
                            <div class="post-meta">
                                <img src="<?= htmlspecialchars($post['avatar'] ?? '/assets/images/default-avatar.png') ?>" alt="" class="avatar-tiny">
                                <span><?= htmlspecialchars($post['username'] ?? 'Ẩn danh') ?></span>
                                <span class="dot">•</span>
                                <span><?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                            </div>
                            
                            <h3><a href="/post/<?= htmlspecialchars($post['slug']) ?>"><?= htmlspecialchars($post['title']) ?></a></h3>
                            
                            <?php if ($post['location']): ?>
                                <p class="post-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($post['location']) ?></p>
                            <?php endif; ?>
                            
                            <div class="post-stats">
                                <span><i class="fas fa-heart"></i> <?= $post['like_count'] ?? 0 ?></span>
                                <span><i class="fas fa-comment"></i> <?= $post['comment_count'] ?? 0 ?></span>
                                <span><i class="fas fa-eye"></i> <?= $post['views'] ?? 0 ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($popularPosts)): ?>
<section class="popular-section">
    <div class="container">
        <div class="section-header">
            <h2>Được Yêu Thích Nhất</h2>
        </div>
        
        <div class="popular-grid">
            <?php foreach ($popularPosts as $index => $post): ?>
                <a href="/post/<?= htmlspecialchars($post['slug']) ?>" class="popular-item">
                    <span class="rank"><?= $index + 1 ?></span>
                    <div class="popular-info">
                        <h4><?= htmlspecialchars($post['title']) ?></h4>
                        <span><i class="fas fa-heart"></i> <?= $post['like_count'] ?? 0 ?> lượt thích</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Chia Sẻ Hành Trình Của Bạn</h2>
            <p>Tham gia cộng đồng và chia sẻ những trải nghiệm du lịch tuyệt vời tại Việt Nam</p>
            <?php if (!$user): ?>
                <a href="/register" class="btn btn-primary btn-lg">Đăng Ký Miễn Phí</a>
            <?php else: ?>
                <a href="/posts/create" class="btn btn-primary btn-lg">Đăng Bài Ngay</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

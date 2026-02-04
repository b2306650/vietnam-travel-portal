<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Khám Phá</h1>
        <p>Tất cả bài viết về du lịch Việt Nam</p>
    </div>
</section>

<section class="posts-section">
    <div class="container">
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
            
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="/posts?page=<?= $currentPage - 1 ?>" class="page-link"><i class="fas fa-chevron-left"></i></a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="/posts?page=<?= $i ?>" class="page-link <?= $i === $currentPage ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="/posts?page=<?= $currentPage + 1 ?>" class="page-link"><i class="fas fa-chevron-right"></i></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

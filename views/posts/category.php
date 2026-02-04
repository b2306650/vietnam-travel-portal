<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="page-header category-header">
    <div class="container">
        <nav class="breadcrumb">
            <a href="/">Trang chủ</a> <i class="fas fa-chevron-right"></i>
            <a href="/posts">Khám phá</a> <i class="fas fa-chevron-right"></i>
            <span><?= htmlspecialchars($category['name']) ?></span>
        </nav>
        <h1><?= htmlspecialchars($category['name']) ?></h1>
        <?php if ($category['description']): ?>
            <p><?= htmlspecialchars($category['description']) ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="posts-section">
    <div class="container">
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3>Chưa có bài viết trong danh mục này</h3>
                <p>Hãy là người đầu tiên chia sẻ về <?= htmlspecialchars($category['name']) ?>!</p>
                <?php if ($user): ?>
                    <a href="/posts/create" class="btn btn-primary">Đăng Bài Viết</a>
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
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

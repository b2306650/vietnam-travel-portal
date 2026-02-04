<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Kết Quả Tìm Kiếm</h1>
        <?php if ($keyword): ?>
            <p>Tìm kiếm cho: <strong>"<?= htmlspecialchars($keyword) ?>"</strong></p>
        <?php endif; ?>
    </div>
</section>

<section class="posts-section">
    <div class="container">
        <div class="search-box">
            <form action="/search" method="GET" class="search-form-large">
                <input type="text" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="Nhập từ khóa tìm kiếm...">
                <button type="submit"><i class="fas fa-search"></i> Tìm Kiếm</button>
            </form>
        </div>
        
        <?php if (empty($keyword)): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>Nhập từ khóa để tìm kiếm</h3>
                <p>Tìm kiếm bài viết theo tên địa điểm, tiêu đề hoặc nội dung</p>
            </div>
        <?php elseif (empty($posts)): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>Không tìm thấy kết quả</h3>
                <p>Thử tìm kiếm với từ khóa khác</p>
            </div>
        <?php else: ?>
            <p class="results-count">Tìm thấy <?= count($posts) ?> bài viết</p>
            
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

<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Bài Viết Của Tôi</h1>
        <p>Quản lý tất cả bài viết bạn đã đăng</p>
    </div>
</section>

<section class="posts-section">
    <div class="container">
        <div class="page-actions">
            <a href="/posts/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Đăng Bài Mới
            </a>
        </div>
        
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="fas fa-pen-fancy"></i>
                <h3>Bạn chưa có bài viết nào</h3>
                <p>Hãy chia sẻ trải nghiệm du lịch đầu tiên của bạn!</p>
                <a href="/posts/create" class="btn btn-primary">Đăng Bài Viết</a>
            </div>
        <?php else: ?>
            <div class="my-posts-list">
                <?php foreach ($posts as $post): ?>
                    <div class="my-post-item">
                        <div class="post-thumb">
                            <?php if ($post['image']): ?>
                                <img src="<?= htmlspecialchars($post['image']) ?>" alt="">
                            <?php else: ?>
                                <div class="placeholder-image-small">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="post-info">
                            <h3><a href="/post/<?= htmlspecialchars($post['slug']) ?>"><?= htmlspecialchars($post['title']) ?></a></h3>
                            <div class="post-meta">
                                <?php if ($post['category_name']): ?>
                                    <span class="category-tag"><?= htmlspecialchars($post['category_name']) ?></span>
                                <?php endif; ?>
                                <span><i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                                <span><i class="fas fa-heart"></i> <?= $post['like_count'] ?? 0 ?></span>
                                <span><i class="fas fa-comment"></i> <?= $post['comment_count'] ?? 0 ?></span>
                            </div>
                        </div>
                        
                        <div class="post-actions-menu">
                            <a href="/post/<?= htmlspecialchars($post['slug']) ?>" class="btn btn-small btn-outline">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/post/<?= htmlspecialchars($post['slug']) ?>/edit" class="btn btn-small btn-outline">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="/post/<?= htmlspecialchars($post['slug']) ?>/delete" method="POST" class="inline-form" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                <button type="submit" class="btn btn-small btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

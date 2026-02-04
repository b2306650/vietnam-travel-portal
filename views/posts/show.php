<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<article class="post-detail">
    <div class="container">
        <div class="post-header">
            <?php if ($post['category_name']): ?>
                <a href="/category/<?= htmlspecialchars($post['category_slug']) ?>" class="category-link">
                    <?= htmlspecialchars($post['category_name']) ?>
                </a>
            <?php endif; ?>
            
            <h1><?= htmlspecialchars($post['title']) ?></h1>
            
            <div class="post-info">
                <div class="author-info">
                    <img src="<?= htmlspecialchars($post['avatar'] ?? '/assets/images/default-avatar.png') ?>" alt="" class="avatar-medium">
                    <div>
                        <strong><?= htmlspecialchars($post['username'] ?? 'Ẩn danh') ?></strong>
                        <span><?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></span>
                    </div>
                </div>
                
                <?php if ($post['location']): ?>
                    <span class="location-tag">
                        <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($post['location']) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($post['image']): ?>
            <div class="post-featured-image">
                <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
            </div>
        <?php endif; ?>
        
        <div class="post-body">
            <div class="post-text">
                <?= nl2br(htmlspecialchars($post['content'])) ?>
            </div>
            
            <div class="post-actions">
                <button class="action-btn like-btn <?= $userLiked ? 'liked' : '' ?>" data-post-id="<?= $post['id'] ?>">
                    <i class="<?= $userLiked ? 'fas' : 'far' ?> fa-heart"></i>
                    <span class="like-count"><?= $post['like_count'] ?? 0 ?></span>
                </button>
                
                <button class="action-btn" id="scrollToComments">
                    <i class="far fa-comment"></i>
                    <span><?= $post['comment_count'] ?? 0 ?></span>
                </button>
                
                <div class="share-dropdown">
                    <button class="action-btn share-btn">
                        <i class="fas fa-share-alt"></i>
                        <span class="share-count"><?= $post['share_count'] ?? 0 ?></span>
                    </button>
                    <div class="share-menu">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($_SERVER['REQUEST_URI']) ?>" target="_blank" class="share-link" data-platform="facebook" data-post-id="<?= $post['id'] ?>">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode($_SERVER['REQUEST_URI']) ?>&text=<?= urlencode($post['title']) ?>" target="_blank" class="share-link" data-platform="twitter" data-post-id="<?= $post['id'] ?>">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <button class="share-link copy-link" data-url="<?= $_SERVER['REQUEST_URI'] ?>">
                            <i class="fas fa-link"></i> Sao chép liên kết
                        </button>
                    </div>
                </div>
                
                <span class="view-count">
                    <i class="fas fa-eye"></i> <?= $post['views'] ?? 0 ?> lượt xem
                </span>
            </div>
            
            <?php if ($user && $user['id'] == $post['user_id']): ?>
                <div class="post-owner-actions">
                    <a href="/post/<?= htmlspecialchars($post['slug']) ?>/edit" class="btn btn-outline">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </a>
                    <form action="/post/<?= htmlspecialchars($post['slug']) ?>/delete" method="POST" class="inline-form" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Xóa
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</article>

<section class="comments-section" id="comments">
    <div class="container">
        <h2><i class="fas fa-comments"></i> Bình Luận (<?= count($comments) ?>)</h2>
        
        <?php if ($user): ?>
            <form class="comment-form" id="commentForm" data-post-id="<?= $post['id'] ?>" data-csrf-token="<?= htmlspecialchars($csrf_token) ?>">
                <div class="comment-input-group">
                    <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="" class="avatar-small">
                    <textarea name="content" placeholder="Viết bình luận của bạn..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Gửi
                </button>
            </form>
        <?php else: ?>
            <div class="login-prompt">
                <p>Vui lòng <a href="/login">đăng nhập</a> để bình luận.</p>
            </div>
        <?php endif; ?>
        
        <div class="comments-list" id="commentsList">
            <?php if (empty($comments)): ?>
                <p class="no-comments">Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-item" data-comment-id="<?= $comment['id'] ?>">
                        <img src="<?= htmlspecialchars($comment['avatar'] ?? '/assets/images/default-avatar.png') ?>" alt="" class="avatar-small">
                        <div class="comment-body">
                            <div class="comment-header">
                                <strong><?= htmlspecialchars($comment['username']) ?></strong>
                                <span class="comment-time"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
                            </div>
                            <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                            <?php if ($user && $user['id'] == $comment['user_id']): ?>
                                <button class="delete-comment-btn" data-comment-id="<?= $comment['id'] ?>">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

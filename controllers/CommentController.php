<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Post.php';

class CommentController extends Controller {
    private $commentModel;
    private $postModel;
    
    public function __construct() {
        $this->commentModel = new Comment();
        $this->postModel = new Post();
    }
    
    public function store() {
        $this->requireLogin();
        $this->validateCsrf();
        
        $postId = (int)($_POST['post_id'] ?? 0);
        $content = $this->sanitize($_POST['content'] ?? '');
        
        if (empty($content) || !$postId) {
            $this->json(['error' => 'Nội dung không được để trống'], 400);
            return;
        }
        
        $post = $this->postModel->findById($postId);
        if (!$post) {
            $this->json(['error' => 'Bài viết không tồn tại'], 404);
            return;
        }
        
        try {
            $commentId = $this->commentModel->create($postId, $_SESSION['user_id'], $content);
            $this->json([
                'success' => true,
                'comment' => [
                    'id' => $commentId,
                    'content' => $content,
                    'username' => $_SESSION['username'],
                    'avatar' => $_SESSION['avatar'] ?? '/assets/images/default-avatar.png',
                    'created_at' => date('Y-m-d H:i:s')
                ]
            ]);
        } catch (Exception $e) {
            $this->json(['error' => 'Có lỗi xảy ra'], 500);
        }
    }
    
    public function delete() {
        $this->requireLogin();
        $this->validateCsrf();
        
        $commentId = (int)($_POST['comment_id'] ?? 0);
        
        if (!$commentId) {
            $this->json(['error' => 'ID bình luận không hợp lệ'], 400);
            return;
        }
        
        $result = $this->commentModel->deleteByUser($commentId, $_SESSION['user_id']);
        
        if ($result) {
            $this->json(['success' => true]);
        } else {
            $this->json(['error' => 'Không thể xóa bình luận'], 403);
        }
    }
}

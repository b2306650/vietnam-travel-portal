<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Like.php';
require_once __DIR__ . '/../models/Post.php';

class LikeController extends Controller {
    private $likeModel;
    private $postModel;
    
    public function __construct() {
        $this->likeModel = new Like();
        $this->postModel = new Post();
    }
    
    public function toggle() {
        if (!$this->isLoggedIn()) {
            $this->json(['error' => 'Vui lòng đăng nhập'], 401);
            return;
        }
        $this->validateCsrf();
        
        $postId = (int)($_POST['post_id'] ?? 0);
        
        if (!$postId) {
            $this->json(['error' => 'ID bài viết không hợp lệ'], 400);
            return;
        }
        
        $post = $this->postModel->findById($postId);
        if (!$post) {
            $this->json(['error' => 'Bài viết không tồn tại'], 404);
            return;
        }
        
        try {
            $result = $this->likeModel->toggle($postId, $_SESSION['user_id']);
            $likeCount = $this->likeModel->countByPost($postId);
            
            $this->json([
                'success' => true,
                'action' => $result['action'],
                'likeCount' => $likeCount
            ]);
        } catch (Exception $e) {
            $this->json(['error' => 'Có lỗi xảy ra'], 500);
        }
    }
}

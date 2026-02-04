<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Share.php';
require_once __DIR__ . '/../models/Post.php';

class ShareController extends Controller {
    private $shareModel;
    private $postModel;
    
    public function __construct() {
        $this->shareModel = new Share();
        $this->postModel = new Post();
    }
    
    public function track() {
        $this->validateCsrf();
        
        $postId = (int)($_POST['post_id'] ?? 0);
        $platform = $this->sanitize($_POST['platform'] ?? 'other');
        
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
            $userId = $this->isLoggedIn() ? $_SESSION['user_id'] : null;
            $this->shareModel->create($postId, $userId, $platform);
            $shareCount = $this->shareModel->countByPost($postId);
            
            $this->json([
                'success' => true,
                'shareCount' => $shareCount
            ]);
        } catch (Exception $e) {
            $this->json(['error' => 'Có lỗi xảy ra'], 500);
        }
    }
}

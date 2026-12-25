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
        $this->json(['success' => false, 'error' => 'Login required'], 401);
    }

    $postId = (int)($_POST['post_id'] ?? 0);
    $userId = $_SESSION['user_id'];

    try {
        $result = $this->likeModel->toggle($postId, $userId);
        $count = $this->likeModel->countByPost($postId);

        $this->json([
            'success' => true,
            'action' => $result['action'],
            'likeCount' => $count
        ]);
    } catch (Exception $e) {
        $this->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
}

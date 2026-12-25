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
    header('Content-Type: application/json');
    
    // TODO: CSRF validation - temporarily disabled for debugging
    // Enable after confirming it works
    /*
    $csrfToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (empty($csrfToken) || empty($sessionToken) || !hash_equals($sessionToken, $csrfToken)) {
        echo json_encode(['success' => false, 'error' => 'CSRF token không hợp lệ']);
        exit;
    }
    */
    
    $postId = (int)($_POST['post_id'] ?? 0);
    $content = $_POST['content'] ?? '';
    
    if (empty($content) || !$postId) {
        echo json_encode(['success' => false, 'error' => 'Nội dung không được để trống']);
        exit;
    }

    // 1. DANH SÁCH TỪ KHÓA NHẠY CẢM / SPAM (Bạn có thể thêm bớt tùy ý)
    $badWords = ['dm', 'vl', 'đcm', 'lừa đảo', 'http', '.com', '.vn', 'mua bán', 'sex', 'đánh bài'];
    
    // 2. KIỂM TRA NỘI DUNG
    $isSuspicious = false;
    $lowerContent = mb_strtolower($content, 'UTF-8');

    foreach ($badWords as $word) {
        if (strpos($lowerContent, $word) !== false) {
            $isSuspicious = true;
            break;
        }
    }

    // 3. QUYẾT ĐỊNH TRẠNG THÁI
    // Nếu là Admin hoặc nội dung sạch -> 'approved'
    // Nếu nội dung nghi vấn -> 'pending'
    $status = ($_SESSION['role'] === 'admin' || !$isSuspicious) ? 'approved' : 'pending';

    try {
        $cleanContent = $this->sanitize($content);
        $commentId = $this->commentModel->create($postId, $_SESSION['user_id'], $cleanContent, $status);
        
        echo json_encode([
            'success' => true,
            'status'  => $status,
            'comment' => [
                'id' => $commentId,
                'content' => $cleanContent,
                'username' => $_SESSION['username'],
                'avatar' => $_SESSION['avatar'] ?? '/assets/images/default-avatar.png',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Lỗi hệ thống: ' . $e->getMessage()]);
        exit;
    }
}    
    public function delete() {
        $this->requireLogin();
        header('Content-Type: application/json');
        
        // TODO: CSRF validation - temporarily disabled for debugging
        // Enable after confirming it works
        /*
        $csrfToken = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        if (empty($csrfToken) || empty($sessionToken) || !hash_equals($sessionToken, $csrfToken)) {
            echo json_encode(['success' => false, 'error' => 'CSRF token không hợp lệ']);
            exit;
        }
        */
        
        $commentId = (int)($_POST['comment_id'] ?? 0);
        $userId = $_SESSION['user_id'];
        
        // Admin xóa mọi bài, User chỉ xóa bài của mình
        if ($_SESSION['role'] === 'admin') {
            $result = $this->commentModel->delete($commentId);
        } else {
            $result = $this->commentModel->deleteByUser($commentId, $userId);
        }

        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Bạn không có quyền xóa']);
        }
        exit;
    }
}

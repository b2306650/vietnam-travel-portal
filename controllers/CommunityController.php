<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/CommunityPost.php';
require_once __DIR__ . '/../models/CommunityReaction.php';
require_once __DIR__ . '/../models/Report.php';
require_once __DIR__ . '/../helpers/UploadTrait.php';

class CommunityController extends Controller {
    private $communityModel;
   use UploadTrait; 
    public function __construct() {
        $this->communityModel = new CommunityPost();
    }

    // Hiển thị trang danh sách cảm nghĩ
    public function index() {
        $userId = $_SESSION['user_id'] ?? 0;
        $posts = $this->communityModel->getAllWithUser($userId);
        
        $this->view('community', [
            'posts' => $posts,
            'pageTitle' => 'Cộng đồng Travel Glass'
        ]);
    }

    // Xử lý lưu bài đăng mới
    public function store() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = $this->sanitize($_POST['content'] ?? '');
            $userId = $_SESSION['user_id'];

            if (empty($content)) {
                $this->redirect('/community?error=empty_content');
                return;
            }

            $result = $this->communityModel->createPost($userId, $content);
            $this->redirect('/community' . ($result ? '?success=posted' : '?error=system'));
        }
    }

    // Gửi cảm xúc (Icon) - Gọi qua AJAX
     public function react() {
        // Check login trước, nếu không login thì trả JSON error
        if (!$this->isLoggedIn()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập']);
            exit;
        }
        
        $postId = (int)$_POST['post_id'];
        $iconType = $_POST['icon_type']; 
        $userId = $_SESSION['user_id'];

        $reactionModel = new CommunityReaction();
        $result = $reactionModel->toggleReaction($postId, $userId, $iconType);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'message' => 'Đã thả reaction']);
        exit;
    }
    public function comment() {
        $this->requireLogin();
        $postId = (int)$_POST['post_id'];
        $content = $this->sanitize($_POST['content']);
        $userId = $_SESSION['user_id'];
        $imagePath = null;

        if (isset($_FILES['comment_image']) && $_FILES['comment_image']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->handleUpload($_FILES['comment_image'], 'comments');
        }

        $commentModel = new Comment();
        $commentModel->createCommunityComment($postId, $userId, $content, $imagePath);

           $this->redirect('/community?open_post=' . $postId . '#post-' . $postId);
    exit();

    }
    public function deleteComment() {
    $this->requireLogin();
    
    $commentId = (int)$_POST['id'];
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['role'];

    $commentModel = new Comment();

    if ($userRole === 'admin') {
        // Nếu là admin, xóa thẳng
        $commentModel->delete($commentId);
    } else {
        // Nếu là user thường, chỉ xóa nếu đúng là chủ bình luận
        $commentModel->deleteByUser($commentId, $userId);
    }

    $this->redirect('/community');
}

    public function delete() {
        $this->requireLogin();
        
        $postId = (int)$_POST['id'];
        $userId = $_SESSION['user_id'];
        $userRole = $_SESSION['role'];

        // Lấy thông tin bài viết
        $post = $this->communityModel->findById($postId);
        
        if (!$post) {
            $this->redirect('/community?error=not_found');
            return;
        }

        // Kiểm tra quyền xóa (chủ bài hoặc admin)
        if ($userRole === 'admin' || $post['user_id'] == $userId) {
            $this->communityModel->delete($postId);
            $this->redirect('/community?success=deleted');
        } else {
            $this->redirect('/community?error=unauthorized');
        }
    }

    // Gửi báo cáo - Gọi qua AJAX
    public function report() {
        // Check login trước, nếu không login thì trả JSON error
        if (!$this->isLoggedIn()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập để báo cáo']);
            exit;
        }
        
        $postId = (int)$_POST['post_id'];
        $reason = $this->sanitize($_POST['reason']);
        $userId = $_SESSION['user_id'];

        $reportModel = new Report();
        $result = $reportModel->sendReport($userId, $postId, $reason);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
        exit;
    }
}
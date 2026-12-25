<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../helpers/UploadTrait.php';

class ProfileController extends Controller {
    use UploadTrait;
    private $userModel;
    private $postModel;

    public function __construct() {
        $this->requireLogin(); // Bắt buộc đăng nhập mới vào được trang này
        $this->userModel = new User();
        $this->postModel = new Post();
    }

    public function index() {
    $userId = $_SESSION['user_id'];
    $user = $this->userModel->getUserById($userId);
    $posts = $this->postModel->getByUser($userId);
    
    // --- LẤY DỮ LIỆU THỐNG KÊ (Sửa lỗi Warning line 18, 19) ---
    $totalPosts = $this->postModel->countByUser($userId);
    $totalLikes = $this->postModel->totalLikesReceived($userId);

    $this->view('profile/index', [
        'profile'    => $user,
        'posts'      => $posts,
        'totalPosts' => $totalPosts, // Truyền biến này sang View
        'totalLikes' => $totalLikes, // Truyền biến này sang View
        'pageTitle'  => 'Trang cá nhân của tôi'
    ]);
}

    public function update() {
    $this->requireLogin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId = $_SESSION['user_id'];
        // Lấy username mới từ form, nếu trống thì dùng lại cái cũ
        $username = !empty($_POST['username']) ? $this->sanitize($_POST['username']) : $_SESSION['username'];
        
        $avatarPath = null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $avatarPath = $this->handleUpload($_FILES['avatar'], 'avatars/');
        }

        if ($this->userModel->updateProfile($userId, $username, $avatarPath)) {
            // CẬP NHẬT LẠI SESSION NGAY LẬP TỨC
            $_SESSION['username'] = $username;
            if ($avatarPath) $_SESSION['avatar'] = $avatarPath;
            
            $this->redirect('/profile?success=1');
        }
    }
}
}
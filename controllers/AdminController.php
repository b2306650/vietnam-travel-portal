<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/PostImage.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Like.php';
require_once __DIR__ . '/../helpers/UploadTrait.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Report.php';
class AdminController extends Controller {
    use UploadTrait;

    private $postModel;
    private $postImageModel;
    private $userModel;
    private $commentModel;
    private $likeModel;

    public function __construct() {
        $this->postModel = new Post();
        $this->postImageModel = new PostImage();
        $this->userModel = new User();
        $this->commentModel = new Comment();
        $this->likeModel = new Like();

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Kiểm tra quyền truy cập (Trừ trang login và verify-pin)
        if ($uri !== '/admin/login' && $uri !== '/admin/verify-pin') {
            $this->checkAdminAccess();
        }
    }
// Trong file models/Comment.php (Bạn chỉ cần kiểm tra xem có giống thế này không)

    /* --- HÀM KIỂM TRA QUYỀN VÀ MÃ PIN --- */
    private function checkAdminAccess() {
         if (!isset($_SESSION['pin_verified']) || $_SESSION['pin_verified'] !== true) {
        $this->redirect('/admin/verify-pin');
    }
}
/* --- PHÊ DUYỆT BÌNH LUẬN --- */
    public function approveComment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_id'])) {
            $commentId = (int)$_POST['comment_id'];
            $this->commentModel->approve($commentId);
            $this->redirect('/admin/comments?success=approved');
        }
    }

    /* --- TỪ CHỐI BÌNH LUẬN --- */
    public function rejectComment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_id'])) {
            $commentId = (int)$_POST['comment_id'];
            $this->commentModel->reject($commentId);
            $this->redirect('/admin/comments?success=rejected');
        }
    }
// Hiện trang nhập PIN
public function showVerifyPin() {
    // Chỉ cho phép admin đã login mới được vào trang nhập PIN
    if ($_SESSION['role'] !== 'admin') { $this->redirect('/'); }
    
    require __DIR__ . '/../views/admin/verify_pin.php';
}

// Xử lý khi bấm nút Xác nhận mã PIN
public function verifyPin() {
    $pin = $_POST['pin'] ?? '';
    $correctPin = "202509"; // ĐỔI MÃ PIN CỦA BẠN TẠI ĐÂY

    if ($pin === $correctPin) {
        $_SESSION['pin_verified'] = true;
        $this->redirect('/admin/dashboard'); // Nhập đúng mới cho vào Dashboard
    } else {
        $error = "Mã PIN không chính xác!";
        require __DIR__ . '/../views/admin/verify_pin.php';
    }
}
public function getNotificationApi() {
    $postModel = new Post();
    // Đếm số bài đang chờ duyệt (pending)
    $count = $postModel->countByStatus('pending'); 

    header('Content-Type: application/json');
    echo json_encode(['pendingCount' => $count]);
    exit;
}
    /* --- 1. DASHBOARD & THỐNG KÊ --- */
    public function dashboard() {
        $this->view('admin/layout', [
            'totalPosts'      => $this->postModel->count(),
            'pendingPosts'    => $this->postModel->countByStatus('pending'),
            'approvedPosts'   => $this->postModel->countByStatus('approved'),
            'rejectedPosts'   => $this->postModel->countByStatus('rejected'),
            'totalUsers'      => $this->userModel->count(),
            'totalComments'   => $this->commentModel->count(),
            'totalLikes'      => $this->likeModel->count(),
            'totalPageViews'  => $this->postModel->getTotalPageViews(),
            'monthlyData'     => $this->postModel->getMonthlyStats(),
            'view'            => 'dashboard'
        ]);
    }

    /* --- 2. QUẢN LÝ BÀI VIẾT --- */
    public function posts() {
        $this->view('admin/layout', [
            'pendingPosts' => $this->postModel->getPendingPosts(),
            'view'         => 'posts'
        ]);
    }

    public function allPosts() {
        $status = $_GET['status'] ?? '';
        $posts = $status ? $this->postModel->getByStatus($status) : $this->postModel->getAll();
        $this->view('admin/layout', [
            'posts'  => $posts,
            'status' => $status,
            'view'   => 'all-posts'
        ]);
    }

    public function showPostDetail($id = null) {
        $postId = $id ?? (int)($_GET['id'] ?? 0);
        if (!$postId) $this->redirect('/admin/all-posts');

        $post = $this->postModel->findById($postId);
        if (!$post) $this->redirect('/admin/all-posts');

        $galleryImages = $this->postImageModel->getByPost($postId);
        require_once __DIR__ . '/../views/admin/post-detail.php';
        exit;
    }

    public function approve() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
            $this->postModel->approvePost((int)$_POST['post_id']);
            $this->redirect('/admin/posts?success=approved');
        }
    }

    public function reject() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
            $this->postModel->rejectPost((int)$_POST['post_id'], $_POST['reason']);
            $this->redirect('/admin/posts?success=rejected');
        }
    }

    /* --- 3. QUẢN LÝ BÀI VIẾT CỦA BẢN THÂN --- */
    public function myPosts() {
        $this->view('admin/layout', [
            'posts' => $this->postModel->getByUser($_SESSION['user_id']),
            'view'  => 'my-posts'
        ]);
    }

    public function createPost() {
        require_once __DIR__ . '/../models/Category.php';
        $this->view('admin/layout', [
            'categories' => (new Category())->getAll(),
            'view'       => 'create'
        ]);
    }

    public function storePost() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $coverIndex = (int)($_POST['cover_index'] ?? 0);
            $allImages = $this->handleMultipleUpload($_FILES['images'], 'posts');

            if (empty($allImages)) die("Vui lòng chọn ít nhất một tấm ảnh.");

            $mainThumbnail = $allImages[$coverIndex] ?? $allImages[0];

            try {
                $postId = $this->postModel->create(
                    $_SESSION['user_id'], (int)$_POST['category_id'], 
                    $this->sanitize($_POST['title']), $_POST['content'], 
                    $mainThumbnail, $this->sanitize($_POST['location']), $_POST['tags']
                );

                foreach ($allImages as $idx => $path) {
                    $this->postImageModel->create($postId, $path, null, $idx);
                }

                $this->redirect('/admin/my-posts?success=created');
            } catch (Exception $e) { die("Lỗi: " . $e->getMessage()); }
        }
    }

    public function editPost($id) {
        $post = $this->postModel->findById((int)$id);
        if (!$post || $post['user_id'] != $_SESSION['user_id']) $this->redirect('/admin/my-posts');

        require_once __DIR__ . '/../models/Category.php';
        $this->view('admin/layout', [
            'post'       => $post,
            'categories' => (new Category())->getAll(),
            'galleryImages' => $this->postImageModel->getByPost((int)$id),
            'view'       => 'edit'
        ]);
    }

    public function updatePost($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$id;
            $post = $this->postModel->findById($id);

            if (isset($_POST['delete_images'])) {
                foreach ($_POST['delete_images'] as $imgId) {
                    $imgData = $this->postImageModel->findById($imgId);
                    if ($imgData) {
                        $filePath = __DIR__ . '/../../public' . $imgData['image_path'];
                        if (file_exists($filePath)) unlink($filePath);
                        $this->postImageModel->deleteById($imgId);
                    }
                }
            }

            $newUploadedPaths = [];
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $newUploadedPaths = $this->handleMultipleUpload($_FILES['images'], 'posts');
                foreach ($newUploadedPaths as $path) {
                    $this->postImageModel->create($id, $path);
                }
            }

            $coverSelection = $_POST['cover_selection'] ?? '';
            $finalCoverPath = $post['image'];

            if (strpos($coverSelection, 'old:') === 0) {
                $finalCoverPath = str_replace('old:', '', $coverSelection);
            } elseif (strpos($coverSelection, 'new:') === 0) {
                $index = (int)str_replace('new:', '', $coverSelection);
                if (isset($newUploadedPaths[$index])) $finalCoverPath = $newUploadedPaths[$index];
            }

            $this->postModel->update($id, $this->sanitize($_POST['title']), $_POST['content'], (int)$_POST['category_id'], $finalCoverPath, $this->sanitize($_POST['location']));
            $this->redirect('/admin/my-posts?success=updated');
        }
    }

    public function deletePost($id) {
        $this->postModel->delete((int)$id);
        $this->postImageModel->deleteByPost((int)$id);
        $this->redirect('/admin/my-posts?success=deleted');
    }

    /* --- 4. QUẢN LÝ BÌNH LUẬN & MÃ PIN --- */
    public function comments() {
        $this->view('admin/layout', [
            'comments' => $this->commentModel->getPendingComments(),
            'view'     => 'comments'
        ]);
    }

   

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $admin = $this->userModel->findAdminByUsername($username);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user_id']  = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['email']    = $admin['email'];
            $_SESSION['avatar']   = $admin['avatar'];
            $_SESSION['role']     = 'admin';
            $this->redirect('/admin/verify-pin');
        } else {
            $this->view('admin/login', ['error' => 'Sai tài khoản hoặc mật khẩu']);
        }
    }
    
   
  /* --- 5. QUẢN LÝ NGƯỜI DÙNG --- */
   public function users() {
    $search = $_GET['search'] ?? ''; // Lấy từ khóa từ ô tìm kiếm
    $users = $this->userModel->getAllUsers($search);
    $this->view('admin/layout', [
        'users' => $users,
        'search' => $search,
        'view' => 'users'
    ]);
}

// Tên hàm phải khớp với tên gọi ở index.php
public function banUser($id) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $days = (int)$_POST['ban_days'];
        // Nếu không có lý do gửi lên thì lấy mặc định
        $reason = $_POST['ban_reason'] ?? 'Vi phạm quy định cộng đồng';
        
        $this->userModel->updateBanStatus((int)$id, $days, $reason);
        $this->redirect('/admin/users');
    }
}
    /* --- 6. QUẢN LÝ ĐỊA DANH --- */
    public function locations() {
        // Gọi hàm thống kê từ Post Model
        $locations = $this->postModel->getLocationStats();
        
        $this->view('admin/layout', [
            'locations' => $locations,
            'view'      => 'locations'
        ]);
    }

    // 1. Trang danh sách báo cáo vi phạm
public function reports() {
     $reportModel = new Report(); 
    $sql = "SELECT r.*, 
                   u_reporter.username as reporter_name, 
                   cp.content as post_content,
                   u_author.username as author_name,
                   u_author.id as author_id,
                   u_author.warning_count as author_warnings
            FROM reports r
            JOIN users u_reporter ON r.user_id = u_reporter.id
            JOIN community_posts cp ON r.post_id = cp.id
            JOIN users u_author ON cp.user_id = u_author.id
            WHERE r.status = 'pending'
            ORDER BY r.created_at DESC";
            
    $reports = $reportModel->getPendingReports(); 
    
    $this->view('admin/layout', [
        'reports' => $reports, 
        'view' => 'reports'
    ]);
}

// 2. Xử lý Xóa bài và Cảnh cáo tác giả
public function handleReport($reportId, $action) {
    // Khởi tạo Model để lấy kết nối database
    $reportModel = new Report(); 
    $db = $reportModel->getDb(); // Giả sử Model có hàm getDb(), nếu không thì dùng $reportModel->db

    // 1. Lấy thông tin báo cáo
    $stmt = $db->prepare("SELECT * FROM reports WHERE id = ?");
    $stmt->execute([(int)$reportId]);
    $data = $stmt->fetch();

    if (!$data) {
        $this->redirect('/admin/reports?error=not_found');
        return;
    }

    if ($action === 'delete') {
        // 2. Tìm tác giả bài viết từ bảng community_posts
        $stmtPost = $db->prepare("SELECT user_id FROM community_posts WHERE id = ?");
        $stmtPost->execute([$data['post_id']]);
        $authorId = $stmtPost->fetchColumn();

        if ($authorId) {
            // 3. Cảnh cáo tác giả (Tự động khóa nếu đủ 3 lần)
            $userModel = new User();
            $userModel->warnUser($authorId);

            // 4. Xóa bài viết vi phạm
            $stmtDelPost = $db->prepare("DELETE FROM community_posts WHERE id = ?");
            $stmtDelPost->execute([$data['post_id']]);
        }
        
        // 5. Đánh dấu báo cáo đã xử lý (processed)
        $stmtUpdateRep = $db->prepare("UPDATE reports SET status = 'processed' WHERE id = ?");
        $stmtUpdateRep->execute([(int)$reportId]);
        
        $this->redirect('/admin/reports?success=deleted');
    } else {
        // Nếu chọn bỏ qua (ignored)
        $stmtIgnore = $db->prepare("UPDATE reports SET status = 'ignored' WHERE id = ?");
        $stmtIgnore->execute([(int)$reportId]);
        $this->redirect('/admin/reports?success=ignored');
    }
}
public function userStatus($id) {
        $user = $this->userModel->findById((int)$id);
        if ($user) {
            $newStatus = ($user['status'] === 'active') ? 'banned' : 'active';
            $this->userModel->updateStatus((int)$id, $newStatus);
        }
        $this->redirect('/admin/users?success=status_updated');
    }
    public function showLogin() {
        // Nếu đã đăng nhập Admin và đã xác minh mã PIN rồi thì vào thẳng Dashboard
        if ($this->isLoggedIn() && $_SESSION['role'] === 'admin' && isset($_SESSION['pin_verified'])) {
            $this->redirect('/admin/dashboard');
        }
        
        // Gọi file view login của admin (trang có hình cá voi bơi)
        require_once __DIR__ . '/../views/admin/login.php';
    }
    // Trong file controllers/AdminController.php

public function logout() {
    // 1. Xóa trạng thái đã xác minh mã PIN (để người sau vào phải nhập lại)
    if (isset($_SESSION['pin_verified'])) {
        unset($_SESSION['pin_verified']);
    }

    // 2. Xóa toàn bộ thông tin đăng nhập trong phiên làm việc này
    session_unset();
    session_destroy();

    // 3. ĐIỀU HƯỚNG QUAY LẠI ĐÚNG TRANG LOGIN CỦA ADMIN (Trang cá voi)
    // Thay vì về trang chủ '/', ta trỏ thẳng về '/admin/login'
    header('Location: /admin/login');
    exit;
   }
}
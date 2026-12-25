<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Nạp tất cả các Controller
require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PostController.php';
require_once __DIR__ . '/../controllers/CommentController.php';
require_once __DIR__ . '/../controllers/LikeController.php';
require_once __DIR__ . '/../controllers/ShareController.php';
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../controllers/ProfileController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// 2. Định nghĩa danh sách các đường dẫn (Router)
$routes = [
    'GET' => [
        '/'                     => ['HomeController', 'index'],
        '/about'                => ['HomeController', 'about'],
        '/login'                => ['AuthController', 'showLogin'],
        '/register'             => ['AuthController', 'showRegister'],
        '/logout'               => ['AuthController', 'logout'],
        '/posts'                => ['PostController', 'index'],
        '/posts/create'         => ['PostController', 'create'],
        '/posts/my-posts'       => ['PostController', 'myPosts'],
        '/search'               => ['PostController', 'search'],
        '/profile'              => ['ProfileController', 'index'],
        '/admin/login'          => ['AdminController', 'showLogin'],
        '/admin/dashboard'      => ['AdminController', 'dashboard'],
        '/admin/posts'          => ['AdminController', 'posts'],
        '/admin/all-posts'      => ['AdminController', 'allPosts'],
        '/admin/posts/create'   => ['AdminController', 'createPost'],
        '/admin/comments'       => ['AdminController', 'comments'],
        '/admin/logout'         => ['AdminController', 'logout'],
        '/admin/my-posts'       => ['AdminController', 'myPosts'],
        '/admin/verify-pin'     => ['AdminController', 'showVerifyPin'],
        '/admin/users'          => ['AdminController', 'users'],
        '/admin/locations'      => ['AdminController', 'locations'],
        '/admin/reports'        => ['AdminController', 'reports'],
    ],
    'POST' => [
        '/login'                => ['AuthController', 'login'],
        '/register'             => ['AuthController', 'register'],
        '/posts/store'          => ['PostController', 'store'],
        '/profile/update'       => ['ProfileController', 'update'],
        '/admin/login'          => ['AdminController', 'login'],
        '/admin/approve'        => ['AdminController', 'approve'],
        '/admin/reject'         => ['AdminController', 'reject'],
        '/admin/posts/store'    => ['AdminController', 'storePost'],
        '/admin/comments/approve' => ['AdminController', 'approveComment'],
        '/admin/comments/reject'  => ['AdminController', 'rejectComment'],
        '/admin/verify-pin'     => ['AdminController', 'verifyPin'],
         '/api/likes/toggle' => ['LikeController', 'toggle'], // Tuyến đường cho nút Tim
        '/api/comments/store' => ['CommentController', 'store'],   // Tuyến đường cho Bình luận
        '/api/posts/delete' => ['PostController', 'deleteApi'],    
        '/api/comments/delete' => ['CommentController', 'delete'],
        // Tuyến đường cho Xóa bài viết
    ]
    
];
// Tìm chỗ có các dòng tương tự như này và dán thêm vào:
// 3. Xử lý các Route tĩnh (Static Routes)
if (isset($routes[$method][$uri])) {
    $handler = $routes[$method][$uri];
    $controllerName = $handler[0];
    $methodName = $handler[1];
    $controller = new $controllerName();
    $controller->$methodName();
    exit;
}


// 4. Xử lý các Route động (Dynamic Routes)
// Xem chi tiết bài viết
if (preg_match('/^\/post\/([a-zA-Z0-9\-]+)$/', $uri, $matches)) {
    (new PostController())->show($matches[1]);
    exit;
}
// Lọc theo danh mục
if (preg_match('/^\/category\/([a-zA-Z0-9\-]+)$/', $uri, $matches)) {
    (new PostController())->byCategory($matches[1]);
    exit;
}
// Admin xem chi tiết bài viết
if (preg_match('/^\/admin\/post\/(\d+)$/', $uri, $matches)) {
    (new AdminController())->showPostDetail($matches[1]);
    exit;
}
// Admin sửa bài viết
if (preg_match('/^\/admin\/post\/edit\/(\d+)$/', $uri, $matches)) {
    (new AdminController())->editPost($matches[1]);
    exit;
}
// Admin cập nhật bài viết (POST)
if ($method === 'POST' && preg_match('/^\/admin\/post\/update\/(\d+)$/', $uri, $matches)) {
    (new AdminController())->updatePost($matches[1]);
    exit;
}
// Admin xóa bài viết (POST)
if ($method === 'POST' && preg_match('/^\/admin\/post\/delete\/(\d+)$/', $uri, $matches)) {
    (new AdminController())->deletePost($matches[1]);
    exit;
}
if (preg_match('/^\/admin\/users\/status\/(\d+)$/', $uri, $matches)) {
    (new AdminController())->banUser($matches[1]);
    exit;
}

// Route xử lý Khóa người dùng (Dùng phương thức POST)
if ($method === 'POST' && preg_match('/^\/admin\/users\/ban\/(\d+)$/', $uri, $matches)) {
    (new AdminController())->banUser($matches[1]);
    exit;
}

// 5. Xử lý file tĩnh (CSS, JS, Image)
$staticFile = __DIR__ . $uri;
if (file_exists($staticFile) && is_file($staticFile)) {
    $extension = pathinfo($staticFile, PATHINFO_EXTENSION);
    $mimeTypes = [
        'css' => 'text/css', 'js' => 'application/javascript',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'svg' => 'image/svg+xml', 'webp' => 'image/webp'
    ];
    if (isset($mimeTypes[$extension])) {
        header('Content-Type: ' . $mimeTypes[$extension]);
        readfile($staticFile);
        exit;
    }
}
// Route xóa bài viết dành cho người dùng (GET)
if (preg_match('/^\/post\/([a-zA-Z0-9\-]+)\/delete$/', $uri, $matches)) {
    (new PostController())->delete($matches[1]);
    exit;
}
// Thêm Route xử lý khóa người dùng
if (preg_match('/^\/admin\/users\/ban\/(\d+)$/', $uri, $matches)) {
    $controller = new AdminController();
    $controller->banUser($matches[1]); // Gọi hàm banUser và truyền ID vào
    exit;
}
if ($uri === '/community-guidelines') {
    (new HomeController())->communityGuidelines();
    exit;
}
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Điều hướng cho Community
if ($uri === '/community') {
    require_once __DIR__ . '/../controllers/CommunityController.php';
    (new CommunityController())->index();
    exit;
}

if ($uri === '/community/store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../controllers/CommunityController.php';
    (new CommunityController())->store();
    exit;
}
// --- ROUTE CHO CỘNG ĐỒNG ---

// 1. Route cho Thả Icon (Reaction)
if ($uri === '/community/react' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../controllers/CommunityController.php';
    (new CommunityController())->react();
    exit;
}

// 2. Route cho Gửi bình luận
if ($uri === '/community/comment' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../controllers/CommunityController.php';
    (new CommunityController())->comment();
    exit;
}
if ($uri === '/community/comment/delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../controllers/CommunityController.php';
    (new CommunityController())->deleteComment();
    exit;
}

// 3. Route cho Báo cáo (Sentinel)
if ($uri === '/community/report' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../controllers/CommunityController.php';
    (new CommunityController())->report();
    exit;
}


// Route cho xóa bài viết community
if ($uri === '/community/post/delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../controllers/CommunityController.php';
    (new CommunityController())->delete();
    exit;
}

// Routes cho Báo cáo Admin
if (preg_match('/^\/admin\/reports\/(ignore|handle)\/(\d+)(\/delete)?$/', $uri, $matches)) {
    require_once __DIR__ . '/../controllers/AdminController.php';
    $reportId = (int)$matches[2];
    $action = $matches[1] === 'handle' && isset($matches[3]) ? 'delete' : 'ignore';
    (new AdminController())->handleReport($reportId, $action);
    exit;
}
if ($uri === '/admin/api/notifications') {
    (new AdminController())->getNotificationCount();
    exit;
}

// 6. Lỗi 404
http_response_code(404);
echo "<div style='text-align:center; padding:100px; font-family:sans-serif;'>
        <h1 style='font-size:100px; color:#0d9488; margin:0;'>404</h1>
        <h2>Trang bạn tìm kiếm không tồn tại</h2>
        <p><a href='/' style='color:#0d9488; text-decoration:none; font-weight:bold;'>Quay về trang chủ</a></p>
      </div>";
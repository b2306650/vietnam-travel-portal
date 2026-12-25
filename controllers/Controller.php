<?php
class Controller {
    /* --- HIỂN THỊ VIEW --- */
    protected function view($name, $data = []) {
        $data['uri'] = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $data['csrf_token'] = $this->getCsrfToken();
        $data['user'] = $this->getCurrentUser();
         if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        require_once __DIR__ . '/../models/Post.php';
        $postModel = new Post();
        // countByStatus đã có sẵn ở trang 26 trong tài liệu của bạn
        $data['pendingCount'] = $postModel->countByStatus('pending'); 
    }
        extract($data);
        
        $viewPath = __DIR__ . '/../views/' . $name . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("View không tồn tại: $name");
        }
    }

    /* --- LẤY THÔNG TIN USER HIỆN TẠI --- */
    protected function getCurrentUser() {
        return isset($_SESSION['user_id']) ? [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email'    => $_SESSION['email'] ?? '',
            'role'     => $_SESSION['role'] ?? 'user',
            'avatar'   => $_SESSION['avatar'] ?? '/assets/images/default-avatar.png'
        ] : null;
    }

    /* --- KIỂM TRA TRẠNG THÁI ĐĂNG NHẬP --- */
    protected function isLoggedIn() { 
        return isset($_SESSION['user_id']); 
    }

    /* --- KIỂM TRA QUYỀN ADMIN --- */
    protected function isAdmin() { 
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; 
    }

    /* --- BẮT BUỘC ĐĂNG NHẬP (Sửa lỗi Fatal Error) --- */
    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    /* --- ĐIỀU HƯỚNG TRANG --- */
    protected function redirect($url) { 
        header("Location: $url"); 
        exit; 
    }

protected function json($data, $statusCode = 200) {
    if (ob_get_level()) ob_end_clean(); // Xóa bộ đệm
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit; // Dừng tại đây để không nạp thêm HTML rác
}
    /* --- BẢO MẬT CSRF --- */
    protected function getCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function validateCsrf() {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $this->json(['error' => 'Yêu cầu không hợp lệ (CSRF)'], 403);
        }
    }

    protected function validateCsrfForForm() {
        $token = $_POST['csrf_token'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    /* --- LÀM SẠCH DỮ LIỆU ĐẦU VÀO --- */
    protected function sanitize($input) {
    // Sửa lỗi: Kiểm tra nếu input là null thì trả về chuỗi rỗng trước khi trim
    if ($input === null) return '';
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
} // <--- DẤU ĐÓNG CLASS PHẢI NẰM Ở CUỐI CÙNG FILE
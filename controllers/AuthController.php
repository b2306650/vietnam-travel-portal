<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function showLogin() {
        if ($this->isLoggedIn()) $this->redirect('/');
        $this->view('auth/login', ['pageTitle' => 'Đăng Nhập']);
    }
    
    public function showRegister() {
        if ($this->isLoggedIn()) $this->redirect('/');
        $this->view('auth/register', ['pageTitle' => 'Đăng Ký Thành Viên']);
    }
    
   public function login() {
    if (!$this->validateCsrfForForm()) {
        $this->view('auth/login', ['error' => 'Yêu cầu không hợp lệ', 'pageTitle' => 'Đăng Nhập']);
        return;
    }
    
    $email = $this->sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $this->view('auth/login', ['error' => 'Vui lòng điền đầy đủ thông tin', 'pageTitle' => 'Đăng Nhập']);
        return;
    }
    
    $user = $this->userModel->verifyPassword($email, $password);

    if ($user) {
        // --- BẮT ĐẦU KIỂM TRA TRẠNG THÁI KHÓA ---
        if ($user['status'] === 'banned') {
            
            // 1. Kiểm tra xem đã đến lúc tự động mở khóa chưa (nếu khóa có thời hạn)
            if (!empty($user['banned_until'])) {
                $bannedTime = strtotime($user['banned_until']);
                if ($bannedTime < time()) {
                    // Đã quá thời hạn khóa -> Tự động cập nhật lại DB thành active
                    $this->userModel->updateBanStatus($user['id'], 0); 
                    // Gán lại trạng thái trong biến $user để cho phép login tiếp
                    $user['status'] = 'active';
                }
            }

            // 2. Nếu sau khi kiểm tra vẫn là 'banned' thì chặn lại
           if ($user['status'] === 'banned') {
    // 1. Xác định ngày mở khóa
    $unbanDate = !empty($user['banned_until']) 
                 ? date('d/m/Y H:i', strtotime($user['banned_until'])) 
                 : 'Vĩnh viễn';

    // 2. Tạo chuỗi thông báo (CHÚ Ý: Phải có đủ 3 dòng này)
    $error_msg = "<b>Tài khoản của bạn đã bị khóa!</b><br>";
    
    // Dòng này là dòng hiển thị Lý do có gắn Link
    $error_msg .= "Lý do: <a href='/community-guidelines' target='_blank' style='color:#f43f5e; text-decoration:underline; font-weight:bold;'>Vi phạm quy định cộng đồng</a><br>";
    
    $error_msg .= "Ngày mở khóa: <span style='color:#0d9488'>$unbanDate</span>";

    // 3. Truyền sang View
    $this->view('auth/login', ['error' => $error_msg, 'pageTitle' => 'Tài khoản bị khóa']);
    return;
}
        }
        // --- KẾT THÚC KIỂM TRA KHÓA ---

        // Nếu không bị khóa (hoặc đã tự động mở khóa), tiến hành tạo Session
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = ($user['is_admin'] == true || $user['role'] === 'admin') ? 'admin' : 'user';
        $_SESSION['avatar']   = $user['avatar'];

        // Chuyển hướng về trang chủ
        $this->redirect('/');
    } else {
        // Sai tài khoản hoặc mật khẩu
        $this->view('auth/login', [
            'error' => 'Thông tin đăng nhập không chính xác', 
            'pageTitle' => 'Đăng Nhập'
        ]);
    }
}
    public function register() {
        if (!$this->validateCsrfForForm()) {
            $this->view('auth/register', ['errors' => ['Yêu cầu không hợp lệ'], 'pageTitle' => 'Đăng Ký']);
            return;
        }
        
        $username = $this->sanitize($_POST['username'] ?? '');
        $email = $this->sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        if (empty($username) || empty($email) || empty($password)) $errors[] = 'Vui lòng điền đầy đủ thông tin';
        if ($password !== $confirmPassword) $errors[] = 'Mật khẩu xác nhận không khớp';
        if (strlen($password) < 6) $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ';
        if ($this->userModel->findByEmail($email)) $errors[] = 'Email này đã được sử dụng';
        if ($this->userModel->findByUsername($username)) $errors[] = 'Tên người dùng đã tồn tại';
        
        if (!empty($errors)) {
            $this->view('auth/register', ['errors' => $errors, 'pageTitle' => 'Đăng Ký']);
            return;
        }
        
        try {
            // Tạo User mới trong Database
            $userId = $this->userModel->create($username, $email, $password);
            
            // Tự động đăng nhập sau khi đăng ký thành công
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['avatar'] = '/assets/images/default-avatar.png';
            $_SESSION['role'] = 'user'; // Mặc định là user

            $this->redirect('/');
        } catch (Exception $e) {
            $this->view('auth/register', ['errors' => ['Có lỗi xảy ra, vui lòng thử lại sau'], 'pageTitle' => 'Đăng Ký']);
        }
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        $this->redirect('/');
    }
}
<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function showLogin() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        $this->view('auth/login', [
            'user' => null,
            'pageTitle' => 'Đăng Nhập'
        ]);
    }
    
    public function showRegister() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        $this->view('auth/register', [
            'user' => null,
            'pageTitle' => 'Đăng Ký'
        ]);
    }
    
    public function login() {
        if (!$this->validateCsrfForForm()) {
            $this->view('auth/login', [
                'error' => 'Yêu cầu không hợp lệ, vui lòng thử lại',
                'user' => null,
                'pageTitle' => 'Đăng Nhập'
            ]);
            return;
        }
        
        $email = $this->sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $this->view('auth/login', [
                'error' => 'Vui lòng điền đầy đủ thông tin',
                'user' => null,
                'pageTitle' => 'Đăng Nhập'
            ]);
            return;
        }
        
        $user = $this->userModel->verifyPassword($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['avatar'] = $user['avatar'];
            $this->redirect('/');
        } else {
            $this->view('auth/login', [
                'error' => 'Email hoặc mật khẩu không đúng',
                'user' => null,
                'pageTitle' => 'Đăng Nhập'
            ]);
        }
    }
    
    public function register() {
        if (!$this->validateCsrfForForm()) {
            $this->view('auth/register', [
                'errors' => ['Yêu cầu không hợp lệ, vui lòng thử lại'],
                'user' => null,
                'pageTitle' => 'Đăng Ký'
            ]);
            return;
        }
        
        $username = $this->sanitize($_POST['username'] ?? '');
        $email = $this->sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        if (empty($username) || empty($email) || empty($password)) {
            $errors[] = 'Vui lòng điền đầy đủ thông tin';
        }
        
        if ($password !== $confirmPassword) {
            $errors[] = 'Mật khẩu xác nhận không khớp';
        }
        
        if (strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ';
        }
        
        if ($this->userModel->findByEmail($email)) {
            $errors[] = 'Email đã được sử dụng';
        }
        
        if ($this->userModel->findByUsername($username)) {
            $errors[] = 'Tên người dùng đã tồn tại';
        }
        
        if (!empty($errors)) {
            $this->view('auth/register', [
                'errors' => $errors,
                'user' => null,
                'pageTitle' => 'Đăng Ký'
            ]);
            return;
        }
        
        try {
            $userId = $this->userModel->create($username, $email, $password);
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['avatar'] = '/assets/images/default-avatar.png';
            $this->redirect('/');
        } catch (Exception $e) {
            $this->view('auth/register', [
                'errors' => ['Có lỗi xảy ra, vui lòng thử lại'],
                'user' => null,
                'pageTitle' => 'Đăng Ký'
            ]);
        }
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('/');
    }
}

<?php
session_start();

class Controller {
    protected function view($name, $data = []) {
        $data['uri'] = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $data['csrf_token'] = $this->getCsrfToken();
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $name . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("View not found: $name");
        }
    }
    
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
    
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    protected function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email'],
                'avatar' => $_SESSION['avatar'] ?? '/assets/images/default-avatar.png'
            ];
        }
        return null;
    }
    
    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }
    
    protected function sanitize($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    protected function getCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    protected function validateCsrf() {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $this->json(['error' => 'Invalid CSRF token'], 403);
        }
    }
    
    protected function validateCsrfForForm() {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            return false;
        }
        return true;
    }
}

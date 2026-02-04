<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PostController.php';
require_once __DIR__ . '/../controllers/CommentController.php';
require_once __DIR__ . '/../controllers/LikeController.php';
require_once __DIR__ . '/../controllers/ShareController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Router
$routes = [
    'GET' => [
        '/' => ['HomeController', 'index'],
        '/about' => ['HomeController', 'about'],
        '/login' => ['AuthController', 'showLogin'],
        '/register' => ['AuthController', 'showRegister'],
        '/logout' => ['AuthController', 'logout'],
        '/posts' => ['PostController', 'index'],
        '/posts/create' => ['PostController', 'create'],
        '/posts/my-posts' => ['PostController', 'myPosts'],
        '/search' => ['PostController', 'search'],
    ],
    'POST' => [
        '/login' => ['AuthController', 'login'],
        '/register' => ['AuthController', 'register'],
        '/posts/store' => ['PostController', 'store'],
        '/api/comments' => ['CommentController', 'store'],
        '/api/comments/delete' => ['CommentController', 'delete'],
        '/api/likes/toggle' => ['LikeController', 'toggle'],
        '/api/shares/track' => ['ShareController', 'track'],
    ]
];

// Handle static routes
if (isset($routes[$method][$uri])) {
    $handler = $routes[$method][$uri];
    $controller = new $handler[0]();
    $controller->{$handler[1]}();
    exit;
}

// Handle dynamic routes
if (preg_match('/^\/post\/([a-zA-Z0-9\-]+)$/', $uri, $matches)) {
    $controller = new PostController();
    $controller->show($matches[1]);
    exit;
}

if (preg_match('/^\/post\/([a-zA-Z0-9\-]+)\/edit$/', $uri, $matches)) {
    $controller = new PostController();
    $controller->edit($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/post\/([a-zA-Z0-9\-]+)\/update$/', $uri, $matches)) {
    $controller = new PostController();
    $controller->update($matches[1]);
    exit;
}

if ($method === 'POST' && preg_match('/^\/post\/([a-zA-Z0-9\-]+)\/delete$/', $uri, $matches)) {
    $controller = new PostController();
    $controller->delete($matches[1]);
    exit;
}

if (preg_match('/^\/category\/([a-zA-Z0-9\-]+)$/', $uri, $matches)) {
    $controller = new PostController();
    $controller->byCategory($matches[1]);
    exit;
}

// Serve static files
$staticFile = __DIR__ . $uri;
if (file_exists($staticFile) && is_file($staticFile)) {
    $extension = pathinfo($staticFile, PATHINFO_EXTENSION);
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
    ];
    
    if (isset($mimeTypes[$extension])) {
        header('Content-Type: ' . $mimeTypes[$extension]);
        readfile($staticFile);
        exit;
    }
}

// 404 Not Found
http_response_code(404);
echo "<h1>404 - Không tìm thấy trang</h1>";
echo "<p><a href='/'>Quay về trang chủ</a></p>";

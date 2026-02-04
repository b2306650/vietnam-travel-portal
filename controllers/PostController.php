<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Like.php';

class PostController extends Controller {
    private $postModel;
    private $categoryModel;
    private $commentModel;
    private $likeModel;
    
    public function __construct() {
        $this->postModel = new Post();
        $this->categoryModel = new Category();
        $this->commentModel = new Comment();
        $this->likeModel = new Like();
    }
    
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;
        
        $posts = $this->postModel->getAllWithDetails($limit, $offset);
        $totalPosts = $this->postModel->count();
        $totalPages = ceil($totalPosts / $limit);
        
        $this->view('posts/index', [
            'posts' => $posts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'user' => $this->getCurrentUser(),
            'pageTitle' => 'Tất Cả Bài Viết'
        ]);
    }
    
    public function show($slug) {
        $post = $this->postModel->findBySlug($slug);
        
        if (!$post) {
            $this->redirect('/posts');
            return;
        }
        
        $this->postModel->incrementViews($post['id']);
        $comments = $this->commentModel->getByPost($post['id']);
        
        $userLiked = false;
        if ($this->isLoggedIn()) {
            $userLiked = $this->likeModel->hasUserLiked($post['id'], $_SESSION['user_id']);
        }
        
        $this->view('posts/show', [
            'post' => $post,
            'comments' => $comments,
            'userLiked' => $userLiked,
            'user' => $this->getCurrentUser(),
            'pageTitle' => $post['title']
        ]);
    }
    
    public function create() {
        $this->requireLogin();
        $categories = $this->categoryModel->findAll('name', 'ASC');
        
        $this->view('posts/create', [
            'categories' => $categories,
            'user' => $this->getCurrentUser(),
            'pageTitle' => 'Tạo Bài Viết Mới'
        ]);
    }
    
    public function store() {
        $this->requireLogin();
        
        if (!$this->validateCsrfForForm()) {
            $this->redirect('/posts/create');
            return;
        }
        
        $title = $this->sanitize($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $location = $this->sanitize($_POST['location'] ?? '');
        
        if (empty($title) || empty($content)) {
            $categories = $this->categoryModel->findAll('name', 'ASC');
            $this->view('posts/create', [
                'error' => 'Vui lòng điền đầy đủ tiêu đề và nội dung',
                'categories' => $categories,
                'user' => $this->getCurrentUser(),
                'pageTitle' => 'Tạo Bài Viết Mới'
            ]);
            return;
        }
        
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->uploadImage($_FILES['image']);
        }
        
        try {
            $postId = $this->postModel->create(
                $_SESSION['user_id'],
                $categoryId ?: null,
                $title,
                $content,
                $imagePath,
                $location ?: null
            );
            
            $post = $this->postModel->findById($postId);
            $this->redirect('/post/' . $post['slug']);
        } catch (Exception $e) {
            $categories = $this->categoryModel->findAll('name', 'ASC');
            $this->view('posts/create', [
                'error' => 'Có lỗi xảy ra, vui lòng thử lại',
                'categories' => $categories,
                'user' => $this->getCurrentUser(),
                'pageTitle' => 'Tạo Bài Viết Mới'
            ]);
        }
    }
    
    public function edit($slug) {
        $this->requireLogin();
        
        $post = $this->postModel->findBySlug($slug);
        
        if (!$post || $post['user_id'] != $_SESSION['user_id']) {
            $this->redirect('/posts');
            return;
        }
        
        $categories = $this->categoryModel->findAll('name', 'ASC');
        
        $this->view('posts/edit', [
            'post' => $post,
            'categories' => $categories,
            'user' => $this->getCurrentUser(),
            'pageTitle' => 'Chỉnh Sửa Bài Viết'
        ]);
    }
    
    public function update($slug) {
        $this->requireLogin();
        
        if (!$this->validateCsrfForForm()) {
            $this->redirect('/post/' . $slug . '/edit');
            return;
        }
        
        $post = $this->postModel->findBySlug($slug);
        
        if (!$post || $post['user_id'] != $_SESSION['user_id']) {
            $this->redirect('/posts');
            return;
        }
        
        $title = $this->sanitize($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $location = $this->sanitize($_POST['location'] ?? '');
        
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->uploadImage($_FILES['image']);
        }
        
        $this->postModel->update($post['id'], $title, $content, $categoryId ?: null, $imagePath, $location ?: null);
        $this->redirect('/post/' . $slug);
    }
    
    public function delete($slug) {
        $this->requireLogin();
        
        if (!$this->validateCsrfForForm()) {
            $this->redirect('/post/' . $slug);
            return;
        }
        
        $post = $this->postModel->findBySlug($slug);
        
        if ($post && $post['user_id'] == $_SESSION['user_id']) {
            $this->postModel->delete($post['id']);
        }
        
        $this->redirect('/posts');
    }
    
    public function byCategory($categorySlug) {
        $category = $this->categoryModel->findBySlug($categorySlug);
        
        if (!$category) {
            $this->redirect('/posts');
            return;
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;
        
        $posts = $this->postModel->getByCategory($categorySlug, $limit, $offset);
        
        $this->view('posts/category', [
            'posts' => $posts,
            'category' => $category,
            'currentPage' => $page,
            'user' => $this->getCurrentUser(),
            'pageTitle' => $category['name']
        ]);
    }
    
    public function search() {
        $keyword = $this->sanitize($_GET['q'] ?? '');
        $posts = [];
        
        if (!empty($keyword)) {
            $posts = $this->postModel->search($keyword, 20);
        }
        
        $this->view('posts/search', [
            'posts' => $posts,
            'keyword' => $keyword,
            'user' => $this->getCurrentUser(),
            'pageTitle' => 'Tìm kiếm: ' . $keyword
        ]);
    }
    
    public function myPosts() {
        $this->requireLogin();
        
        $posts = $this->postModel->getByUser($_SESSION['user_id']);
        
        $this->view('posts/my-posts', [
            'posts' => $posts,
            'user' => $this->getCurrentUser(),
            'pageTitle' => 'Bài Viết Của Tôi'
        ]);
    }
    
    private function uploadImage($file) {
        $uploadDir = __DIR__ . '/../public/uploads/';
        
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $uploadPath = $uploadDir . $filename;
        
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array(strtolower($extension), $allowedTypes)) {
            return null;
        }
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return '/uploads/' . $filename;
        }
        
        return null;
    }
}

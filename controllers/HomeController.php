<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Category.php';

class HomeController extends Controller {
    private $postModel;
    private $categoryModel;
    
    public function __construct() {
        $this->postModel = new Post();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        $posts = $this->postModel->getAllWithDetails(12);
        $categories = $this->categoryModel->getAllWithPostCount();
        $popularPosts = $this->postModel->getPopular(5);
        
        $this->view('home', [
            'posts' => $posts,
            'categories' => $categories,
            'popularPosts' => $popularPosts,
            'user' => $this->getCurrentUser(),
            'pageTitle' => 'Khám Phá Du Lịch Việt Nam'
        ]);
    }
    
    public function about() {
        $this->view('about', [
            'user' => $this->getCurrentUser(),
            'pageTitle' => 'Về Chúng Tôi'
        ]);
    }
}

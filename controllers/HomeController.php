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
        // 1. Lấy danh sách bài viết mới nhất (Dùng cho phần khám phá nếu còn hiển thị)
        $posts = $this->postModel->getAllWithDetails(6); 

        // 2. Lấy danh mục kèm số bài viết để hiện ở phần "Khám phá theo vùng miền"
        $categories = $this->categoryModel->getAllWithPostCount();

        // 3. Lấy Top bài viết nhiều lượt xem/thích nhất cho thanh sidebar "Yêu thích nhất"
        $popularPosts = $this->postModel->getPopular(5);

        // 4. Lấy các bài viết được đánh dấu Featured hoặc bài của Admin cho phần "Vẻ đẹp Việt Nam"
        $featuredPosts = $this->postModel->getFeaturedPosts(6);

        // Truyền dữ liệu sang View 'home'
        $this->view('home', [
            'posts'         => $posts,
            'categories'    => $categories,
            'popularPosts'  => $popularPosts,
            'featuredPosts' => $featuredPosts,
            'user'          => $this->getCurrentUser(),
            'pageTitle'     => 'Vietnam Travel - Hành trình khám phá chữ S'
        ]);
    }

    public function about() {
        // Trang giới thiệu đã nâng cấp giao diện 'about'
        $this->view('about', [
            'user'      => $this->getCurrentUser(),
            'pageTitle' => 'Về Chúng Tôi - Câu chuyện Vietnam Travel'
        ]);
    }
    public function communityGuidelines() {
    $this->view('community-guidelines', ['pageTitle' => 'Quy định cộng đồng']);
}
}
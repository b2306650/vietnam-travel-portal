<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Like.php';
require_once __DIR__ . '/../models/PostImage.php';
require_once __DIR__ . '/../helpers/UploadTrait.php';

class PostController extends Controller {
    use UploadTrait;

    private $postModel;
    private $categoryModel;
    private $commentModel;
    private $likeModel;
    private $postImageModel;
    
    public function __construct() {
        $this->postModel = new Post();
        $this->categoryModel = new Category();
        $this->commentModel = new Comment();
        $this->likeModel = new Like();
        $this->postImageModel = new PostImage();
    }
    
    /* --- 1. DANH SÁCH BÀI VIẾT (6 BÀI/TRANG + SẮP XẾP) --- */
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $sort = $_GET['sort'] ?? 'newest';
        $limit = 6;
        $offset = ($page - 1) * $limit;
        
        $posts = $this->postModel->getAllWithDetails($limit, $offset, $sort);
        $totalPosts = $this->postModel->countApproved();
        $totalPages = ceil($totalPosts / $limit);

        $this->view('posts/index', [
            'posts' => $posts,
            'categories' => $this->categoryModel->getAll(),
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'currentSort' => $sort,
            'pageTitle' => 'Hành trình khám phá'
        ]);
    }
    
    /* --- 2. CHI TIẾT BÀI VIẾT --- */
    public function show($slug) {
        $post = $this->postModel->findBySlug($slug);
        if (!$post) $this->redirect('/posts');
        
        $this->postModel->incrementViews($post['id']);
        
        $this->view('posts/show', [
            'post' => $post,
            'comments' => $this->commentModel->getByPost($post['id']),
            'galleryImages' => $this->postImageModel->getByPost($post['id']),
            'userLiked' => $this->isLoggedIn() ? $this->likeModel->hasUserLiked($post['id'], $_SESSION['user_id']) : false,
            'pageTitle' => $post['title']
        ]);
    }
    
    /* --- 3. TẠO BÀI VIẾT MỚI (TRANG ĐỘC LẬP) --- */
    public function create() {
        $this->requireLogin();
        $categories = $this->categoryModel->getAll();
        
        // Gọi trực tiếp file view vì đây là trang độc lập (đã có html, head riêng)
        require_once __DIR__ . '/../views/posts/create.php';
    }
    
   public function store() {
    $this->requireLogin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Lấy ID người dùng đang đăng nhập
        $userId = $_SESSION['user_id']; 
        
        $allImages = $this->handleMultipleUpload($_FILES['images'], 'posts');
        if (empty($allImages)) $this->redirect('/posts/create?error=no_image');

        $coverIndex = (int)($_POST['cover_index'] ?? 0);
        $mainThumbnail = $allImages[$coverIndex] ?? $allImages[0];

        // LƯU BÀI VIẾT
        $postId = $this->postModel->create(
            $userId, 
            (int)$_POST['category_id'], 
            $this->sanitize($_POST['title']), 
            $_POST['content'], 
            $mainThumbnail, 
            $this->sanitize($_POST['location']), 
            $_POST['tags'] ?? ''
        );

        // Lưu ảnh phụ
        foreach ($allImages as $idx => $path) {
            $this->postImageModel->create($postId, $path, null, $idx);
        }

        $this->redirect('/profile?success=posted');
    }
}
    
    /* --- 4. CHỈNH SỬA (CHẶN NẾU ĐÃ DUYỆT) --- */
    public function edit($slug) {
        $this->requireLogin();
        $post = $this->postModel->findBySlug($slug);
        
        // KIỂM TRA QUYỀN: Không cho sửa nếu đã duyệt (Approved)
        if (!$post || $post['user_id'] != $_SESSION['user_id'] || $post['status'] === 'approved') {
            $this->redirect('/profile?error=locked');
            return;
        }
        
        $this->view('posts/edit', [
            'post' => $post,
            'categories' => $this->categoryModel->getAll(),
            'pageTitle' => 'Chỉnh sửa bài viết'
        ]);
    }
    
    public function update($slug) {
        $this->requireLogin();
        $post = $this->postModel->findBySlug($slug);
        
        // Chặn cập nhật nếu đã duyệt
        if (!$post || $post['user_id'] != $_SESSION['user_id'] || $post['status'] === 'approved') {
            $this->redirect('/profile?error=locked');
            return;
        }
        
        $imagePath = isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK 
                     ? $this->handleUpload($_FILES['image'], 'posts') 
                     : $post['image'];
        
        $this->postModel->update(
            $post['id'], $this->sanitize($_POST['title']), $_POST['content'], 
            (int)$_POST['category_id'], $imagePath, $this->sanitize($_POST['location'])
        );
        $this->redirect('/profile?success=updated');
    }
    
    /* --- 5. XÓA BÀI VIẾT --- */
    public function delete($slug) {
        $this->requireLogin();
        $post = $this->postModel->findBySlug($slug);
        
        if ($post && $post['user_id'] == $_SESSION['user_id']) {
            $this->postModel->delete($post['id']);
            $this->postImageModel->deleteByPost($post['id']);
            $this->redirect('/profile?success=deleted');
        } else {
            $this->redirect('/profile?error=unauthorized');
        }
    }
    
    /* --- 6. LỌC THEO DANH MỤC --- */
    public function byCategory($categorySlug) {
        $category = $this->categoryModel->findBySlug($categorySlug);
        if (!$category) $this->redirect('/posts');

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $sort = $_GET['sort'] ?? 'newest';
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $posts = $this->postModel->getByCategory($categorySlug, $limit, $offset, $sort);
        $totalPosts = $this->postModel->countApproved($category['id']);

        $this->view('posts/index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => $this->categoryModel->getAll(),
            'currentPage' => $page,
            'totalPages' => ceil($totalPosts / $limit),
            'currentSort' => $sort,
            'pageTitle' => $category['name']
        ]);
    }
    
    /* --- 7. TÌM KIẾM --- */
    public function search() {
        $keyword = $this->sanitize($_GET['q'] ?? '');
        $posts = $keyword ? $this->postModel->search($keyword, 20) : [];
        
        $this->view('posts/search', [
            'posts' => $posts,
            'keyword' => $keyword,
            'pageTitle' => 'Kết quả cho: ' . $keyword
        ]);
    }

    public function myPosts() {
        $this->requireLogin();
        $this->view('posts/my-posts', [
            'posts' => $this->postModel->getByUser($_SESSION['user_id']),
            'pageTitle' => 'Bài viết của tôi'
        ]);
    }

    /* --- API: XÓA BÀI VIẾT (JSON) --- */
    public function deleteApi() {
        $this->requireLogin();
        $this->validateCsrf();
        
        $slug = $_POST['slug'] ?? '';
        $post = $this->postModel->findBySlug($slug);
        
        if (!$post) {
            $this->json(['success' => false, 'error' => 'Bài viết không tồn tại'], 404);
        }
        
        if ($post['user_id'] != $_SESSION['user_id']) {
            $this->json(['success' => false, 'error' => 'Bạn không có quyền xóa bài viết này'], 403);
        }
        
        try {
            $this->postModel->delete($post['id']);
            $this->postImageModel->deleteByPost($post['id']);
            $this->json(['success' => true, 'message' => 'Bài viết đã được xóa']);
        } catch (Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
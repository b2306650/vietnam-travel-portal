<?php
require_once __DIR__ . '/Model.php';

class Post extends Model {
    protected $table = 'posts';

    /* --- 1. HÀM TẠO SLUG (ĐƯỜNG DẪN) TIẾNG VIỆT --- */
    private function createSlug($str) {
        $str = trim(mb_strtolower($str));
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
        $str = preg_replace('/([\s]+)/', '-', $str);
        return $str . '-' . substr(uniqid(), -5);
    }

    /* --- 2. HÀM TẠO BÀI VIẾT MỚI (CHỈ KHAI BÁO 1 LẦN) --- */
   public function create($userId, $catId, $title, $content, $img, $loc, $tags = '') {
    $slug = $this->createSlug($title);
    
    // Kiểm tra quyền: dùng cả is_admin và role cho chắc chắn
    $stmtRole = $this->db->prepare("SELECT is_admin, role FROM users WHERE id = ?");
    $stmtRole->execute([$userId]);
    $u = $stmtRole->fetch();
    
    // Nếu là admin thì duyệt luôn, nếu không thì để 'pending' (viết thường)
    $status = ($u && ($u['is_admin'] == true || $u['role'] === 'admin')) ? 'approved' : 'pending';

    $stmt = $this->db->prepare("
        INSERT INTO posts (user_id, category_id, title, slug, content, image, location, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?) RETURNING id
    ");
    $stmt->execute([$userId, $catId, $title, $slug, $content, $img, $loc, $status]);
    $postId = $stmt->fetch()['id'];

    if ($tags) $this->addTagsByName($postId, $tags);
    return $postId;
}
    

    /* --- 3. CÁC HÀM LẤY DỮ LIỆU (READ) --- */
    // Trong models/Post.php

public function getAllWithDetails($limit = 6, $offset = 0, $sort = 'newest') {
    // Xử lý câu lệnh sắp xếp dựa trên lựa chọn
    $orderBy = match($sort) {
        'oldest'  => 'p.created_at ASC',
        'popular' => 'p.views DESC',
        'liked'   => 'like_count DESC',
        default   => 'p.created_at DESC', // mặc định là newest
    };

    $stmt = $this->db->prepare("
        SELECT p.*, u.username, u.avatar, c.name as category_name, c.slug as category_slug,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status = 'approved') as comment_count
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'approved'
        ORDER BY $orderBy
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
    /* --- HÀM TÌM KIẾM BÀI VIẾT (Sửa lỗi gạch đỏ) --- */
    public function search($keyword, $limit = 20, $offset = 0) {
    $searchTerm = '%' . $keyword . '%';
    $stmt = $this->db->prepare("
        SELECT p.*, u.username, u.avatar, c.name as category_name,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status = 'approved') as comment_count
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE (p.title ILIKE :term OR p.content ILIKE :term OR p.location ILIKE :term)
        AND p.status = 'approved'
        ORDER BY p.created_at DESC
        LIMIT :limit OFFSET :offset
    ");
    
    $stmt->bindValue(':term', $searchTerm, PDO::PARAM_STR);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    
    $stmt->execute();
    return $stmt->fetchAll();
}
// Trong file models/Post.php, tìm và sửa hàm findBySlug:

public function findBySlug($slug) {
    $stmt = $this->db->prepare("
        SELECT p.*, 
               p.id AS real_post_id, -- ĐẶT TÊN RIÊNG CHO ID BÀI VIẾT Ở ĐÂY
               u.username, u.avatar, 
               c.name as category_name, c.slug as category_slug,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status = 'approved') as comment_count
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.slug = ?
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

    public function getByUser($userId) {
    $stmt = $this->db->prepare("
        SELECT p.*, c.name as category_name,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status = 'approved') as comment_count
        FROM posts p 
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.user_id = ? 
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
    public function getPopular($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count
            FROM posts p LEFT JOIN users u ON p.user_id = u.id 
            WHERE p.status = 'approved' ORDER BY p.views DESC LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    /* --- 4. HÀM QUẢN TRỊ (ADMIN) --- */
    public function getPendingPosts() {
    // Chuyển từ JOIN sang LEFT JOIN để chắc chắn bài viết luôn hiện ra
    return $this->db->query("
        SELECT p.*, u.username, u.avatar
        FROM posts p 
        LEFT JOIN users u ON p.user_id = u.id 
        WHERE p.status = 'pending' 
        ORDER BY p.created_at DESC
    ")->fetchAll();
}

    public function approvePost($id) {
        return $this->db->prepare("UPDATE posts SET status = 'approved' WHERE id = ?")->execute([$id]);
    }

    public function rejectPost($id, $reason) {
        return $this->db->prepare("UPDATE posts SET status = 'rejected', reject_reason = ? WHERE id = ?")->execute([$reason, $id]);
    }

    /* --- 5. THỐNG KÊ (STATS) --- */
    /**
 * Đếm tổng số bài viết đã duyệt (Có thể lọc theo categoryId)
 */
/**
 * Hàm đếm bài viết linh hoạt (Sửa lỗi mất phân trang)
 */
public function countApproved($categoryId = null) {
    if ($categoryId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE status = 'approved' AND category_id = ?");
        $stmt->execute([$categoryId]);
    } else {
        $stmt = $this->db->query("SELECT COUNT(*) FROM posts WHERE status = 'approved'");
    }
    return (int)$stmt->fetchColumn();
}

    public function countByStatus($status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetchColumn();
    }

    public function getTotalPageViews() {
        return $this->db->query("SELECT SUM(views) FROM posts")->fetchColumn() ?? 0;
    }

    public function getMonthlyStats() {
        $stmt = $this->db->query("SELECT EXTRACT(MONTH FROM created_at) as m, COUNT(*) as c FROM posts WHERE EXTRACT(YEAR FROM created_at) = EXTRACT(YEAR FROM CURRENT_DATE) GROUP BY m");
        $data = array_fill(0, 12, 0);
        while($row = $stmt->fetch()) { $data[(int)$row['m'] - 1] = (int)$row['c']; }
        return $data;
    }

    /* --- 6. TIỆN ÍCH --- */
    public function addTagsByName($postId, $tagString) {
        $tags = array_filter(array_map('trim', explode(',', $tagString)));
        foreach ($tags as $name) {
            $stmt = $this->db->prepare("SELECT id FROM tags WHERE name = ?");
            $stmt->execute([$name]);
            $tag = $stmt->fetch();
            $tagId = $tag ? $tag['id'] : null;
            if (!$tagId) {
                $stmt = $this->db->prepare("INSERT INTO tags (name) VALUES (?) RETURNING id");
                $stmt->execute([$name]);
                $tagId = $stmt->fetch()['id'];
            }
            $stmt = $this->db->prepare("INSERT INTO post_tag (post_id, tag_id) VALUES (?, ?) ON CONFLICT DO NOTHING");
            $stmt->execute([$postId, $tagId]);
        }
    }

    public function incrementViews($id) {
        return $this->db->prepare("UPDATE posts SET views = COALESCE(views, 0) + 1 WHERE id = ?")->execute([$id]);
    }
    /* --- LẤY TẤT CẢ BÀI VIẾT (DÙNG CHO ADMIN) --- */
    public function getAll() {
        $stmt = $this->db->query("
            SELECT p.*, u.username,u.avatar, c.name as category_name 
            FROM posts p 
            LEFT JOIN users u ON p.user_id = u.id 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    /* --- LẤY BÀI VIẾT THEO TRẠNG THÁI (DÙNG CHO BỘ LỌC ADMIN) --- */
    public function getByStatus($status) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, c.name as category_name 
            FROM posts p 
            LEFT JOIN users u ON p.user_id = u.id 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = ? 
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }

    /* --- TÌM BÀI VIẾT THEO ID (DÙNG CHO TRANG CHI TIẾT ADMIN) --- */
    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar, c.name as category_name 
            FROM posts p 
            LEFT JOIN users u ON p.user_id = u.id 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    /* --- LẤY BÀI VIẾT NỔI BẬT (DÙNG CHO TRANG CHỦ) --- */
    public function getFeaturedPosts($limit = 4) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar, c.name as category_name
            FROM posts p 
            LEFT JOIN users u ON p.user_id = u.id 
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'approved' 
            AND (p.is_featured = true OR u.is_admin = true) -- Lấy bài được tick nổi bật hoặc bài của Admin
            ORDER BY p.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    // Thêm vào class Post trong models/Post.php

public function countByUser($userId) {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ?");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}

public function totalLikesReceived($userId) {
    $stmt = $this->db->prepare("
        SELECT COUNT(l.id) 
        FROM likes l 
        JOIN posts p ON l.post_id = p.id 
        WHERE p.user_id = ?
    ");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}
/* --- LẤY BÀI VIẾT THEO DANH MỤC (Sửa lỗi Fatal Error) --- */
    public function getByCategory($categorySlug, $limit = 12, $offset = 0) {
    $stmt = $this->db->prepare("
        SELECT p.*, u.username, u.avatar, c.name as category_name, c.slug as category_slug,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status = 'approved') as comment_count
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE c.slug = :slug AND p.status = 'approved'
        ORDER BY p.created_at DESC
        LIMIT :limit OFFSET :offset
    ");
    
    // Gán giá trị bằng tên (Named bind)
    $stmt->bindValue(':slug', $categorySlug, PDO::PARAM_STR);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    
    $stmt->execute();
    return $stmt->fetchAll();
}
    // Thêm vào models/Post.php
public function countByStatusAndCategory($status, $categoryId) {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE status = ? AND category_id = ?");
    $stmt->execute([$status, $categoryId]);
    return (int)$stmt->fetchColumn();
}
/* --- CẬP NHẬT BÀI VIẾT --- */
    public function update($id, $title, $content, $categoryId, $image = null, $location = null) {
        $slug = $this->createSlug($title); // Cập nhật lại slug theo tiêu đề mới
        
        $sql = "UPDATE posts SET title = ?, slug = ?, content = ?, category_id = ?, location = ?, updated_at = CURRENT_TIMESTAMP";
        $params = [$title, $slug, $content, $categoryId, $location];
        
        if ($image) {
            $sql .= ", image = ?";
            $params[] = $image;
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /* --- XÓA BÀI VIẾT --- */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function getLocationStats() {
    // Câu SQL nối bảng locations và posts dựa trên tên địa danh
    $sql = "SELECT l.*, COUNT(p.id) AS total_posts 
            FROM locations l 
            LEFT JOIN posts p ON l.name = p.location AND p.status = 'approved' 
            GROUP BY l.id, l.name, l.region
            ORDER BY total_posts DESC";
    
    // Giả sử Model của bạn có biến $this->db là kết nối PDO
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
}
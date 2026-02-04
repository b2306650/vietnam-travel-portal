<?php
require_once __DIR__ . '/Model.php';

class Post extends Model {
    protected $table = 'posts';
    
    public function create($userId, $categoryId, $title, $content, $image = null, $location = null) {
        $slug = $this->createSlug($title);
        $stmt = $this->db->prepare("INSERT INTO posts (user_id, category_id, title, slug, content, image, location) VALUES (?, ?, ?, ?, ?, ?, ?) RETURNING id");
        $stmt->execute([$userId, $categoryId, $title, $slug, $content, $image, $location]);
        return $stmt->fetch()['id'];
    }
    
    public function update($id, $title, $content, $categoryId, $image = null, $location = null) {
        $sql = "UPDATE posts SET title = ?, content = ?, category_id = ?, location = ?, updated_at = CURRENT_TIMESTAMP";
        $params = [$title, $content, $categoryId, $location];
        
        if ($image) {
            $sql .= ", image = ?";
            $params[] = $image;
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    private function createSlug($title) {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug . '-' . time();
    }
    
    public function findBySlug($slug) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar, c.name as category_name, c.slug as category_slug,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count,
                   (SELECT COUNT(*) FROM shares WHERE post_id = p.id) as share_count
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.slug = ?
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
    
    public function getAllWithDetails($limit = 10, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar, c.name as category_name, c.slug as category_slug,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function getByCategory($categorySlug, $limit = 10, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar, c.name as category_name, c.slug as category_slug,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE c.slug = ?
            ORDER BY p.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$categorySlug, $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function search($keyword, $limit = 10, $offset = 0) {
        $searchTerm = '%' . $keyword . '%';
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar, c.name as category_name, c.slug as category_slug,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.title ILIKE ? OR p.content ILIKE ? OR p.location ILIKE ?
            ORDER BY p.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function incrementViews($id) {
        $stmt = $this->db->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function getPopular($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar, c.name as category_name,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.views DESC, like_count DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    public function getByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.user_id = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}

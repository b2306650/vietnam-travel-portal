<?php
require_once __DIR__ . '/Model.php';

class Comment extends Model {
    protected $table = 'comments';
    
    public function create($postId, $userId, $content, $status = 'pending') {
    $stmt = $this->db->prepare("
        INSERT INTO comments (post_id, user_id, content, status) 
        VALUES (?, ?, ?, ?) RETURNING id
    ");
    $stmt->execute([$postId, $userId, $content, $status]);
    return $stmt->fetch()['id'];
}
    
    /* --- 2. LẤY BÌNH LUẬN THEO BÀI VIẾT (CHO NGƯỜI DÙNG XEM) --- */
    public function getByPost($postId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.username, u.avatar
            FROM comments c
            LEFT JOIN users u ON c.user_id = u.id
            WHERE c.post_id = ? AND c.status = 'approved'
            ORDER BY c.created_at ASC -- Bình luận cũ hiện trước, mới hiện sau (theo luồng hội thoại)
        ");
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }
    
    /* --- 3. NGƯỜI DÙNG TỰ XÓA BÌNH LUẬN CỦA MÌNH --- */
    public function deleteByUser($commentId, $userId) {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
        return $stmt->execute([$commentId, $userId]);
    }

    /* --- 4. ADMIN XÓA BẤT KỲ BÌNH LUẬN NÀO --- */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
    // Thêm vào file models/Comment.php

// Lấy bình luận của bài đăng cộng đồng
public function getByCommunityPost($postId) {
    $sql = "SELECT c.*, u.username, u.avatar 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.community_post_id = ? 
            ORDER BY c.created_at ASC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$postId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lưu bình luận cộng đồng
public function createCommunityComment($postId, $userId, $content, $image = null) {
    $sql = "INSERT INTO comments (community_post_id, user_id, content, comment_image, status) 
            VALUES (?, ?, ?, ?, 'approved')";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$postId, $userId, $content, $image]);
}
    /* --- 5. LẤY TẤT CẢ BÌNH LUẬN (CHO TRANG QUẢN TRỊ) --- */
    public function getAll($status = null) {
        $sql = "
            SELECT c.*, u.username, p.title AS post_title, p.slug AS post_slug
            FROM comments c
            LEFT JOIN users u ON c.user_id = u.id
            LEFT JOIN posts p ON c.post_id = p.id
        ";
        
        if ($status) {
            $sql .= " WHERE c.status = :status";
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        if ($status) {
            $stmt->bindValue(':status', $status);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPendingComments() {
        return $this->getAll('pending');
    }
    
    /* --- 6. DUYỆT / TỪ CHỐI --- */
    public function approve($id) {
        $stmt = $this->db->prepare("UPDATE comments SET status = 'approved' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function reject($id) {
        $stmt = $this->db->prepare("UPDATE comments SET status = 'rejected' WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /* --- 7. CÁC HÀM ĐẾM (DÙNG CHO DASHBOARD) --- */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM comments");
        return $stmt->fetch()['total'];
    }

    public function countByStatus($status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM comments WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetch()['total'];
    }


}
<?php
require_once __DIR__ . '/Model.php';

class Like extends Model {
    protected $table = 'likes';
    
    public function toggle($postId, $userId) {
        // Kiểm tra xem đã thích chưa
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        $exists = (int)$stmt->fetchColumn();
        
        if ($exists > 0) {
            // Nếu đã thích thì xóa (Unlike)
            $stmt = $this->db->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
            $stmt->execute([$postId, $userId]);
            return ['action' => 'unliked'];
        } else {
            // Nếu chưa thì thêm (Like)
            $stmt = $this->db->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
            $stmt->execute([$postId, $userId]);
            return ['action' => 'liked'];
        }
    }
    
  public function countByPost($postId) {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
    $stmt->execute([$postId]);
    return (int)$stmt->fetchColumn(); // Dùng fetchColumn cho an toàn
}

    public function hasUserLiked($postId, $userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
<?php
require_once __DIR__ . '/Model.php';

class Like extends Model {
    protected $table = 'likes';
    
    public function toggle($postId, $userId) {
        $existing = $this->findByPostAndUser($postId, $userId);
        
        if ($existing) {
            $stmt = $this->db->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
            $stmt->execute([$postId, $userId]);
            return ['action' => 'unliked'];
        } else {
            $stmt = $this->db->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
            $stmt->execute([$postId, $userId]);
            return ['action' => 'liked'];
        }
    }
    
    public function findByPostAndUser($postId, $userId) {
        $stmt = $this->db->prepare("SELECT * FROM likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        return $stmt->fetch();
    }
    
    public function countByPost($postId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM likes WHERE post_id = ?");
        $stmt->execute([$postId]);
        return $stmt->fetch()['count'];
    }
    
    public function hasUserLiked($postId, $userId) {
        return $this->findByPostAndUser($postId, $userId) !== false;
    }
}

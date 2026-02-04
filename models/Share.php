<?php
require_once __DIR__ . '/Model.php';

class Share extends Model {
    protected $table = 'shares';
    
    public function create($postId, $userId, $platform) {
        $stmt = $this->db->prepare("INSERT INTO shares (post_id, user_id, platform) VALUES (?, ?, ?) RETURNING id");
        $stmt->execute([$postId, $userId, $platform]);
        return $stmt->fetch()['id'];
    }
    
    public function countByPost($postId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM shares WHERE post_id = ?");
        $stmt->execute([$postId]);
        return $stmt->fetch()['count'];
    }
}

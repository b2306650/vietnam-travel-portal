<?php
require_once __DIR__ . '/Model.php';

class Comment extends Model {
    protected $table = 'comments';
    
    public function create($postId, $userId, $content) {
        $stmt = $this->db->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?) RETURNING id");
        $stmt->execute([$postId, $userId, $content]);
        return $stmt->fetch()['id'];
    }
    
    public function getByPost($postId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.username, u.avatar
            FROM comments c
            LEFT JOIN users u ON c.user_id = u.id
            WHERE c.post_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }
    
    public function deleteByUser($commentId, $userId) {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
        return $stmt->execute([$commentId, $userId]);
    }
}

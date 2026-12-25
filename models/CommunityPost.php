<?php
require_once __DIR__ . '/Model.php';

class CommunityPost extends Model {
    protected $table = 'community_posts';

      // Sửa hàm getAllWithUser trong models/CommunityPost.php
public function getAllWithUser($currentUserId = 0) {
    $sql = "SELECT cp.*, u.username, u.avatar,
            (SELECT COUNT(*) FROM comments WHERE community_post_id = cp.id) as comment_count,
            (SELECT icon_type FROM community_reactions WHERE post_id = cp.id AND user_id = ?) as user_reaction,
            -- Kiểm tra xem user hiện tại đã báo cáo bài này chưa
            (SELECT COUNT(*) FROM reports WHERE post_id = cp.id AND user_id = ?) as has_reported
            FROM community_posts cp
            JOIN users u ON cp.user_id = u.id
            ORDER BY cp.created_at DESC";
            
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$currentUserId, $currentUserId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    // Trong file models/CommunityPost.php
public function createPost($userId, $content) {
    $stmt = $this->db->prepare("INSERT INTO community_posts (user_id, content) VALUES (?, ?)");
    return $stmt->execute([$userId, $content]);
}

public function delete($postId) {
    $stmt = $this->db->prepare("DELETE FROM community_posts WHERE id = ?");
    return $stmt->execute([$postId]);
}
}
<?php
require_once __DIR__ . '/Model.php';

class CommunityReaction extends Model {
    protected $table = 'community_reactions';

    /**
     * Xử lý Thả/Đổi/Hủy icon cảm xúc
     */
    public function toggleReaction($postId, $userId, $iconType) {
        // 1. Kiểm tra xem người dùng này đã thả icon cho bài viết này chưa
        $sqlCheck = "SELECT id, icon_type FROM community_reactions WHERE post_id = ? AND user_id = ?";
        $stmtCheck = $this->db->prepare($sqlCheck);
        $stmtCheck->execute([$postId, $userId]);
        $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            if ($existing['icon_type'] === $iconType) {
                // Nếu bấm lại đúng icon cũ -> Xóa luôn (Hủy tương tác)
                $sql = "DELETE FROM community_reactions WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([$existing['id']]);
            } else {
                // Nếu bấm icon khác -> Cập nhật icon mới
                $sql = "UPDATE community_reactions SET icon_type = ? WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([$iconType, $existing['id']]);
            }
        } else {
            // 2. Nếu chưa từng tương tác -> Thêm mới vào Database
            $sql = "INSERT INTO community_reactions (post_id, user_id, icon_type) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$postId, $userId, $iconType]);
        }
    }

    /**
     * Lấy tổng số lượng cảm xúc của một bài viết (Nếu bạn muốn hiện con số)
     */
    public function countByPost($postId) {
        $sql = "SELECT COUNT(*) as total FROM community_reactions WHERE post_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$postId]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }
}
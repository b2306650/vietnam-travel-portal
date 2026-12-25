<?php
require_once __DIR__ . '/Model.php';

class Report extends Model {
    protected $table = 'reports';

    // Hàm lấy kết nối DB để Controller dùng (nếu cần)
    public function getDb() {
        return $this->db;
    }

    // Nên viết logic lấy dữ liệu ở đây thay vì viết SQL ở Controller
    public function getPendingReports() {
        $sql = "SELECT r.*, 
                       u_reporter.username as reporter_name, 
                       cp.content as post_content,
                       u_author.username as author_name,
                       u_author.id as author_id,
                       u_author.warning_count as author_warnings
                FROM reports r
                JOIN users u_reporter ON r.user_id = u_reporter.id
                JOIN community_posts cp ON r.post_id = cp.id
                JOIN users u_author ON cp.user_id = u_author.id
                WHERE r.status = 'pending'
                ORDER BY r.created_at DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    public function sendReport($userId, $postId, $reason) {
        try {
            // Kiểm tra xem user đã báo cáo bài này chưa
            $sql = "SELECT COUNT(*) as count FROM reports WHERE user_id = ? AND post_id = ? AND status IN ('pending', 'processed')";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $postId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result && $result['count'] > 0) {
                return ['success' => false, 'message' => 'Bạn đã báo cáo bài này rồi'];
            }
            
            $sql = "INSERT INTO reports (user_id, post_id, reason, status) VALUES (?, ?, ?, 'pending')";
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([$userId, $postId, $reason]);
            
            return ['success' => $success, 'message' => $success ? 'Báo cáo thành công' : 'Lỗi hệ thống'];
        } catch (Exception $e) {
            error_log('Report error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }
}
<?php
require_once __DIR__ . '/Model.php';

class User extends Model {
    protected $table = 'users';
    
    public function create($username, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?) RETURNING id");
        $stmt->execute([$username, $email, $hashedPassword]);
        return $stmt->fetch()['id'];
    }
    
   public function findByEmail($email) {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
    
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
   public function verifyPassword($input, $password) {
    // Tìm user theo email HOẶC username
    $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$input, $input]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}
    public function updateAvatar($userId, $avatarPath) {
        $stmt = $this->db->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        return $stmt->execute([$avatarPath, $userId]);
    }
    

    public function findAdminByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = :username AND is_admin = true LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function count() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM users WHERE is_admin = false");
        $stmt->execute();
        return $stmt->fetch()['total'];
    }
    public function updateProfile($userId, $username, $avatar = null) {
    if ($avatar) {
        $stmt = $this->db->prepare("UPDATE users SET username = ?, avatar = ? WHERE id = ?");
        return $stmt->execute([$username, $avatar, $userId]);
    } else {
        $stmt = $this->db->prepare("UPDATE users SET username = ? WHERE id = ?");
        return $stmt->execute([$username, $userId]);
    }
}
// 1. Lấy danh sách có tìm kiếm
public function getAllUsers($search = '') {
    $sql = "SELECT * FROM users WHERE role != 'admin'";
    $params = [];

    if (!empty($search)) {
        // Tìm theo Username hoặc ID (ép kiểu ID sang text để tìm kiếm)
        $sql .= " AND (username ILIKE ? OR id::text = ?)";
        $params = ["%$search%", $search];
    }
    
    $sql .= " ORDER BY id DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function updateBanStatus($id, $days, $reason = '') {
    if ($days == 0) {
        // Mở khóa
        $sql = "UPDATE users SET status = 'active', banned_until = NULL, ban_reason = NULL WHERE id = ?";
        $params = [$id];
    } elseif ($days == -1) {
        // Khóa vĩnh viễn
        $sql = "UPDATE users SET status = 'banned', banned_until = NULL, ban_reason = ? WHERE id = ?";
        $params = [$reason, $id];
    } else {
        // Khóa theo ngày
        $sql = "UPDATE users SET status = 'banned', banned_until = CURRENT_TIMESTAMP + (? * INTERVAL '1 day'), ban_reason = ? WHERE id = ?";
        $params = [$days, $reason, $id];
    }
    return $this->db->prepare($sql)->execute($params);
}
// Thêm vào class User
// Thêm/Sửa lại các hàm này trong class User (models/User.php)

public function warnUser($userId) {
    // 1. Tăng số lần cảnh cáo (Sửa lỗi SQL bị thiếu trong prepare)
    $stmt = $this->db->prepare("UPDATE users SET warning_count = warning_count + 1 WHERE id = ?");
    $stmt->execute([$userId]);

    // 2. Kiểm tra nếu đủ 3 lần thì khóa
    $user = $this->findById($userId);
    if ($user && $user['warning_count'] >= 3) {
        $this->updateStatus($userId, 'banned'); // Gọi hàm bên dưới
        return 'banned';
    }
    return 'warned';
}

// Thêm hàm này để hết gạch đỏ
public function updateStatus($id, $status) {
    $stmt = $this->db->prepare("UPDATE users SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $id]);
}
}

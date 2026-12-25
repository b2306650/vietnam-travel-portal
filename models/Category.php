<?php
require_once __DIR__ . '/Model.php';

class Category extends Model {
    protected $table = 'categories';
    
    /* --- 1. TÌM DANH MỤC THEO SLUG (Dùng cho trang khách) --- */
    public function findBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* --- 2. TÌM DANH MỤC THEO ID (Dùng cho trang sửa của Admin) --- */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /* --- 3. LẤY TẤT CẢ DANH MỤC KÈM SỐ BÀI VIẾT ĐÃ DUYỆT --- */
    public function getAllWithPostCount() {
        // LEFT JOIN để lấy cả những danh mục chưa có bài viết nào
        $stmt = $this->db->query("
            SELECT c.*, COUNT(p.id) as post_count
            FROM categories c
            LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'approved'
            GROUP BY c.id
            ORDER BY c.name ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* --- 4. LẤY TẤT CẢ DANH MỤC (Dùng cho Select/Dropdown) --- */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* --- 5. TẠO DANH MỤC MỚI --- */
    public function create($name, $description = null, $image = null) {
        $slug = $this->createSlug($name);
        
        // Kiểm tra xem slug đã tồn tại chưa để tránh trùng
        $check = $this->findBySlug($slug);
        if ($check) { $slug .= '-' . time(); }

        $stmt = $this->db->prepare("
            INSERT INTO categories (name, slug, description, image) 
            VALUES (?, ?, ?, ?) RETURNING id
        ");
        $stmt->execute([$name, $slug, $description, $image]);
        return $stmt->fetch()['id'];
    }

    /* --- 6. CẬP NHẬT DANH MỤC (Mới bổ sung) --- */
    public function update($id, $name, $description = null, $image = null) {
        $slug = $this->createSlug($name);
        
        $sql = "UPDATE categories SET name = ?, slug = ?, description = ? ";
        $params = [$name, $slug, $description];

        if ($image) {
            $sql .= ", image = ? ";
            $params[] = $image;
        }

        $sql .= "WHERE id = ?";
        $params[] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /* --- 7. XÓA DANH MỤC (Mới bổ sung) --- */
    public function delete($id) {
        // Lưu ý: Bạn nên cân nhắc việc chuyển các bài viết thuộc danh mục này 
        // sang một danh mục "Khác" trước khi xóa để tránh lỗi dữ liệu.
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /* --- HÀM TẠO SLUG TIẾNG VIỆT CHUẨN --- */
    public function createSlug($str) {
        $str = trim(mb_strtolower($str));
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
        $str = preg_replace('/([\s]+)/', '-', $str);
        return $str;
    }
}
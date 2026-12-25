<?php
require_once __DIR__ . '/Model.php';

class PostImage extends Model {
    protected $table = 'post_images';
    
    public function create($postId, $imagePath, $altText = null, $displayOrder = 0) {
        $stmt = $this->db->prepare("
            INSERT INTO post_images (post_id, image_path, alt_text, display_order)
            VALUES (?, ?, ?, ?)
            RETURNING id
        ");
        
        $stmt->execute([$postId, $imagePath, $altText, $displayOrder]);
        return $stmt->fetch()['id'];
    }
    
    public function getByPost($postId) {
        $stmt = $this->db->prepare("
            SELECT * FROM post_images 
            WHERE post_id = ? 
            ORDER BY display_order ASC
        ");
        
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }
    
    public function deleteByPost($postId) {
        $stmt = $this->db->prepare("DELETE FROM post_images WHERE post_id = ?");
        return $stmt->execute([$postId]);
    }
    
   public function findById($id) {
    $stmt = $this->db->prepare("SELECT * FROM post_images WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

public function deleteById($id) {
    $stmt = $this->db->prepare("DELETE FROM post_images WHERE id = ?");
    return $stmt->execute([$id]);
}
    
    public function updateOrder($postId, $images) {
        foreach ($images as $order => $image) {
            $stmt = $this->db->prepare("
                UPDATE post_images 
                SET display_order = ? 
                WHERE id = ? AND post_id = ?
            ");
            $stmt->execute([$order, $image['id'], $postId]);
        }
        return true;
    }


}
?>

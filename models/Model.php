<?php
require_once __DIR__ . '/../config/database.php';

class Model {
    protected $db;
    protected $table;
    protected $allowedOrderColumns = ['id', 'created_at', 'updated_at', 'name', 'title'];
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function findAll($orderBy = 'id', $order = 'DESC') {
        $orderBy = in_array($orderBy, $this->allowedOrderColumns) ? $orderBy : 'id';
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
        
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY $orderBy $order");
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM {$this->table}");
        return $stmt->fetch()['count'];
    }
    // Trong file models/Model.php
public function queryRaw($sql) {
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
}

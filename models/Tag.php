<?php

class Tag {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    // Lấy tất cả tag
    public function getAllTags(){
        $sql = "SELECT * FROM tags ORDER BY name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy 1 tag theo id
    public function getTagById($id){
        $sql = "SELECT * FROM tags WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm tag mới
    public function createTag($name){
        $sql = "INSERT INTO tags (name) 
                VALUES (:name) 
                RETURNING id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':name' => $name]);

        return $stmt->fetchColumn();
    }

    // Xoá tag
    public function deleteTag($id){
        $sql = "DELETE FROM tags WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

}

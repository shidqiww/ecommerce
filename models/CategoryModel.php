<?php
require_once __DIR__ . '/../core/Database.php';

class CategoryModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories";
        return $this->db->query($sql);
    }
}
?>
<?php
require_once __DIR__ . '/../core/Database.php';

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllProducts($where = "") {
        $sql = "SELECT * FROM products $where";
        return $this->db->query($sql);
    }

    public function getProductById($id) {
        $sql = "SELECT * FROM products WHERE id_product = $id";
        $result = $this->db->query($sql);
        return $this->db->fetchAssoc($result);
    }

    public function getReviews($id) {
        $sql = "SELECT reviews.*, users.username FROM reviews JOIN users ON reviews.id_user = users.id_user WHERE id_product='$id' ORDER BY tanggal DESC";
        return $this->db->query($sql);
    }

    public function getAvgRating($id) {
        $sql = "SELECT AVG(rating) AS avg FROM reviews WHERE id_product='$id'";
        $result = $this->db->query($sql);
        $row = $this->db->fetchAssoc($result);
        return $row['avg'] ?? 0;
    }

    public function getFeaturedProducts() {
        $sql = "SELECT products.*, AVG(reviews.rating) AS avg_rating FROM products LEFT JOIN reviews ON products.id_product = reviews.id_product GROUP BY products.id_product ORDER BY avg_rating DESC LIMIT 4";
        return $this->db->query($sql);
    }

    public function getLatestProducts() {
        $sql = "SELECT * FROM products ORDER BY id_product DESC LIMIT 4";
        return $this->db->query($sql);
    }

    public function getRelatedProducts($id_category, $id_product) {
        $sql = "SELECT * FROM products WHERE id_category = $id_category AND id_product != $id_product LIMIT 4";
        return $this->db->query($sql);
    }

    public function escapeString($str) {
        return $this->db->escapeString($str);
    }

    public function getConnection() {
        return $this->db->getConnection();
    }
}
?>
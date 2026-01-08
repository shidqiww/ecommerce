<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "ecommerce_elektronik";
    private $conn;

    public function __construct() {
        $this->conn = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
        if (!$this->conn) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function query($sql) {
        return mysqli_query($this->conn, $sql);
    }

    public function fetchAssoc($result) {
        return mysqli_fetch_assoc($result);
    }

    public function numRows($result) {
        return mysqli_num_rows($result);
    }

    public function escapeString($string) {
        return mysqli_real_escape_string($this->conn, $string);
    }
}
?>
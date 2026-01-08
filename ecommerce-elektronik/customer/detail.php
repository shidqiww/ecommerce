<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../controllers/ProductController.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$controller = new ProductController();
$controller->detail($id);
?>

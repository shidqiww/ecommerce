<?php
// Brands page - sekarang berfungsi dengan filter kategori
require_once '../controllers/ProductController.php';

$controller = new ProductController();

// Brands list tertentu yang dijual
$brands = ['Apple', 'Samsung', 'Dell', 'HP', 'Lenovo', 'Sony', 'LG', 'Canon', 'Nikon', 'Microsoft'];

// Jika ada pencarian brand tertentu
$selected_brand = isset($_GET['brand']) ? htmlspecialchars($_GET['brand']) : '';

// Ambil data kategori
if (isset($data) && isset($data['categories'])) {
    $categories = $data['categories'];
} else {
    include "../config/database.php";
    $catResult = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_category");
    $categories = [];
    if ($catResult) {
        while ($r = mysqli_fetch_assoc($catResult)) $categories[] = $r;
    }
}

// Redirect ke view
header('Location: brands.php');
exit;
?>

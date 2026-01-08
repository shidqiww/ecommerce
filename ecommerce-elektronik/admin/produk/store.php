<?php
include "../../config/database.php";

// sanitize inputs
$id_category = isset($_POST['id_category']) ? (int)$_POST['id_category'] : 0;
$nama_product = isset($_POST['nama_product']) ? mysqli_real_escape_string($conn, trim($_POST['nama_product'])) : '';
$harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
$stok = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;
$deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($conn, trim($_POST['deskripsi'])) : '';

$foto = '';
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $file = $_FILES['foto'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];
    if (!in_array($ext, $allowed)) {
        die('Tipe file tidak diperbolehkan. Hanya: jpg, jpeg, png, webp');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        die('Ukuran file terlalu besar. Maks 2MB.');
    }

    $safeName = preg_replace('/[^a-z0-9_.-]/i', '-', pathinfo($file['name'], PATHINFO_FILENAME));
    $foto = time() . '_' . rand(100,999) . '_' . $safeName . '.' . $ext;
    $targetDir = __DIR__ . '/../../assets/images/products/';
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
    $target = $targetDir . $foto;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        die('Gagal memindahkan file upload.');
    }
}

$sql = "INSERT INTO products (id_category, nama_product, harga, stok, foto, deskripsi) VALUES ('$id_category', '$nama_product', '$harga', '$stok', '$foto', '$deskripsi')";
if (!mysqli_query($conn, $sql)) {
    die('Gagal menyimpan produk: ' . mysqli_error($conn));
}

header("Location: index.php");

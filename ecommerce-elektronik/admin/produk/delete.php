<?php
include "../../config/database.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT foto FROM products WHERE id_product='$id'"));

if ($data) {
    $filePath = "../../assets/images/products/" . $data['foto'];
    if (file_exists($filePath)) {
        unlink($filePath);
    }
    
    // Hapus related data dulu
    mysqli_query($conn, "DELETE FROM cart WHERE id_product='$id'");
    mysqli_query($conn, "DELETE FROM order_detail WHERE id_product='$id'");
    
    if (mysqli_query($conn, "DELETE FROM products WHERE id_product='$id'")) {
        // Berhasil
    } else {
        die("Gagal hapus produk: " . mysqli_error($conn));
    }
} else {
    die("Produk tidak ditemukan");
}

header("Location: index.php");

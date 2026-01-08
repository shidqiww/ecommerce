<?php


session_start();
include "../../config/database.php";

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak");
}

$id_order = $_POST['id_order'];
$status   = $_POST['status'];

mysqli_query($conn,
    "UPDATE orders SET status='$status' WHERE id_order='$id_order'"
);

// Tambah notifikasi ke customer
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_user FROM orders WHERE id_order='$id_order'"));
if (!$order) {
    die("Order not found");
}
$id_user = $order['id_user'];

// Ambil nama produk
$produk = mysqli_query($conn, "SELECT products.nama_product FROM order_detail JOIN products ON order_detail.id_product = products.id_product WHERE order_detail.id_order='$id_order'");
$nama_produk = [];
while ($p = mysqli_fetch_assoc($produk)) {
    $nama_produk[] = $p['nama_product'];
}
$nama_list = mysqli_real_escape_string($conn, implode(', ', $nama_produk));

$message = "Status pesanan untuk produk '$nama_list' telah diubah menjadi $status.";
if ($status == 'Selesai') {
    $message .= " Silakan beri rating produk di halaman detail produk.";
}

$message = mysqli_real_escape_string($conn, $message);

$result = mysqli_query($conn, "INSERT INTO notifications (id_user, message) VALUES ('$id_user', '$message')");
if (!$result) {
    die("Insert notif failed: " . mysqli_error($conn));
}

header("Location: index.php");

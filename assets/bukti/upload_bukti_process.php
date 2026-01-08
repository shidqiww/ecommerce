<?php
session_start();
include "../config/database.php";

$id_order = $_POST['id_order'];
$file     = $_FILES['bukti'];

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$namaFile = "bukti_" . time() . "." . $ext;

// Validasi ekstensi
$allowed = ['jpg','jpeg','png'];
if (!in_array(strtolower($ext), $allowed)) {
    die("Format file tidak diizinkan");
}

move_uploaded_file($file['tmp_name'], "../assets/bukti/".$namaFile);

// Simpan ke database
mysqli_query($conn,
    "UPDATE orders 
     SET bukti_bayar='$namaFile', status='Diproses'
     WHERE id_order='$id_order'"
);

header("Location: riwayat_pesanan.php");

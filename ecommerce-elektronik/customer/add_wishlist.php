<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_product = $_POST['id_product'];

$cek = mysqli_query($conn, "SELECT * FROM wishlist WHERE id_user='$id_user' AND id_product='$id_product'");
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "INSERT INTO wishlist (id_user, id_product) VALUES ('$id_user', '$id_product')");
}

header("Location: index.php");
?>
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user    = $_SESSION['id_user'];
$id_product = $_POST['id_product'];
$qty        = $_POST['qty'];

// Cek produk sudah ada di keranjang
$cek = mysqli_query($conn, 
    "SELECT * FROM cart 
     WHERE id_user='$id_user' AND id_product='$id_product'"
);

if (mysqli_num_rows($cek) > 0) {
    mysqli_query($conn, 
        "UPDATE cart SET qty = qty + $qty 
         WHERE id_user='$id_user' AND id_product='$id_product'"
    );
} else {
    mysqli_query($conn, 
        "INSERT INTO cart (id_user, id_product, qty) 
         VALUES ('$id_user', '$id_product', '$qty')"
    );
}

header("Location: " . (isset($_POST['beli']) ? "checkout.php" : "cart.php"));

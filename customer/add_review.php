<?php
session_start();
include "../config/database.php";

$id_product = $_POST['id_product'];
$id_user = $_SESSION['id_user'];
$rating = $_POST['rating'];
$review = $_POST['review'];

mysqli_query($conn, "INSERT INTO reviews (id_product, id_user, rating, review) VALUES ('$id_product', '$id_user', '$rating', '$review')");

header("Location: detail.php?id=$id_product");
?>
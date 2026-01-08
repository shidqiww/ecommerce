<?php
include "../config/database.php";

$id_cart = $_POST['id_cart'];
$qty     = $_POST['qty'];

mysqli_query($conn, "UPDATE cart SET qty='$qty' WHERE id_cart='$id_cart'");

header("Location: cart.php");

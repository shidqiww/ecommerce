<?php
include "../config/database.php";
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM voucher WHERE id_voucher='$id'");
header("Location: voucher.php");
?>
<?php
include "../../config/database.php";

$id   = $_POST['id_category'];
$nama = $_POST['nama_category'];

mysqli_query($conn, "UPDATE categories SET nama_category='$nama' WHERE id_category='$id'");

header("Location: index.php");

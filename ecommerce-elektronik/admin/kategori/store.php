<?php
include "../../config/database.php";

$nama = $_POST['nama_category'];

mysqli_query($conn, "INSERT INTO categories (nama_category) VALUES ('$nama')");

header("Location: index.php");

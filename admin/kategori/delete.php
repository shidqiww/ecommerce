<?php
include "../../config/database.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM categories WHERE id_category='$id'");

header("Location: index.php");

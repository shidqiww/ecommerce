<?php
// Check if database memiliki kategori
include 'config/database.php';

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM categories");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    if ($row['total'] == 0) {
        // Database kosong, redirect ke setup
        mysqli_close($conn);
        header("Location: setup.php");
        exit;
    }
}
mysqli_close($conn);

// Jika ada data, ke customer home
header("Location: customer/index.php");
exit;
?>
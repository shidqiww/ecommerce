<?php
session_start();
include "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    $_SESSION['register_error'] = "Password tidak cocok!";
    header("Location: register.php");
    exit;
}

$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['register_error'] = "Username sudah digunakan!";
    header("Location: register.php");
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', 'customer')";
if (mysqli_query($conn, $query)) {
    $_SESSION['register_success'] = "Registrasi berhasil!";
    header("Location: register.php");
    exit;
} else {
    $_SESSION['register_error'] = "Registrasi gagal: " . mysqli_error($conn);
    header("Location: register.php");
    exit;
}
?>
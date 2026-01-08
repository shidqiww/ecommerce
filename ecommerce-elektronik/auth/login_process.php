<?php
session_start();
include "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user  = mysqli_fetch_assoc($query);

if ($user) {
    if (password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['role']    = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../customer/index.php");
        }
        exit;
    } else {
        $_SESSION['login_error'] = "Password salah untuk username: $username";
        header("Location: login.php");
        exit;
    }
} else {
    $_SESSION['login_error'] = "Username tidak ditemukan: $username";
    header("Location: login.php");
    exit;
}

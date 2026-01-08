<?php
session_start();
require_once 'config/database.php';

// Hanya admin yang bisa akses
if (!isset($_SESSION['id_user'])) {
    die('Anda harus login terlebih dahulu');
}

// Check if user is admin
$userQuery = mysqli_query($conn, "SELECT role FROM users WHERE id_user = {$_SESSION['id_user']}");
if (!$userQuery || !($user = mysqli_fetch_assoc($userQuery)) || $user['role'] !== 'admin') {
    die('Hanya admin yang bisa mengakses halaman ini');
}

$reset_success = false;
$reset_error = false;
$message = '';

// Jika ada request reset dengan password confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_reset'])) {
    $password = isset($_POST['admin_password']) ? $_POST['admin_password'] : '';
    
    // Verify password
    $adminQuery = mysqli_query($conn, "SELECT password FROM users WHERE id_user = {$_SESSION['id_user']}");
    if ($adminQuery && $admin = mysqli_fetch_assoc($adminQuery)) {
        if (password_verify($password, $admin['password'])) {
            // Password correct, proceed with reset
            
            // Start transaction
            mysqli_begin_transaction($conn);
            
            try {
                // 1. Clear orders and order_detail
                mysqli_query($conn, "DELETE FROM order_detail");
                mysqli_query($conn, "DELETE FROM orders");
                
                // 2. Restore cart items to products if needed (optional)
                // DELETE FROM cart is optional
                mysqli_query($conn, "DELETE FROM cart");
                
                // 3. Reset notifications
                mysqli_query($conn, "DELETE FROM notifications");
                
                // Commit transaction
                mysqli_commit($conn);
                
                $reset_success = true;
                $message = "✓ Data berhasil direset! Semua pesanan, keranjang, dan notifikasi telah dihapus.";
                
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $reset_error = true;
                $message = "✗ Gagal reset data: " . $e->getMessage();
            }
        } else {
            $reset_error = true;
            $message = "✗ Password admin salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Data - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .reset-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }
        .reset-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .reset-header i {
            font-size: 3rem;
            color: #dc3545;
            margin-bottom: 15px;
            display: block;
        }
        .reset-header h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .reset-header p {
            color: #666;
            font-size: 0.95rem;
        }
        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            color: #856404;
        }
        .warning-box h5 {
            margin-bottom: 10px;
            color: #d39e00;
        }
        .warning-box ul {
            margin-bottom: 0;
            padding-left: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn-reset {
            background: #dc3545;
            border: none;
            padding: 10px 30px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
        }
        .btn-reset:hover {
            background: #c82333;
            color: white;
        }
        .btn-cancel {
            background: #6c757d;
            border: none;
            padding: 10px 30px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
        }
        .btn-cancel:hover {
            background: #5a6268;
            color: white;
        }
        .password-input {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .form-control {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
        }
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <!-- Success Message -->
        <?php if ($reset_success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong><i class="bi bi-check-circle"></i> Berhasil!</strong>
            <p class="mb-0"><?= $message ?></p>
            <hr>
            <p class="mb-0 small"><i class="bi bi-info-circle"></i> Anda sekarang dapat kembali ke dashboard.</p>
            <a href="admin/dashboard.php" class="btn btn-success btn-sm mt-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
        <?php endif; ?>

        <!-- Error Message -->
        <?php if ($reset_error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="bi bi-exclamation-triangle"></i> Gagal!</strong>
            <p class="mb-0"><?= $message ?></p>
            <hr>
            <a href="reset.php" class="btn btn-danger btn-sm mt-2">
                <i class="bi bi-arrow-left"></i> Coba Lagi
            </a>
        </div>
        <?php endif; ?>

        <!-- Reset Form -->
        <?php if (!$reset_success): ?>
        <div class="reset-header">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <h2>Reset Data</h2>
            <p>Hapus semua pesanan dan data terkait</p>
        </div>

        <div class="warning-box">
            <h5><i class="bi bi-exclamation-circle"></i> Perhatian!</h5>
            <p>Tindakan ini tidak dapat dibatalkan. Data berikut akan dihapus selamanya:</p>
            <ul>
                <li>Semua pesanan (orders)</li>
                <li>Detail pesanan (order_detail)</li>
                <li>Keranjang belanja (cart)</li>
                <li>Notifikasi (notifications)</li>
            </ul>
        </div>

        <form method="POST" action="reset.php">
            <div class="password-input">
                <label for="admin_password" class="form-label"><strong>Masukkan Password Admin untuk Konfirmasi:</strong></label>
                <input 
                    type="password" 
                    class="form-control" 
                    id="admin_password" 
                    name="admin_password" 
                    placeholder="Password admin" 
                    required
                    autocomplete="off"
                >
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-shield-lock"></i> Kami meminta password untuk keamanan data Anda.
                </small>
            </div>

            <button type="submit" name="confirm_reset" class="btn btn-reset btn-lg">
                <i class="bi bi-trash"></i> Reset Semua Data
            </button>
            <a href="admin/dashboard.php" class="btn btn-cancel btn-lg">
                <i class="bi bi-x-circle"></i> Batal
            </a>
        </form>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

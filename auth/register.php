<!DOCTYPE html>
<html>
<head>
    <title>Kubik - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: linear-gradient(135deg, #00a7ff 0%, #00d1ff 100%); min-height: 100vh; display: flex; align-items: center; }
        .register-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-primary { background: #00a7ff; border: none; }
        .btn-primary:hover { background: #0096dd; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="register-card p-5">
                <h3 class="text-center mb-4"><i class="bi bi-person-plus"></i> Daftar Akun</h3>
                
                <form action="register_process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    
                    <button class="btn btn-primary w-100 mb-3">Daftar</button>
                    
                    <div class="text-center">
                        <a href="login.php" class="text-decoration-none">Sudah punya akun? Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
session_start();
if (isset($_SESSION['register_error'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Registrasi Gagal',
            text: '" . addslashes($_SESSION['register_error']) . "',
            confirmButtonText: 'OK'
        });
    </script>";
    unset($_SESSION['register_error']);
} elseif (isset($_SESSION['register_success'])) {
    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Registrasi Berhasil',
            text: 'Silakan login dengan akun Anda.',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'login.php';
        });
    </script>";
    unset($_SESSION['register_success']);
}
?>

</body>
</html>
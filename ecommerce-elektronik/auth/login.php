<!DOCTYPE html>
<html>
<head>
    <title>Kubik - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: linear-gradient(135deg, #00a7ff 0%, #00d1ff 100%); min-height: 100vh; display: flex; align-items: center; }
        .login-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-primary { background: #00a7ff; border: none; }
        .btn-primary:hover { background: #0096dd; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="login-card p-5">
                <h3 class="text-center mb-4"><i class="bi bi-box-arrow-in-right"></i> Login</h3>
                
                <form action="login_process.php" method="POST" id="loginForm">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100 mb-3" type="submit" id="loginBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        Login
                    </button>
                    
                    <div class="text-center">
                        <a href="register.php" class="text-decoration-none">Belum punya akun? Daftar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.querySelector('.spinner-border').classList.remove('d-none');
});
</script>

<?php
session_start();
if (isset($_SESSION['login_error'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '" . addslashes($_SESSION['login_error']) . "',
            confirmButtonText: 'OK'
        });
    </script>";
    unset($_SESSION['login_error']);
}
?>

</body>
</html>

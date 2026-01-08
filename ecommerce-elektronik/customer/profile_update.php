<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Handle profile update
if (isset($_POST['update_profile'])) {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!empty($password)) {
        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Password tidak cocok!';
            header("Location: profile.php");
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Password minimal 6 karakter!';
            header("Location: profile.php");
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET password='$hashed_password' WHERE id_user='$id_user'";
        
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['success'] = 'Profil berhasil diperbarui!';
        } else {
            $_SESSION['error'] = 'Gagal memperbarui profil: ' . mysqli_error($conn);
        }
    } else {
        $_SESSION['success'] = 'Tidak ada perubahan untuk disimpan.';
    }

    header("Location: profile.php");
    exit;
}

// Handle add address
if (isset($_POST['add_address'])) {
    $nama_alamat = mysqli_real_escape_string($conn, trim($_POST['nama_alamat'] ?? ''));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat'] ?? ''));
    $telepon = mysqli_real_escape_string($conn, trim($_POST['telepon'] ?? ''));

    if (empty($nama_alamat) || empty($alamat) || empty($telepon)) {
        $_SESSION['error'] = 'Semua field harus diisi!';
        header("Location: profile.php");
        exit;
    }

    // Check jika kolom telepon ada di database
    $columnCheck = mysqli_query($conn, "SHOW COLUMNS FROM alamat WHERE Field='telepon'");
    $hasTelepon = mysqli_num_rows($columnCheck) > 0;
    
    if ($hasTelepon) {
        $insert_query = "INSERT INTO alamat (id_user, nama_alamat, alamat, telepon) VALUES ('$id_user', '$nama_alamat', '$alamat', '$telepon')";
    } else {
        // Fallback jika kolom telepon tidak ada
        $insert_query = "INSERT INTO alamat (id_user, nama_alamat, alamat) VALUES ('$id_user', '$nama_alamat', '$alamat')";
    }
    
    if (mysqli_query($conn, $insert_query)) {
        $_SESSION['success'] = 'Alamat berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan alamat: ' . mysqli_error($conn);
    }

    header("Location: profile.php");
    exit;
}

// Handle edit address
if (isset($_POST['edit_address'])) {
    $id_alamat = intval($_POST['id_alamat']);
    $nama_alamat = mysqli_real_escape_string($conn, trim($_POST['nama_alamat'] ?? ''));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat'] ?? ''));
    $telepon = mysqli_real_escape_string($conn, trim($_POST['telepon'] ?? ''));

    if (empty($nama_alamat) || empty($alamat) || empty($telepon)) {
        $_SESSION['error'] = 'Semua field harus diisi!';
        header("Location: profile.php");
        exit;
    }

    // Verify ownership
    $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_user FROM alamat WHERE id_alamat='$id_alamat'"));
    if (!$check || $check['id_user'] != $id_user) {
        $_SESSION['error'] = 'Alamat tidak ditemukan!';
        header("Location: profile.php");
        exit;
    }

    // Check jika kolom telepon ada di database
    $columnCheck = mysqli_query($conn, "SHOW COLUMNS FROM alamat WHERE Field='telepon'");
    $hasTelepon = mysqli_num_rows($columnCheck) > 0;
    
    if ($hasTelepon) {
        $update_query = "UPDATE alamat SET nama_alamat='$nama_alamat', alamat='$alamat', telepon='$telepon' WHERE id_alamat='$id_alamat' AND id_user='$id_user'";
    } else {
        // Fallback jika kolom telepon tidak ada
        $update_query = "UPDATE alamat SET nama_alamat='$nama_alamat', alamat='$alamat' WHERE id_alamat='$id_alamat' AND id_user='$id_user'";
    }
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['success'] = 'Alamat berhasil diperbarui!';
    } else {
        $_SESSION['error'] = 'Gagal memperbarui alamat: ' . mysqli_error($conn);
    }

    header("Location: profile.php");
    exit;
}

// Handle delete address
if (isset($_GET['delete_address'])) {
    $id_alamat = intval($_GET['id']);
    
    // Verify ownership
    $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_user FROM alamat WHERE id_alamat='$id_alamat'"));
    if (!$check || $check['id_user'] != $id_user) {
        $_SESSION['error'] = 'Alamat tidak ditemukan!';
        header("Location: profile.php");
        exit;
    }

    $delete_query = "DELETE FROM alamat WHERE id_alamat='$id_alamat' AND id_user='$id_user'";
    
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success'] = 'Alamat berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus alamat: ' . mysqli_error($conn);
    }

    header("Location: profile.php");
    exit;
}

?>

<?php
/**
 * Auto-Fix Alamat Issues
 * Script ini otomatis memperbaiki masalah dengan alamat
 */

include 'config/database.php';

$fixed = false;

// 1. Ensure telepon column exists
$columns = mysqli_query($conn, "SHOW COLUMNS FROM alamat");
$column_names = [];
while ($col = mysqli_fetch_assoc($columns)) {
    $column_names[] = $col['Field'];
}

if (!in_array('telepon', $column_names)) {
    $alter = mysqli_query($conn, "ALTER TABLE alamat ADD COLUMN telepon VARCHAR(20) DEFAULT NULL");
    if ($alter) {
        $fixed = true;
    }
}

// 2. Ensure nama_alamat column exists
if (!in_array('nama_alamat', $column_names)) {
    $alter = mysqli_query($conn, "ALTER TABLE alamat ADD COLUMN nama_alamat VARCHAR(100) DEFAULT NULL");
    if ($alter) {
        $fixed = true;
    }
}

// 3. Clean orphaned addresses
$delete_orphaned = mysqli_query($conn, "DELETE FROM alamat WHERE id_user NOT IN (SELECT id_user FROM users)");

mysqli_close($conn);

// Redirect back
if ($fixed) {
    header("Location: migrate.php");
} else {
    header("Location: customer/profile.php");
}
exit;
?>

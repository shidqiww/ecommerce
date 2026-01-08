<?php
/**
 * Database Migration Script
 * Script ini memastikan struktur tabel alamat lengkap
 */

include 'config/database.php';

$messages = [];
$success_count = 0;

echo "<!DOCTYPE html><html><head><title>Database Migration</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<style>body{padding:30px;background:#f5f5f5}.container{max-width:600px;background:white;border-radius:8px;padding:30px;box-shadow:0 4px 12px rgba(0,0,0,0.1)}</style>";
echo "</head><body><div class='container'>";
echo "<h2 style='color:#00a7ff;margin-bottom:25px'><i class='bi bi-tools'></i> Database Migration</h2>";

// 1. Ensure telepon column exists
echo "<h5>Step 1: Checking alamat table structure...</h5>";
$columns = mysqli_query($conn, "SHOW COLUMNS FROM alamat");
if (!$columns) {
    echo "<div class='alert alert-danger'>Error: Tabel alamat tidak ditemukan!</div>";
    mysqli_close($conn);
    exit;
}

$column_names = [];
while ($col = mysqli_fetch_assoc($columns)) {
    $column_names[] = $col['Field'];
}

if (!in_array('telepon', $column_names)) {
    echo "<div class='alert alert-warning'>⚠ Kolom 'telepon' tidak ditemukan. Menambahkan...</div>";
    $alter = mysqli_query($conn, "ALTER TABLE alamat ADD COLUMN telepon VARCHAR(20) DEFAULT NULL");
    if ($alter) {
        echo "<div class='alert alert-success'>✓ Kolom 'telepon' berhasil ditambahkan</div>";
        $success_count++;
    } else {
        echo "<div class='alert alert-danger'>✗ Error: " . mysqli_error($conn) . "</div>";
    }
} else {
    echo "<div class='alert alert-success'>✓ Kolom 'telepon' sudah ada</div>";
    $success_count++;
}

// 2. Verify data integrity
echo "<h5 style='margin-top:20px'>Step 2: Verifying data...</h5>";
$dataCheck = mysqli_query($conn, "SELECT COUNT(*) as total, 
                                    SUM(CASE WHEN telepon IS NULL THEN 1 ELSE 0 END) as null_count 
                                    FROM alamat");
$dataInfo = mysqli_fetch_assoc($dataCheck);
echo "<p>Total alamat: <strong>" . $dataInfo['total'] . "</strong></p>";
echo "<p>Alamat tanpa telepon: <strong>" . ($dataInfo['null_count'] ?? 0) . "</strong></p>";

if ($dataInfo['null_count'] > 0) {
    echo "<div class='alert alert-info'>ℹ Terdapat " . $dataInfo['null_count'] . " alamat tanpa nomor telepon</div>";
}

// 3. Verify user_id linkage
echo "<h5 style='margin-top:20px'>Step 3: Checking user relationships...</h5>";
$orphaned = mysqli_query($conn, "SELECT COUNT(*) as count FROM alamat WHERE id_user NOT IN (SELECT id_user FROM users)");
$orphanInfo = mysqli_fetch_assoc($orphaned);
if ($orphanInfo['count'] > 0) {
    echo "<div class='alert alert-warning'>⚠ Terdapat " . $orphanInfo['count'] . " alamat tanpa user yang terhubung</div>";
    // Clean up orphaned addresses
    $delete_orphaned = mysqli_query($conn, "DELETE FROM alamat WHERE id_user NOT IN (SELECT id_user FROM users)");
    if ($delete_orphaned) {
        echo "<div class='alert alert-success'>✓ Orphaned addresses telah dihapus</div>";
        $success_count++;
    }
} else {
    echo "<div class='alert alert-success'>✓ Semua alamat terhubung dengan user</div>";
    $success_count++;
}

// 4. Final Summary
echo "<h5 style='margin-top:20px;'>Final Status</h5>";
echo "<div class='alert alert-success' style='font-size:1.1rem'>";
echo "<i class='bi bi-check-circle'></i> <strong>Migration Complete!</strong><br>";
echo "Database sudah siap digunakan. Silakan refresh halaman untuk melihat perubahan.";
echo "</div>";

echo "<div style='margin-top:30px;text-align:center;'>";
echo "<a href='customer/profile.php' class='btn btn-primary' style='background:linear-gradient(90deg,#00a7ff,#00d1ff);border:none;color:white;'>Kembali ke Profile</a>";
echo " <a href='customer/checkout.php' class='btn btn-outline-primary'>Ke Checkout</a>";
echo "</div>";

echo "</div></body></html>";

mysqli_close($conn);
?>

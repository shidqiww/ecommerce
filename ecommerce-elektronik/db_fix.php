<?php
/**
 * Fix Database Script
 * Script ini memperbaiki struktur tabel alamat
 */

include 'config/database.php';

echo "<h2>Database Fix Script</h2>";

// 1. Check if alamat table exists dan struktur yang benar
$checkTable = mysqli_query($conn, "SHOW COLUMNS FROM alamat");
if ($checkTable) {
    echo "<p>✓ Tabel alamat ada</p>";
    echo "<p>Struktur tabel:</p>";
    echo "<ul>";
    while ($col = mysqli_fetch_assoc($checkTable)) {
        echo "<li>" . $col['Field'] . " (" . $col['Type'] . ")" . ($col['Null'] == 'NO' ? ' - NOT NULL' : '') . "</li>";
    }
    echo "</ul>";
    
    // 2. Check if telepon column exists
    $hasTelepon = false;
    $columns = mysqli_query($conn, "SHOW COLUMNS FROM alamat WHERE Field='telepon'");
    if (mysqli_num_rows($columns) > 0) {
        $hasTelepon = true;
        echo "<p>✓ Kolom telepon ada</p>";
    } else {
        echo "<p>✗ Kolom telepon TIDAK ada - menambahkan...</p>";
        $alter = mysqli_query($conn, "ALTER TABLE alamat ADD COLUMN telepon VARCHAR(20)");
        if ($alter) {
            echo "<p>✓ Kolom telepon berhasil ditambahkan</p>";
            $hasTelepon = true;
        } else {
            echo "<p>✗ Gagal menambahkan kolom: " . mysqli_error($conn) . "</p>";
        }
    }
    
    // 3. Check data in alamat table
    $dataCheck = mysqli_query($conn, "SELECT COUNT(*) as total FROM alamat");
    $dataRow = mysqli_fetch_assoc($dataCheck);
    echo "<p>Total alamat di database: " . $dataRow['total'] . "</p>";
    
} else {
    echo "<p>✗ Tabel alamat tidak ditemukan!</p>";
}

// 4. Test query
echo "<h3>Test Query:</h3>";
$testQuery = mysqli_query($conn, "SELECT * FROM alamat LIMIT 5");
if ($testQuery) {
    echo "<p>✓ Query SELECT berhasil</p>";
    $count = mysqli_num_rows($testQuery);
    echo "<p>Hasil: $count baris</p>";
    if ($count > 0) {
        echo "<ul>";
        while ($row = mysqli_fetch_assoc($testQuery)) {
            echo "<li>ID: {$row['id_alamat']}, User: {$row['id_user']}, Nama: {$row['nama_alamat']}</li>";
        }
        echo "</ul>";
    }
} else {
    echo "<p>✗ Query SELECT gagal: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
?>

<?php
/**
 * Setup script untuk menambahkan kategori default jika belum ada
 * Jalankan script ini melalui browser: http://localhost/ecommerce-elektronik/setup_categories.php
 */

include 'config/database.php';

// Check if categories table exists and has data
$checkResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM categories");
if ($checkResult) {
    $row = mysqli_fetch_assoc($checkResult);
    $totalCategories = $row['total'];
    
    if ($totalCategories == 0) {
        // Tambah kategori default
        $categories = [
            'Smartphone',
            'Laptop',
            'Tablet',
            'Headphone',
            'Monitor',
            'Keyboard',
            'Mouse',
            'Printer',
            'Router',
            'Kamera'
        ];
        
        foreach ($categories as $cat) {
            $name = mysqli_real_escape_string($conn, $cat);
            $sql = "INSERT INTO categories (nama_category) VALUES ('$name')";
            mysqli_query($conn, $sql);
        }
        
        echo "<div style='padding: 20px; background: #d4edda; color: #155724; border-radius: 4px; font-family: Arial;'>";
        echo "<h2>✓ Setup Berhasil</h2>";
        echo "<p>Kategori default telah ditambahkan ke database:</p>";
        echo "<ul>";
        foreach ($categories as $cat) {
            echo "<li>$cat</li>";
        }
        echo "</ul>";
        echo "<p><a href='customer/index.php' style='color: #155724; text-decoration: underline;'>Kembali ke halaman utama</a></p>";
        echo "</div>";
    } else {
        echo "<div style='padding: 20px; background: #cfe2ff; color: #084298; border-radius: 4px; font-family: Arial;'>";
        echo "<h2>ℹ Informasi</h2>";
        echo "<p>Database sudah memiliki <strong>$totalCategories kategori</strong>.</p>";
        echo "<p><a href='customer/index.php' style='color: #084298; text-decoration: underline;'>Kembali ke halaman utama</a></p>";
        echo "</div>";
    }
} else {
    echo "<div style='padding: 20px; background: #f8d7da; color: #842029; border-radius: 4px; font-family: Arial;'>";
    echo "<h2>✗ Error</h2>";
    echo "<p>Tidak bisa mengecek database: " . mysqli_error($conn) . "</p>";
    echo "</div>";
}

mysqli_close($conn);
?>

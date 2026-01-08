<?php
/**
 * Setup script untuk menambahkan produk sample jika belum ada
 */

include 'config/database.php';

// Check if products table exists and has data
$checkResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
if ($checkResult) {
    $row = mysqli_fetch_assoc($checkResult);
    $totalProducts = $row['total'];
    
    if ($totalProducts == 0) {
        // Ambil kategori dari database
        $catResult = mysqli_query($conn, "SELECT id_category FROM categories LIMIT 10");
        $categories = [];
        while ($cat = mysqli_fetch_assoc($catResult)) {
            $categories[] = $cat['id_category'];
        }
        
        if (!empty($categories)) {
            // Tambah produk sample
            $products = [
                [
                    'nama' => 'iPhone 15 Pro',
                    'category' => $categories[0],
                    'harga' => 12999000,
                    'stok' => 15,
                    'deskripsi' => 'Smartphone flagship Apple dengan teknologi terbaru, layar OLED 6.1 inci, dan processor A17 Pro'
                ],
                [
                    'nama' => 'Samsung Galaxy S24',
                    'category' => $categories[0],
                    'harga' => 11999000,
                    'stok' => 20,
                    'deskripsi' => 'Smartphone premium Samsung dengan processor Snapdragon 8 Gen 3 dan kamera 50MP'
                ],
                [
                    'nama' => 'MacBook Pro 14"',
                    'category' => $categories[1],
                    'harga' => 19999000,
                    'stok' => 8,
                    'deskripsi' => 'Laptop profesional Apple dengan M3 Pro chip, 8-core CPU, dan 10-core GPU'
                ],
                [
                    'nama' => 'Dell XPS 13',
                    'category' => $categories[1],
                    'harga' => 14999000,
                    'stok' => 12,
                    'deskripsi' => 'Ultrabook premium dengan processor Intel Core i7, RAM 16GB, dan SSD 512GB'
                ],
                [
                    'nama' => 'iPad Air 5',
                    'category' => $categories[2],
                    'harga' => 7999000,
                    'stok' => 10,
                    'deskripsi' => 'Tablet powerful dengan M1 chip, layar Liquid Retina 10.9 inci, dan dukungan Apple Pencil'
                ],
                [
                    'nama' => 'Sony WH-1000XM5',
                    'category' => $categories[3],
                    'harga' => 3999000,
                    'stok' => 25,
                    'deskripsi' => 'Headphone wireless premium dengan noise cancellation terbaik di kelasnya'
                ],
                [
                    'nama' => 'LG UltraWide Monitor 34"',
                    'category' => $categories[4],
                    'harga' => 8999000,
                    'stok' => 6,
                    'deskripsi' => 'Monitor ultrawide dengan resolusi 3440x1440, refresh rate 165Hz, dan teknologi IPS'
                ],
                [
                    'nama' => 'Logitech MX Master 3S',
                    'category' => $categories[5],
                    'harga' => 1299000,
                    'stok' => 30,
                    'deskripsi' => 'Mouse wireless premium dengan presisi tinggi dan multiple connectivity'
                ],
                [
                    'nama' => 'Canon EOS R5',
                    'category' => $categories[9],
                    'harga' => 35999000,
                    'stok' => 5,
                    'deskripsi' => 'Mirrorless camera profesional dengan sensor full frame 45MP dan video 8K'
                ],
                [
                    'nama' => 'Asus TP-Link Router',
                    'category' => $categories[8],
                    'harga' => 899000,
                    'stok' => 40,
                    'deskripsi' => 'Router WiFi 6 dengan kecepatan hingga 2.4Gbps dan coverage luas'
                ]
            ];
            
            foreach ($products as $prod) {
                $nama = mysqli_real_escape_string($conn, $prod['nama']);
                $deskripsi = mysqli_real_escape_string($conn, $prod['deskripsi']);
                $sql = "INSERT INTO products (id_category, nama_product, harga, stok, deskripsi) 
                        VALUES ({$prod['category']}, '$nama', {$prod['harga']}, {$prod['stok']}, '$deskripsi')";
                mysqli_query($conn, $sql);
            }
            
            echo "<div style='padding: 20px; background: #d4edda; color: #155724; border-radius: 4px; font-family: Arial;'>";
            echo "<h2>✓ Produk Sample Ditambahkan</h2>";
            echo "<p>Telah ditambahkan 10 produk sample ke database.</p>";
            echo "<p><a href='customer/index.php' style='color: #155724; text-decoration: underline;'>Kembali ke halaman utama</a></p>";
            echo "</div>";
        } else {
            echo "<div style='padding: 20px; background: #f8d7da; color: #842029; border-radius: 4px; font-family: Arial;'>";
            echo "<h2>✗ Error</h2>";
            echo "<p>Tidak ada kategori di database. Jalankan setup_categories.php terlebih dahulu.</p>";
            echo "</div>";
        }
    } else {
        echo "<div style='padding: 20px; background: #cfe2ff; color: #084298; border-radius: 4px; font-family: Arial;'>";
        echo "<h2>ℹ Informasi</h2>";
        echo "<p>Database sudah memiliki <strong>$totalProducts produk</strong>.</p>";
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

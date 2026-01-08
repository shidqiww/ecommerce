<?php
include "config/database.php";

$query = mysqli_query($conn, "SELECT * FROM products");
echo "Jumlah produk: " . mysqli_num_rows($query) . "<br>";

while ($row = mysqli_fetch_assoc($query)) {
    echo "ID: {$row['id_product']}, Nama: {$row['nama_product']}, Harga: {$row['harga']}<br>";
}

if (mysqli_num_rows($query) == 0) {
    echo "Produk kosong. Jalankan: INSERT INTO products (id_category, nama_product, harga, stok, foto, deskripsi) VALUES (1, 'Test Product', 100000, 10, 'test.jpg', 'Test');";
}
?>
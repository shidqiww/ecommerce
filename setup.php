<?php
/**
 * AUTO SETUP - Setup database, kategori, dan produk sample
 * Halaman ini otomatis setup database jika belum ada
 */

include 'config/database.php';

$messages = [];
$errors = [];

// 1. Check & Create Categories
try {
    $catResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM categories");
    if ($catResult) {
        $row = mysqli_fetch_assoc($catResult);
        if ($row['total'] == 0) {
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
                mysqli_query($conn, "INSERT INTO categories (nama_category) VALUES ('$name')");
            }
            $messages[] = "✓ 10 Kategori berhasil ditambahkan";
        } else {
            $messages[] = "ℹ Kategori sudah ada (" . $row['total'] . " kategori)";
        }
    }
} catch (Exception $e) {
    $errors[] = "Error kategori: " . $e->getMessage();
}

// 2. Check & Create Sample Products
try {
    $prodResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
    if ($prodResult) {
        $row = mysqli_fetch_assoc($prodResult);
        if ($row['total'] == 0) {
            // Ambil kategori dari database
            $catResult = mysqli_query($conn, "SELECT id_category FROM categories LIMIT 10");
            $categories = [];
            while ($cat = mysqli_fetch_assoc($catResult)) {
                $categories[] = $cat['id_category'];
            }
            
            if (!empty($categories)) {
                $products = [
                    ['nama' => 'iPhone 15 Pro', 'cat' => 0, 'harga' => 12999000, 'stok' => 15],
                    ['nama' => 'Samsung Galaxy S24', 'cat' => 0, 'harga' => 11999000, 'stok' => 20],
                    ['nama' => 'MacBook Pro 14"', 'cat' => 1, 'harga' => 19999000, 'stok' => 8],
                    ['nama' => 'Dell XPS 13', 'cat' => 1, 'harga' => 14999000, 'stok' => 12],
                    ['nama' => 'iPad Air 5', 'cat' => 2, 'harga' => 7999000, 'stok' => 10],
                    ['nama' => 'Sony WH-1000XM5', 'cat' => 3, 'harga' => 3999000, 'stok' => 25],
                    ['nama' => 'LG UltraWide Monitor 34"', 'cat' => 4, 'harga' => 8999000, 'stok' => 6],
                    ['nama' => 'Logitech MX Master 3S', 'cat' => 5, 'harga' => 1299000, 'stok' => 30],
                    ['nama' => 'Canon EOS R5', 'cat' => 9, 'harga' => 35999000, 'stok' => 5],
                    ['nama' => 'Asus TP-Link Router', 'cat' => 8, 'harga' => 899000, 'stok' => 40]
                ];
                
                foreach ($products as $prod) {
                    $nama = mysqli_real_escape_string($conn, $prod['nama']);
                    $sql = "INSERT INTO products (id_category, nama_product, harga, stok, deskripsi) 
                            VALUES ({$categories[$prod['cat']]}, '$nama', {$prod['harga']}, {$prod['stok']}, 'Produk sample')";
                    mysqli_query($conn, $sql);
                }
                $messages[] = "✓ 10 Produk sample berhasil ditambahkan";
            }
        } else {
            $messages[] = "ℹ Produk sudah ada (" . $row['total'] . " produk)";
        }
    }
} catch (Exception $e) {
    $errors[] = "Error produk: " . $e->getMessage();
}

mysqli_close($conn);

// Redirect ke home setelah 3 detik
$redirectDelay = 2;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kubik - Auto Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(90deg, #00a7ff, #00d1ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .setup-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 40px;
            max-width: 500px;
        }
        .setup-card h2 {
            color: #00a7ff;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .message {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .message.info {
            background: #cfe2ff;
            color: #084298;
            border-left: 4px solid #0d6efd;
        }
        .message.error {
            background: #f8d7da;
            color: #842029;
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="setup-card">
                <h2><i class="bi bi-check-circle"></i> Auto Setup</h2>
                
                <?php if (!empty($errors)): ?>
                    <?php foreach ($errors as $err): ?>
                        <div class="message error"><?= htmlspecialchars($err) ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message <?= strpos($msg, 'ℹ') === 0 ? 'info' : 'success' ?>">
                            <?= htmlspecialchars($msg) ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <div style="margin-top: 25px; text-align: center;">
                    <p style="color: #666; margin-bottom: 10px;">
                        ⏳ Redirecting ke home dalam <span id="countdown"><?= $redirectDelay ?></span> detik...
                    </p>
                    <a href="customer/index.php" class="btn btn-primary" style="background: #00a7ff; border: none;">
                        Klik di sini jika tidak auto-redirect
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let count = <?= $redirectDelay ?>;
    setInterval(() => {
        count--;
        document.getElementById('countdown').textContent = count;
        if (count <= 0) {
            window.location.href = 'customer/index.php';
        }
    }, 1000);
</script>

</body>
</html>

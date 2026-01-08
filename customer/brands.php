<?php
session_start();
include '../config/database.php';

// Compute base URL
$docRoot = realpath($_SERVER['DOCUMENT_ROOT']);
$projectRoot = realpath(dirname(__DIR__));
$base_url = str_replace('\\', '/', str_replace($docRoot, '', $projectRoot));
if ($base_url === '') $base_url = '/';
if ($base_url[0] !== '/') $base_url = '/'.$base_url;

// Get all categories
$catResult = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_category");
$categories = [];
while ($r = mysqli_fetch_assoc($catResult)) {
    $categories[] = $r;
}

// Get all brands (dari nama produk yang unik)
$brandResult = mysqli_query($conn, "SELECT DISTINCT 
    CASE 
        WHEN nama_product LIKE 'iPhone%' THEN 'Apple'
        WHEN nama_product LIKE 'Samsung%' THEN 'Samsung'
        WHEN nama_product LIKE 'MacBook%' THEN 'Apple'
        WHEN nama_product LIKE 'Dell%' THEN 'Dell'
        WHEN nama_product LIKE 'HP%' THEN 'HP'
        WHEN nama_product LIKE 'Sony%' THEN 'Sony'
        WHEN nama_product LIKE 'LG%' THEN 'LG'
        WHEN nama_product LIKE 'Canon%' THEN 'Canon'
        WHEN nama_product LIKE 'Nikon%' THEN 'Nikon'
        WHEN nama_product LIKE 'Asus%' THEN 'Asus'
        WHEN nama_product LIKE 'Logitech%' THEN 'Logitech'
        WHEN nama_product LIKE 'Microsoft%' THEN 'Microsoft'
        ELSE 'Other'
    END as brand
FROM products ORDER BY brand");

$brands = [];
while ($r = mysqli_fetch_assoc($brandResult)) {
    if ($r['brand'] !== 'Other') {
        $brands[] = $r['brand'];
    }
}

// Filter by brand if selected
$selected_brand = isset($_GET['brand']) ? mysqli_real_escape_string($conn, $_GET['brand']) : '';
$where = '';

if ($selected_brand) {
    $where = "WHERE nama_product LIKE '%$selected_brand%'";
}

// Get products
$prodResult = mysqli_query($conn, "SELECT * FROM products $where ORDER BY nama_product");
$products = [];
while ($r = mysqli_fetch_assoc($prodResult)) {
    $products[] = $r;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Kubik - Top Brands</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base_url ?>/assets/css/theme.css">
</head>
<body>

<?php include 'layout/header.php'; ?>

<div class="container">
    <div style="margin: 40px 0; text-align: center;">
        <h1>Top Electronics Brands</h1>
        <p class="text-muted">Pilih brand favorit Anda untuk melihat produk terbaru</p>
    </div>

    <!-- Brand Filter -->
    <div style="margin-bottom: 40px;">
        <div class="row">
            <?php foreach ($brands as $brand): ?>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                    <a href="?brand=<?= urlencode($brand) ?>" 
                       class="btn btn-outline-primary w-100 <?= $selected_brand === $brand ? 'btn-primary' : '' ?>"
                       style="<?= $selected_brand === $brand ? 'background: linear-gradient(90deg, #00a7ff, #00d1ff); color: white; border: none;' : '' ?>">
                        <?= htmlspecialchars($brand) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Clear Filter -->
    <?php if ($selected_brand): ?>
        <div style="text-align: center; margin-bottom: 30px;">
            <a href="brands.php" class="btn btn-secondary btn-sm">Clear Filter</a>
        </div>
    <?php endif; ?>

    <!-- Products Grid -->
    <div style="margin-bottom: 60px;">
        <h3><?= $selected_brand ? htmlspecialchars($selected_brand) : 'All' ?> Products (<?= count($products) ?>)</h3>
        
        <?php if (!empty($products)): ?>
            <div class="row">
                <?php foreach ($products as $product): ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="product-card h-100">
                            <img src="<?= $base_url ?>/assets/images/products/sample.jpg" class="img-fluid" alt="<?= htmlspecialchars($product['nama_product']) ?>">
                            <div class="card-body">
                                <h6 class="product-title"><?= htmlspecialchars($product['nama_product']) ?></h6>
                                <div class="price" style="color: #00a7ff; font-weight: bold;">
                                    Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                </div>
                                <small class="text-muted">Stok: <?= $product['stok'] ?></small>
                                <div class="mt-2">
                                    <a href="detail.php?id=<?= $product['id_product'] ?>" class="btn btn-sm btn-primary" 
                                       style="background: linear-gradient(90deg, #00a7ff, #00d1ff); border: none; color: white;">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; background: #f1f5f9; border-radius: 8px;">
                <p>Tidak ada produk dari brand ini</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'layout/footer.php'; ?>

</body>
</html>

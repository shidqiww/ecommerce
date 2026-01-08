<?php
session_start();
include '../config/database.php';

// Compute base URL
$docRoot = realpath($_SERVER['DOCUMENT_ROOT']);
$projectRoot = realpath(dirname(__DIR__));
$base_url = str_replace('\\', '/', str_replace($docRoot, '', $projectRoot));
if ($base_url === '') $base_url = '/';
if ($base_url[0] !== '/') $base_url = '/'.$base_url;

// Get all products (sorted by price descending untuk deals)
$prodResult = mysqli_query($conn, "SELECT * FROM products WHERE stok > 0 ORDER BY harga DESC LIMIT 50");
$products = [];
while ($r = mysqli_fetch_assoc($prodResult)) {
    $products[] = $r;
}

// Get all categories
$catResult = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_category");
$categories = [];
while ($r = mysqli_fetch_assoc($catResult)) {
    $categories[] = $r;
}

// Filter by price range if selected
$min_price = isset($_GET['min']) ? intval($_GET['min']) : 0;
$max_price = isset($_GET['max']) ? intval($_GET['max']) : 1000000000;

$filtered_products = array_filter($products, function($p) use ($min_price, $max_price) {
    return $p['harga'] >= $min_price && $p['harga'] <= $max_price;
});
?>
<!DOCTYPE html>
<html>
<head>
<title>Kubik - Special Deals</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base_url ?>/assets/css/theme.css">
</head>
<body>

<?php include 'layout/header.php'; ?>

<div class="container">
    <div style="margin: 40px 0; text-align: center;">
        <h1><i class="bi bi-lightning-fill" style="color: #00a7ff;"></i> Special Deals & Offers</h1>
        <p class="text-muted">Temukan produk dengan harga terbaik hari ini</p>
    </div>

    <!-- Price Filter -->
    <div style="margin-bottom: 40px; background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label class="form-label">Harga Minimum</label>
                <input type="number" id="minPrice" class="form-control" placeholder="0" value="<?= $min_price ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Harga Maksimum</label>
                <input type="number" id="maxPrice" class="form-control" placeholder="100000000" value="<?= $max_price ?>">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100" onclick="filterByPrice()" 
                        style="background: linear-gradient(90deg, #00a7ff, #00d1ff); border: none;">
                    Filter
                </button>
            </div>
            <div class="col-md-3">
                <a href="deals.php" class="btn btn-secondary w-100">Clear Filter</a>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div style="margin-bottom: 60px;">
        <h3>Available Deals (<?= count($filtered_products) ?>)</h3>
        
        <?php if (!empty($filtered_products)): ?>
            <div class="row">
                <?php foreach ($filtered_products as $product): ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="product-card h-100" style="border: 2px solid #00a7ff;">
                            <div style="position: relative;">
                                <img src="<?= $base_url ?>/assets/images/products/sample.jpg" class="img-fluid" alt="<?= htmlspecialchars($product['nama_product']) ?>">
                                <span class="badge bg-danger" style="position: absolute; top: 10px; right: 10px;">Hot Deal</span>
                            </div>
                            <div class="card-body">
                                <h6 class="product-title"><?= htmlspecialchars($product['nama_product']) ?></h6>
                                <div class="price" style="color: #00a7ff; font-weight: bold; font-size: 1.1rem;">
                                    Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                </div>
                                <div style="background: #e8f4fd; padding: 8px; border-radius: 4px; margin: 10px 0; font-size: 0.85rem; color: #0056b3;">
                                    <i class="bi bi-check-circle"></i> Limited Stock: <?= $product['stok'] ?>
                                </div>
                                <a href="detail.php?id=<?= $product['id_product'] ?>" class="btn btn-sm btn-primary w-100"
                                   style="background: linear-gradient(90deg, #00a7ff, #00d1ff); border: none; color: white;">
                                    <i class="bi bi-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; background: #f1f5f9; border-radius: 8px;">
                <p>Tidak ada deal dengan filter harga tersebut</p>
                <a href="deals.php" class="btn btn-primary btn-sm" style="background: linear-gradient(90deg, #00a7ff, #00d1ff); border: none;">
                    Lihat Semua Deals
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'layout/footer.php'; ?>

<script>
function filterByPrice() {
    const min = document.getElementById('minPrice').value;
    const max = document.getElementById('maxPrice').value;
    window.location.href = `?min=${min}&max=${max}`;
}
</script>

</body>
</html>

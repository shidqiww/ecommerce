<?php include "../customer/layout/header.php"; ?>

<!-- Top Carousel Hero -->
<section class="py-2">
  <div class="container">
    <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner rounded overflow-hidden shadow-sm">
        <?php
        // Get banners from folder
        $bannerDir = __DIR__ . '/../../assets/images/banners/';
        $bannerUrl = $base_url . '/assets/images/banners/';
        $banners = [];
        
        if (is_dir($bannerDir)) {
            $files = scandir($bannerDir);
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            foreach ($files as $file) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, $imageExtensions)) {
                    $banners[] = $file;
                }
            }
        }
        
        // Sort banners by name
        sort($banners);
        
        // If no banners found, use placeholders
        if (empty($banners)) {
            $banners = [
                'https://via.placeholder.com/1200x300/00a7ff/ffffff?text=SMART+WEARABLES+-+UP+TO+80%25+OFF',
                'https://via.placeholder.com/1200x300/764ba2/ffffff?text=GRAB+THE+BEST+DEALS+ON+SMARTPHONES',
                'https://via.placeholder.com/1200x300/00d1ff/ffffff?text=TOP+BRANDS+AND+DISCOUNTS'
            ];
            $isUrl = true;
        } else {
            $isUrl = false;
        }
        
        foreach ($banners as $index => $banner) {
            $bannerSrc = $isUrl ? $banner : $bannerUrl . $banner;
        ?>
        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
          <img src="<?= htmlspecialchars($bannerSrc) ?>" class="d-block w-100" alt="Banner <?= $index + 1 ?>" style="height: 250px; object-fit: cover;">
        </div>
        <?php } ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
</section>

<!-- Quick Categories -->
<section class="py-3 bg-white">
  <div class="container">
    <h5 class="mb-3 fw-bold"><i class="bi bi-tags"></i> Shop From Top Categories</h5>
    <div class="row g-3">
      <?php 
      $categoryIcons = [
        'Smartphone' => 'bi-phone',
        'Laptop' => 'bi-laptop',
        'Tablet' => 'bi-tablet',
        'Smartwatch' => 'bi-watch',
        'Accessories' => 'bi-headphones',
        'Camera' => 'bi-camera',
      ];
      
      foreach($data['categories'] as $k) { 
        $icon = $categoryIcons[$k['nama_category']] ?? 'bi-grid-1x2';
      ?>
      <div class="col-lg-2 col-md-3 col-sm-4 col-6">
        <a href="?category=<?= $k['id_category'] ?>" class="category-card text-center text-decoration-none d-block">
          <div class="category-box bg-light rounded-3 p-4 shadow-sm transition" style="cursor: pointer;">
            <div class="icon-box mb-2">
              <i class="bi <?= $icon ?> fs-2 text-primary"></i>
            </div>
            <h6 class="fw-bold mb-1" style="font-size: 0.9rem;"><?= htmlspecialchars($k['nama_category']) ?></h6>
            <small class="text-muted d-block">Jelajahi</small>
          </div>
        </a>
      </div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- Top Brands strip -->
<section class="py-4 bg-gradient">
  <div class="container-fluid px-3">
    <h5 class="mb-4 fw-bold" style="padding-left: 15px;"><i class="bi bi-star"></i> Top Electronics Brands</h5>
    <div class="brands-scroll" style="overflow-x: auto; overflow-y: hidden; scroll-behavior: smooth; padding-bottom: 15px;">
      <div style="display: flex; gap: 15px; padding: 0 15px; min-width: min-content;">
        <?php
        // Get brands from database
        $brandsQuery = mysqli_query($conn, "SELECT * FROM brands WHERE active=1 ORDER BY display_order ASC");
        
        // Icon mapping untuk konversi dari database ke emoji
        $iconMap = [
          'apple' => '🍎',
          'smartphone' => '📱',
          'circle' => '🔴',
          'lightning' => '⚡',
          'gamepad' => '🎮',
          'laptop' => '💻',
          'heart' => '❤️',
          'star' => '⭐',
          'fire' => '🔥',
          'gift' => '🎁',
          'truck' => '🚚',
          'camera' => '📷',
        ];
        
        if (mysqli_num_rows($brandsQuery) > 0) {
          while ($brand = mysqli_fetch_assoc($brandsQuery)) {
            $icon = $iconMap[$brand['icon']] ?? '⭐';
        ?>
        <a href="<?= $base_url ?>/customer/brands.php?brand=<?= urlencode($brand['nama_brand']) ?>" 
           class="brand-card text-decoration-none" 
           style="flex-shrink: 0; width: 160px;">
          <div class="brand-box rounded-3 shadow-sm p-4 text-center h-100" style="background: white; cursor: pointer; border: 2px solid transparent; transition: all 0.3s ease; display: flex; flex-direction: column; justify-content: center;">
            <div class="brand-icon mb-2" style="font-size: 3rem; transition: transform 0.3s ease;">
              <?= $icon ?>
            </div>
            <h6 class="fw-bold mb-1" style="font-size: 0.95rem;"><?= htmlspecialchars($brand['nama_brand']) ?></h6>
            <span class="badge bg-danger mb-2 d-block" style="font-size: 0.7rem;"><?= htmlspecialchars($brand['discount']) ?></span>
            <small class="text-muted" style="font-size: 0.8rem;">Belanja →</small>
          </div>
        </a>
        <?php
          }
        } else {
          echo '<p class="text-muted">Belum ada brand</p>';
        }
        ?>
      </div>
    </div>
  </div>
</section>

<style>
  .brands-scroll::-webkit-scrollbar {
    height: 6px;
  }
  
  .brands-scroll::-webkit-scrollbar-track {
    background: transparent;
  }
  
  .brands-scroll::-webkit-scrollbar-thumb {
    background: #00a7ff;
    border-radius: 3px;
  }
  
  .brands-scroll::-webkit-scrollbar-thumb:hover {
    background: #0088cc;
  }
  
  .brand-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 167, 255, 0.2) !important;
    border-color: #00a7ff !important;
  }
  
  .brand-card:hover .brand-icon {
    transform: scale(1.15) rotate(5deg);
  }
  
  .bg-gradient {
    background: linear-gradient(135deg, #f5f7fa 0%, #f0f4ff 100%);
  }
</style>

<style>
  .bg-gradient {
    background: linear-gradient(135deg, #f5f7fa 0%, #f0f4ff 100%);
  }
  
  .category-box, .brand-box {
    transition: all 0.3s ease;
  }
  
  .category-box:hover, .brand-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 167, 255, 0.15) !important;
    border-color: #00a7ff !important;
  }
  
  .transition {
    transition: all 0.3s ease;
  }
</style>

<!-- Featured products -->
<section id="featured-section" class="featured-products py-3">
  <div class="container">
    <h5 class="mb-3 fw-bold">Grab the best deal on Smartphones</h5>
    <div class="row g-3">
      <?php foreach(array_slice($data['featured'], 0, 6) as $p) { ?>
      <div class="col-lg-2 col-md-4 col-sm-6">
        <?php $imgPath = $base_url . "/assets/images/products/" . $p['foto'];
              $fsPath = $_SERVER['DOCUMENT_ROOT'] . $base_url . "/assets/images/products/" . $p['foto']; ?>
        <div class="product-card card h-100 border-0 shadow-sm text-center">
          <img src="<?= (file_exists($fsPath) && filesize($fsPath) > 0) ? $imgPath : $base_url . '/assets/images/ui/placeholder-product.svg' ?>" alt="<?= htmlspecialchars($p['nama_product']) ?>" class="product-thumb mx-auto mt-2" loading="lazy">
          <div class="card-body py-2">
            <h6 class="product-title text-truncate mb-1" style="font-size: 0.9rem;"><?= $p['nama_product'] ?></h6>
            <p class="price mb-1" style="font-size: 0.85rem;">Rp <?= number_format($p['harga']) ?></p>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- All Products -->
<section id="products" class="all-products py-3">
  <div class="container">
    <h5 class="mb-3 fw-bold">All Products</h5>
    <div class="row g-3">
      <?php foreach($data['products'] as $p) { ?>
      <div class="col-xl-3 col-lg-4 col-md-6">
        <?php $imgPath = $base_url . "/assets/images/products/" . $p['foto'];
              $fsPath = $_SERVER['DOCUMENT_ROOT'] . $base_url . "/assets/images/products/" . $p['foto']; ?>
        <div class="card product-card h-100 border-0 shadow-sm">
          <img src="<?= (file_exists($fsPath) && filesize($fsPath) > 0) ? $imgPath : $base_url . '/assets/images/ui/placeholder-product.svg' ?>" class="product-thumb card-img-top" alt="<?= htmlspecialchars($p['nama_product']) ?>" loading="lazy">
          <div class="card-body py-2">
            <h6 class="product-title mb-1 text-truncate" style="font-size: 0.9rem;"><?= $p['nama_product'] ?></h6>
            <p class="price mb-1" style="font-size: 0.85rem;">Rp <?= number_format($p['harga']) ?></p>
            <div class="d-flex align-items-center mb-2">
              <span class="star-rating me-2">
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                <i class="bi bi-star<?= $i <= round($p['avg_rating']) ? '-fill' : '' ?> text-warning" style="font-size: 0.8rem;"></i>
                <?php } ?>
              </span>
              <small class="text-muted" style="font-size: 0.75rem;">(<?= number_format($p['avg_rating'], 1) ?>)</small>
            </div>
            <div class="d-flex gap-1">
              <a href="detail.php?id=<?= $p['id_product'] ?>" class="btn btn-outline-success btn-sm flex-fill" style="font-size: 0.75rem;">Lihat</a>
              <form method="POST" action="../customer/cart_add.php" class="d-inline">
                <input type="hidden" name="id_product" value="<?= $p['id_product'] ?>">
                <input type="hidden" name="qty" value="1">
                <button class="btn btn-primary btn-sm" style="padding: 0.25rem 0.5rem;"><i class="bi bi-cart-plus"></i></button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>

<?php include "../customer/layout/footer.php"; ?>

<script>
  // minimal enhancements kept; carousel handled by bootstrap
  (function(){
    // placeholder for future interactions
  })();
</script>
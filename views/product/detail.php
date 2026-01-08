<?php 
// Get data from controller
$p = $data['product'] ?? [];
$reviews = $data['reviews'] ?? [];
$avg_rating = $data['avg_rating'] ?? 0;
$total_reviews = $data['total_reviews'] ?? 0;
$related = $data['related'] ?? [];
?>

<?php include dirname(__DIR__, 2) . "/customer/layout/header.php"; ?>

<nav aria-label="breadcrumb" class="py-2">
  <div class="container">
    <ol class="breadcrumb mb-0" style="font-size: 0.9rem;">
      <li class="breadcrumb-item"><a href="<?= $base_url ?>/customer/index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= $base_url ?>/customer/index.php">Shop</a></li>
      <li class="breadcrumb-item active"><?= htmlspecialchars($p['nama_product'] ?? 'Detail') ?></li>
    </ol>
  </div>
</nav>

<?php if (!empty($p)) { ?>

<section class="product-detail py-4">
  <div class="container">
    <div class="row g-4">
      <!-- Thumbnail Sidebar -->
      <div class="col-lg-1">
        <div class="gallery-thumbs d-flex flex-column gap-1">
          <?php
          $thumbs = [];
          $thumbs[] = $p['foto'] ?? '';
          if (!empty($p['gallery'])) {
              $g = explode(',', $p['gallery']);
              foreach ($g as $gimg) {
                  $gimg = trim($gimg);
                  if ($gimg) $thumbs[] = $gimg;
              }
          }
          $thumbs = array_slice($thumbs, 0, 5);
          foreach ($thumbs as $i => $t) {
              if (empty($t)) continue;
              $tFs = $_SERVER['DOCUMENT_ROOT'] . $base_url . "/assets/images/products/" . $t;
              $tUrl = (file_exists($tFs) && filesize($tFs) > 0) ? $base_url . "/assets/images/products/" . $t : $base_url . '/assets/images/ui/placeholder-product.svg';
          ?>
          <img src="<?= $tUrl ?>" onclick="document.getElementById('mainProductImg').src='<?= $tUrl ?>'" alt="thumb-<?= $i ?>" role="button" loading="lazy" style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px; cursor: pointer; border: 2px solid <?= $i === 0 ? '#00a7ff' : 'transparent' ?>; transition: all 0.2s;" class="thumbnail-item">
          <?php } ?>
        </div>
      </div>

      <!-- Main Preview -->
      <div class="col-lg-4">
        <div class="product-gallery" style="position: sticky; top: 20px;">
          <!-- Preview Image -->
          <div class="gallery-main" style="background: #f8f9fa; border-radius: 10px; padding: 15px; display: flex; align-items: center; justify-content: center; min-height: 300px;">
            <?php $imgPath = $base_url . "/assets/images/products/" . ($p['foto'] ?? '');
                  $fsPath = $_SERVER['DOCUMENT_ROOT'] . $base_url . "/assets/images/products/" . ($p['foto'] ?? ''); ?>
            <img id="mainProductImg" src="<?= (file_exists($fsPath) && filesize($fsPath) > 0) ? $imgPath : $base_url . '/assets/images/ui/placeholder-product.svg' ?>" alt="<?= htmlspecialchars($p['nama_product'] ?? 'Product') ?>" loading="lazy" style="max-width: 100%; max-height: 280px; object-fit: contain;">
          </div>
          
          <!-- Rating -->
          <div class="d-flex align-items-center gap-2 mt-2">
            <div class="star-rating">
              <?php for ($i = 1; $i <= 5; $i++) { ?>
                <i class="bi bi-star<?= $i <= round($avg_rating) ? '-fill' : '' ?> text-warning" style="font-size: 0.9rem;"></i>
              <?php } ?>
            </div>
            <span class="fw-bold" style="font-size: 0.95rem;"><?= number_format($avg_rating, 1) ?></span>
            <span class="text-muted" style="font-size: 0.85rem;">| <?= $total_reviews ?> review</span>
          </div>
        </div>
      </div>

      <!-- Product Info -->
      <div class="col-lg-5">
        <div class="product-info-card" style="background: white; padding: 15px; border-radius: 8px;">
          <!-- Title -->
          <h3 class="fw-bold mb-2" style="font-size: 1.3rem; line-height: 1.3;"><?= htmlspecialchars($p['nama_product'] ?? 'Produk') ?></h3>
          
          <!-- Price -->
          <div class="mb-2">
            <div style="display: flex; align-items: center; gap: 8px;">
              <h4 class="text-primary fw-bold mb-0" style="font-size: 1.5rem;">Rp <?= number_format($p['harga'] ?? 0) ?></h4>
              <?php if (!empty($p['harga_old']) && $p['harga_old'] > $p['harga']) { ?>
                <span style="text-decoration: line-through; color: #999; font-size: 0.85rem;">Rp <?= number_format($p['harga_old']) ?></span>
                <span class="badge bg-danger" style="font-size: 0.7rem;">-<?= round((1 - $p['harga'] / $p['harga_old']) * 100) ?>%</span>
              <?php } ?>
            </div>
          </div>

          <!-- Stock -->
          <div class="mb-2 p-2 bg-light rounded" style="font-size: 0.85rem;">
            <span class="text-muted">Stok: </span><span class="fw-bold"><?= intval($p['stok'] ?? 0) ?> unit</span>
          </div>

          <!-- Description -->
          <p class="text-muted mb-2" style="font-size: 0.85rem;"><?= htmlspecialchars(substr($p['deskripsi'] ?? '', 0, 100)) ?>...</p>

          <!-- Quantity Selector -->
          <div class="mb-2">
            <label class="text-muted small mb-1 d-block" style="font-size: 0.8rem;">Jumlah</label>
            <div class="d-flex align-items-center gap-2">
              <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('qty').value = Math.max(1, parseInt(document.getElementById('qty').value) - 1)" style="padding: 3px 6px; font-size: 0.8rem;">−</button>
              <input id="qty" type="number" value="1" min="1" class="form-control form-control-sm text-center" style="width: 45px; padding: 3px; font-size: 0.8rem;">
              <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('qty').value = parseInt(document.getElementById('qty').value) + 1" style="padding: 3px 6px; font-size: 0.8rem;">+</button>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="d-grid gap-2 mb-2">
            <form method="POST" action="<?= $base_url ?>/customer/cart_add.php" onsubmit="document.getElementById('cart_qty').value = document.getElementById('qty').value;">
              <input type="hidden" name="id_product" value="<?= $p['id_product'] ?? 0 ?>">
              <input type="hidden" name="qty" id="cart_qty" value="1">
              <button class="btn btn-primary btn-sm w-100" type="submit" style="background: linear-gradient(90deg, #00a7ff, #00d1ff); border: none; padding: 6px; font-size: 0.85rem;">
                <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
              </button>
            </form>

            <form method="POST" action="<?= $base_url ?>/customer/checkout.php" onsubmit="document.querySelector('input[data-buynow-qty]').value = document.getElementById('qty').value;">
              <input type="hidden" name="id_product" value="<?= $p['id_product'] ?? 0 ?>">
              <input type="hidden" name="qty" value="1" data-buynow-qty>
              <button class="btn btn-outline-primary btn-sm w-100" type="submit" style="padding: 6px; font-size: 0.85rem;">
                <i class="bi bi-bolt"></i> Beli Sekarang
              </button>
            </form>
          </div>

          <!-- Additional Info -->
          <div class="border-top pt-2 mt-2">
            <div class="row text-center" style="font-size: 0.8rem;">
              <div class="col">
                <i class="bi bi-truck text-primary" style="font-size: 1rem;"></i>
                <div class="fw-bold" style="font-size: 0.75rem;">Pengiriman</div>
                <small class="text-muted" style="font-size: 0.7rem;">2-4 hari kerja</small>
              </div>
              <div class="col">
                <i class="bi bi-arrow-counterclockwise text-primary" style="font-size: 1rem;"></i>
                <div class="fw-bold" style="font-size: 0.75rem;">Pengembalian</div>
                <small class="text-muted" style="font-size: 0.7rem;">30 hari</small>
              </div>
              <div class="col">
                <i class="bi bi-shield-check text-primary" style="font-size: 1rem;"></i>
                <div class="fw-bold" style="font-size: 0.75rem;">Jamin Aman</div>
                <small class="text-muted" style="font-size: 0.7rem;">100% original</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Specifications & Reviews Tabs -->
<section class="py-4 bg-light">
  <div class="container">
    <ul class="nav nav-tabs mb-4" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab">Spesifikasi</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">Rating & Review (<?= $total_reviews ?>)</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="faq-tab" data-bs-toggle="tab" data-bs-target="#faq" type="button" role="tab">FAQ</button>
      </li>
    </ul>

    <div class="tab-content">
      <!-- Specifications Tab -->
      <div class="tab-pane fade show active" id="specs" role="tabpanel">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h5 class="mb-3 fw-bold">Spesifikasi Produk</h5>
            <p class="text-muted"><?= nl2br(htmlspecialchars($p['spesifikasi'] ?? 'Spesifikasi belum tersedia.')) ?></p>
          </div>
        </div>
      </div>

      <!-- Reviews Tab -->
      <div class="tab-pane fade" id="reviews" role="tabpanel">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="fw-bold mb-0">Rating & Review</h5>
              <?php if (isset($_SESSION['id_user'])) { ?>
              <a href="#add-review" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addReviewModal">Tulis Review</a>
              <?php } else { ?>
              <a href="<?= $base_url ?>/auth/login.php" class="btn btn-primary btn-sm">Login untuk Review</a>
              <?php } ?>
            </div>

            <?php if (!empty($reviews)) { ?>
              <div class="row g-3">
                <?php foreach ($reviews as $review) { ?>
                <div class="col-12 border-bottom pb-3 mb-3">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="star-rating">
                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                          <i class="bi bi-star<?= $i <= ($review['rating'] ?? 0) ? '-fill' : '' ?> text-warning" style="font-size: 0.85rem;"></i>
                        <?php } ?>
                      </div>
                      <h6 class="fw-bold mb-1"><?= htmlspecialchars($review['username'] ?? 'Reviewer') ?></h6>
                      <p class="text-muted small mb-2"><?= htmlspecialchars(substr($review['review'] ?? '', 0, 200)) ?></p>
                      <small class="text-muted">Posted <?= date('d M Y', strtotime($review['tanggal'] ?? 'now')) ?></small>
                    </div>
                  </div>
                </div>
                <?php } ?>
              </div>
            <?php } else { ?>
              <div class="alert alert-info">Belum ada review. Jadilah yang pertama review produk ini!</div>
            <?php } ?>
          </div>
        </div>
      </div>

      <!-- FAQ Tab -->
      <div class="tab-pane fade" id="faq" role="tabpanel">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h5 class="mb-3 fw-bold">Pertanyaan Umum</h5>
            <div class="accordion" id="faqAccordion">
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    Berapa lama pengiriman?
                  </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Pengiriman standar adalah 2-4 hari kerja tergantung lokasi Anda.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    Apakah produk original?
                  </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Ya, semua produk kami adalah 100% original dan resmi.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    Bagaimana proses pengembalian?
                  </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Anda punya 30 hari untuk mengembalikan produk jika tidak puas. Hubungi customer service untuk proses lebih lanjut.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Products Section -->
<section class="py-4">
  <div class="container">
    <h3 class="fw-bold mb-4">Produk Terkait</h3>
    <div class="row g-3">
      <?php foreach(array_slice($related ?? [], 0, 4) as $r) { ?>
      <div class="col-lg-3 col-md-6">
        <div class="card product-card h-100 border-0 shadow-sm">
          <?php $rImg = $base_url . "/assets/images/products/" . ($r['foto'] ?? '');
                $rFs = $_SERVER['DOCUMENT_ROOT'] . $base_url . "/assets/images/products/" . ($r['foto'] ?? ''); ?>
          <img src="<?= (file_exists($rFs) && filesize($rFs) > 0) ? $rImg : $base_url . '/assets/images/ui/placeholder-product.svg' ?>" class="card-img-top" alt="<?= htmlspecialchars($r['nama_product'] ?? '') ?>" loading="lazy" style="height: 180px; object-fit: contain; background-color: #f8f9fa;">
          <div class="card-body">
            <h6 class="fw-bold mb-1 text-truncate"><?= htmlspecialchars($r['nama_product'] ?? '') ?></h6>
            <p class="text-primary fw-bold mb-2" style="font-size: 1.1rem;">Rp <?= number_format($r['harga'] ?? 0) ?></p>
            <div class="d-flex align-items-center mb-2">
              <span class="star-rating me-2">
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                <i class="bi bi-star<?= $i <= round($r['avg_rating'] ?? 0) ? '-fill' : '' ?> text-warning" style="font-size: 0.8rem;"></i>
                <?php } ?>
              </span>
              <small class="text-muted">(<?= number_format($r['avg_rating'] ?? 0, 1) ?>)</small>
            </div>
            <div class="d-flex gap-2">
              <a href="<?= $base_url ?>/customer/detail.php?id=<?= $r['id_product'] ?>" class="btn btn-outline-primary btn-sm flex-fill">Lihat</a>
              <form method="POST" action="<?= $base_url ?>/customer/cart_add.php" class="d-inline flex-grow-1">
                <input type="hidden" name="id_product" value="<?= $r['id_product'] ?>">
                <input type="hidden" name="qty" value="1">
                <button class="btn btn-primary btn-sm w-100"><i class="bi bi-cart-plus"></i></button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- Add Review Modal -->
<?php if (isset($_SESSION['id_user'])) { ?>
<div class="modal fade" id="addReviewModal" tabindex="-1" aria-labelledby="addReviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addReviewModalLabel">Tulis Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="<?= $base_url ?>/customer/add_review.php">
        <input type="hidden" name="id_product" value="<?= $p['id_product'] ?? 0 ?>">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Rating</label>
            <div class="d-flex gap-2">
              <?php for ($i = 1; $i <= 5; $i++) { ?>
              <input type="radio" name="rating" value="<?= $i ?>" id="rating<?= $i ?>" class="btn-check" required>
              <label class="btn btn-outline-warning" for="rating<?= $i ?>" style="cursor: pointer;">
                <i class="bi bi-star-fill"></i> <?= $i ?>
              </label>
              <?php } ?>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Review</label>
            <textarea name="review" class="form-control" rows="4" placeholder="Tulis review Anda..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Kirim Review</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php } ?>

<script>
// Thumbnail click effect
document.querySelectorAll('.thumbnail-item').forEach((thumb, index) => {
  thumb.addEventListener('click', function() {
    document.querySelectorAll('.thumbnail-item').forEach(t => t.style.borderColor = 'transparent');
    this.style.borderColor = '#00a7ff';
  });
});

// Update qty when using +/- buttons
document.querySelectorAll('input[type="number"]').forEach(input => {
  input.addEventListener('change', function() {
    document.getElementById('cart_qty').value = this.value;
  });
});
</script>

<?php include dirname(__DIR__, 2) . "/customer/layout/footer.php"; ?>

<?php } else { ?>
<div class="container py-5">
  <div class="alert alert-danger text-center">
    <i class="bi bi-exclamation-triangle"></i> Produk tidak ditemukan.
  </div>
</div>
<?php } ?>

<?php
include "../config/database.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "layout/header.php";

$id_user = $_SESSION['id_user'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id_user'"));
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE id_user='$id_user'"));
$total_spent = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM orders WHERE id_user='$id_user'"))['total'] ?? 0;
$addresses = mysqli_query($conn, "SELECT * FROM alamat WHERE id_user='$id_user' ORDER BY id_alamat DESC");
$wishlist_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM wishlist WHERE id_user='$id_user'"));

// Get recent orders
$recent_orders = mysqli_query($conn, "SELECT * FROM orders WHERE id_user='$id_user' ORDER BY tanggal_order DESC LIMIT 5");
?>

<div class="container py-5" style="min-height: 100vh;">
  <!-- Success/Error Messages -->
  <?php if (isset($_SESSION['success'])) { ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 2rem;">
    <i class="bi bi-check-circle"></i> <?= $_SESSION['success'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php unset($_SESSION['success']); 
  } ?>

  <?php if (isset($_SESSION['error'])) { ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 2rem;">
    <i class="bi bi-exclamation-circle"></i> <?= $_SESSION['error'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php unset($_SESSION['error']); 
  } ?>

  <!-- Header Section -->
  <div style="background: linear-gradient(135deg, #2a2a2e 0%, #1f1f23 100%); border-radius: 12px; padding: 2.5rem; margin-bottom: 2.5rem; color: white;">
    <div class="row align-items-center g-4">
      <!-- Avatar & Basic Info -->
      <div class="col-auto">
        <div style="width: 120px; height: 120px; background: linear-gradient(135deg, #00a7ff, #00d1ff); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: bold; border: 4px solid rgba(255,255,255,0.1);">
          <?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?>
        </div>
      </div>
      <div class="col-auto">
        <h2 class="mb-1" style="font-weight: 700;"><?= htmlspecialchars($user['username']) ?></h2>
        <p style="color: #a0aec0; margin-bottom: 0.5rem;"><?= htmlspecialchars($user['email'] ?? '-') ?></p>
        <small style="color: #718096;">Pelanggan sejak <?= date('d M Y', strtotime($user['tgl_buat'] ?? date('Y-m-d'))) ?></small>
      </div>
      <div class="col-md ms-auto">
        <div class="d-flex gap-2">
          <button class="btn" style="background: #00a7ff; color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 6px; font-weight: 600;" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            <i class="bi bi-pencil"></i> Edit Profil
          </button>
          <a href="../auth/logout.php" class="btn" style="background: rgba(255,255,255,0.1); color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 6px; font-weight: 600;">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #00a7ff;">
        <div class="card-body text-center">
          <i class="bi bi-receipt" style="font-size: 2rem; color: #00a7ff;"></i>
          <p class="text-muted mt-2 mb-1">Total Pesanan</p>
          <h4 class="fw-bold" style="color: #00a7ff;"><?= $total_orders ?></h4>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #00d1ff;">
        <div class="card-body text-center">
          <i class="bi bi-bag-check" style="font-size: 2rem; color: #00d1ff;"></i>
          <p class="text-muted mt-2 mb-1">Total Belanja</p>
          <h4 class="fw-bold" style="color: #00d1ff;">Rp <?= number_format($total_spent) ?></h4>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #764ba2;">
        <div class="card-body text-center">
          <i class="bi bi-heart" style="font-size: 2rem; color: #764ba2;"></i>
          <p class="text-muted mt-2 mb-1">Wishlist</p>
          <h4 class="fw-bold" style="color: #764ba2;"><?= $wishlist_count ?></h4>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b;">
        <div class="card-body text-center">
          <i class="bi bi-geo-alt" style="font-size: 2rem; color: #f59e0b;"></i>
          <p class="text-muted mt-2 mb-1">Alamat</p>
          <h4 class="fw-bold" style="color: #f59e0b;"><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM alamat WHERE id_user='$id_user'")) ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabs Navigation -->
  <div style="border-bottom: 2px solid #e5e7eb;">
    <ul class="nav nav-tabs" role="tablist" style="border-bottom: none;">
      <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab" style="color: #6b7280; border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem;">
          <i class="bi bi-receipt"></i> Pesanan
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="addresses-tab" data-bs-toggle="tab" data-bs-target="#addresses" type="button" role="tab" style="color: #6b7280; border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem;">
          <i class="bi bi-geo-alt"></i> Alamat
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="wishlist-tab" data-bs-toggle="tab" data-bs-target="#wishlist" type="button" role="tab" style="color: #6b7280; border: none; border-bottom: 3px solid transparent; padding: 1rem 1.5rem;">
          <i class="bi bi-heart"></i> Wishlist
        </button>
      </li>
    </ul>
  </div>

  <!-- Tab Content -->
  <div class="tab-content mt-4">
    <!-- Orders Tab -->
    <div class="tab-pane fade show active" id="orders" role="tabpanel">
      <?php if (mysqli_num_rows($recent_orders) > 0) { 
        mysqli_data_seek($recent_orders, 0);
      ?>
      <div class="row g-3">
        <?php while ($order = mysqli_fetch_assoc($recent_orders)) {
          $status_colors = [
            'Pending' => ['bg' => '#ef4444', 'label' => 'Menunggu Pembayaran'],
            'Diproses' => ['bg' => '#f59e0b', 'label' => 'Sedang Diproses'],
            'Dikirim' => ['bg' => '#3b82f6', 'label' => 'Sedang Dikirim'],
            'Selesai' => ['bg' => '#10b981', 'label' => 'Selesai']
          ];
          $status_info = $status_colors[$order['status']] ?? ['bg' => '#6b7280', 'label' => $order['status']];
        ?>
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm" style="transition: all 0.2s ease;">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <h6 class="mb-1" style="font-weight: 700;">Pesanan #<?= $order['id_order'] ?></h6>
                  <small class="text-muted"><?= date('d M Y', strtotime($order['tanggal_order'])) ?></small>
                </div>
                <span class="badge" style="background: <?= $status_info['bg'] ?>; color: white; padding: 0.5rem 0.75rem; border-radius: 4px; font-size: 0.75rem;">
                  <?= $status_info['label'] ?>
                </span>
              </div>
              <div style="padding: 1rem 0; border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb;">
                <h5 class="fw-bold" style="color: #00a7ff; margin-bottom: 0;">Rp <?= number_format($order['total']) ?></h5>
              </div>
              <div class="mt-3">
                <a href="riwayat_pesanan.php?id=<?= $order['id_order'] ?>" class="btn btn-sm" style="background: #00a7ff; color: white; border: none;">
                  <i class="bi bi-eye"></i> Lihat Detail
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
      <?php } else { ?>
      <div class="alert alert-info" style="background: #dbeafe; border: 1px solid #93c5fd; color: #1e40af; padding: 1.5rem; border-radius: 8px;">
        <i class="bi bi-info-circle"></i> Anda belum memiliki pesanan. 
        <a href="<?= $base_url ?>/customer/index.php" class="fw-bold" style="color: #1e40af;">Mulai berbelanja sekarang</a>
      </div>
      <?php } ?>
    </div>

    <!-- Addresses Tab -->
    <div class="tab-pane fade" id="addresses" role="tabpanel">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Alamat Pengiriman</h5>
        <button class="btn" style="background: #00a7ff; color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#addAddressModal">
          <i class="bi bi-plus-circle"></i> Tambah Alamat
        </button>
      </div>

      <?php 
      $address_count = mysqli_num_rows($addresses);
      if ($address_count > 0) { 
        mysqli_data_seek($addresses, 0);
      ?>
      <div class="row g-3">
        <?php while ($addr = mysqli_fetch_assoc($addresses)) { ?>
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm profile-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <h6 class="fw-bold mb-1"><?= htmlspecialchars($addr['nama_alamat']) ?></h6>
                  <i class="bi bi-geo-alt" style="color: #f59e0b;"></i>
                </div>
                <div class="d-flex gap-2">
                  <button class="btn btn-sm" style="background: #3b82f6; color: white; border: none; padding: 0.4rem 0.8rem;" data-bs-toggle="modal" data-bs-target="#editAddressModal" 
                          onclick="fillAddressForm(<?= $addr['id_alamat'] ?>, '<?= htmlspecialchars($addr['nama_alamat']) ?>', '<?= htmlspecialchars(addslashes($addr['alamat'])) ?>', '<?= htmlspecialchars($addr['telepon'] ?? '') ?>')">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button class="btn btn-sm" style="background: #ef4444; color: white; border: none; padding: 0.4rem 0.8rem;" onclick="if(confirm('Hapus alamat ini?')) window.location.href='<?= $base_url ?>/customer/cart.php'">
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </div>
              <p class="text-muted mb-2" style="line-height: 1.6;"><?= htmlspecialchars($addr['alamat']) ?></p>
              <div style="padding-top: 1rem; border-top: 1px solid #e5e7eb;">
                <small class="text-muted"><i class="bi bi-telephone"></i> <?= htmlspecialchars($addr['telepon'] ?? '-') ?></small>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
      <?php } else { ?>
      <div class="alert alert-info" style="background: #dbeafe; border: 1px solid #93c5fd; color: #1e40af; padding: 1.5rem; border-radius: 8px;">
        <i class="bi bi-info-circle"></i> Anda belum memiliki alamat. 
        <button class="btn btn-sm fw-bold" style="background: #1e40af; color: white; border: none;" data-bs-toggle="modal" data-bs-target="#addAddressModal">
          Tambah Alamat Sekarang
        </button>
      </div>
      <?php } ?>
    </div>

    <!-- Wishlist Tab -->
    <div class="tab-pane fade" id="wishlist" role="tabpanel">
      <?php 
      $wishlist_query = mysqli_query($conn, "SELECT p.*, w.id_wishlist FROM wishlist w JOIN products p ON w.id_product = p.id_product WHERE w.id_user='$id_user'");
      $wishlist_count = mysqli_num_rows($wishlist_query);
      
      if ($wishlist_count > 0) {
      ?>
      <div class="row g-3">
        <?php while ($wish = mysqli_fetch_assoc($wishlist_query)) { 
          $imgPath = $base_url . "/assets/images/products/" . $wish['foto'];
          $fsPath = $_SERVER['DOCUMENT_ROOT'] . $base_url . "/assets/images/products/" . $wish['foto'];
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card h-100 border-0 shadow-sm profile-card">
            <div style="height: 180px; background-color: #f8f9fa; border-radius: 8px 8px 0 0; display: flex; align-items: center; justify-content: center;">
              <img src="<?= (file_exists($fsPath) && filesize($fsPath) > 0) ? $imgPath : $base_url . '/assets/images/ui/placeholder-product.svg' ?>" alt="<?= htmlspecialchars($wish['nama_product']) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
            <div class="card-body d-flex flex-column">
              <h6 class="fw-bold mb-1 text-truncate" style="flex-grow: 1;"><?= htmlspecialchars($wish['nama_product']) ?></h6>
              <p class="fw-bold mb-3" style="color: #00a7ff; font-size: 1.1rem;">Rp <?= number_format($wish['harga']) ?></p>
              <div class="d-flex gap-2">
                <a href="<?= $base_url ?>/customer/detail.php?id=<?= $wish['id_product'] ?>" class="btn btn-sm flex-fill" style="background: #3b82f6; color: white; border: none;">
                  <i class="bi bi-eye"></i>
                </a>
                <form method="POST" action="<?= $base_url ?>/customer/remove_wishlist.php" style="flex: 1;">
                  <input type="hidden" name="id_wishlist" value="<?= $wish['id_wishlist'] ?>">
                  <button class="btn btn-sm w-100" style="background: #ef4444; color: white; border: none;">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
      <?php } else { ?>
      <div class="alert alert-info" style="background: #dbeafe; border: 1px solid #93c5fd; color: #1e40af; padding: 1.5rem; border-radius: 8px;">
        <i class="bi bi-info-circle"></i> Wishlist Anda kosong. 
        <a href="<?= $base_url ?>/customer/index.php" class="fw-bold" style="color: #1e40af;">Mulai berbelanja sekarang</a>
      </div>
      <?php } ?>
    </div>
  </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
        <h5 class="modal-title" id="editProfileModalLabel"><i class="bi bi-pencil-square"></i> Edit Profil</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="profile_update.php">
        <div class="modal-body">
          <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                <i class="bi bi-person"></i> Informasi Dasar
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                <i class="bi bi-shield-lock"></i> Keamanan
              </button>
            </li>
          </ul>

          <div class="tab-content">
            <!-- Tab 1: Info Dasar -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">
              <div class="mb-3">
                <label class="form-label fw-bold">Username</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                <small class="text-muted">Username tidak bisa diubah</small>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="nama@email.com">
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" placeholder="Masukkan nama lengkap Anda">
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold">Nomor Telepon</label>
                <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx">
              </div>
            </div>

            <!-- Tab 2: Keamanan -->
            <div class="tab-pane fade" id="security" role="tabpanel">
              <div class="mb-3">
                <label class="form-label fw-bold">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password baru">
                <small class="text-muted">Minimal 6 karakter</small>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bold">Konfirmasi Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi password baru">
              </div>
              <div class="alert alert-warning" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <small>Password hanya bisa diubah dengan password baru yang kuat. Gunakan kombinasi huruf, angka, dan simbol.</small>
              </div>
            </div>
          </div>
        </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addAddressModalLabel">Tambah Alamat Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="profile_update.php">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Alamat</label>
            <input type="text" name="nama_alamat" class="form-control" placeholder="Contoh: Rumah, Kantor" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" rows="3" placeholder="Jalan, No. Rumah, Kota, Provinsi" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="tel" name="telepon" class="form-control" placeholder="Contoh: 08123456789" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="add_address" class="btn btn-primary">Tambah Alamat</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Address Modal -->
<div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editAddressModalLabel">Edit Alamat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="profile_update.php">
        <div class="modal-body">
          <input type="hidden" id="edit_id_alamat" name="id_alamat" value="">
          <div class="mb-3">
            <label class="form-label">Nama Alamat</label>
            <input type="text" id="edit_nama_alamat" name="nama_alamat" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea id="edit_alamat" name="alamat" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="tel" id="edit_telepon" name="telepon" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="edit_address" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function fillAddressForm(id, nama, alamat, telepon) {
  document.getElementById('edit_id_alamat').value = id;
  document.getElementById('edit_nama_alamat').value = nama;
  document.getElementById('edit_alamat').value = alamat;
  document.getElementById('edit_telepon').value = telepon;
}
</script>

<?php include "layout/footer.php"; ?>

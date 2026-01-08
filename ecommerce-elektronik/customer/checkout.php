<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "layout/header.php";

$id_user = $_SESSION['id_user'];

// Support direct purchase from product detail page
$data = null;
$total = 0;
$is_direct_purchase = false;

// Check if direct purchase (from detail.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_product'])) {
    $is_direct_purchase = true;
    $id_product = intval($_POST['id_product']);
    $qty = intval($_POST['qty'] ?? 1);
    
    // Get product info
    $productQuery = mysqli_query($conn, 
        "SELECT id_product, nama_product, harga FROM products WHERE id_product='$id_product'");
    
    if ($productQuery && mysqli_num_rows($productQuery) > 0) {
        $product = mysqli_fetch_assoc($productQuery);
        
        // Create temporary cart array for direct purchase
        $data = [
            [
                'id_product' => $product['id_product'],
                'nama_product' => $product['nama_product'],
                'harga' => $product['harga'],
                'qty' => $qty
            ]
        ];
        
        $total = $product['harga'] * $qty;
    } else {
        // Product tidak ditemukan, redirect ke home
        header("Location: index.php");
        exit;
    }
} else {
    // Normal checkout from cart
    $cartQuery = mysqli_query($conn,
        "SELECT cart.*, products.nama_product, products.harga
         FROM cart
         JOIN products ON cart.id_product = products.id_product
         WHERE cart.id_user='$id_user'"
    );
    
    $data = [];
    while ($row = mysqli_fetch_assoc($cartQuery)) {
        $subtotal = $row['harga'] * $row['qty'];
        $total += $subtotal;
        $data[] = $row;
    }
    
    // Jika cart kosong, redirect ke home
    if (empty($data)) {
        header("Location: index.php");
        exit;
    }
}
?>

 <div class="container py-3 compact-checkout">
 <h5 class="mb-3" style="text-align:center"><i class="bi bi-receipt"></i> Checkout Pesanan Anda</h5>

 <!-- Stepper Navigation -->
 <div class="checkout-stepper mb-4">
   <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;max-width:800px;margin:0 auto;">
     <button type="button" class="btn btn-sm stepper-btn active" data-step="1" style="width: 100%; background: #00a7ff; color: white; border: none;padding:10px;">
       <i class="bi bi-cart3"></i> Keranjang
     </button>
     <button type="button" class="btn btn-sm stepper-btn" data-step="2" style="width: 100%; background: #e9ecef; color: #666; border: none;padding:10px;">
       <i class="bi bi-truck"></i> Pengiriman
     </button>
     <button type="button" class="btn btn-sm stepper-btn" data-step="3" style="width: 100%; background: #e9ecef; color: #666; border: none;padding:10px;">
       <i class="bi bi-credit-card"></i> Pembayaran
     </button>
     <button type="button" class="btn btn-sm stepper-btn" data-step="4" style="width: 100%; background: #e9ecef; color: #666; border: none;padding:10px;">
       <i class="bi bi-check-circle"></i> Konfirmasi
     </button>
   </div>
 </div>

 <form method="POST" action="checkout_process.php" enctype="multipart/form-data">
 <!-- Hidden inputs for dynamic form data -->
 <input type="hidden" id="shipping_cost" name="shipping_cost" value="10000">
 <input type="hidden" id="discount_amount" name="discount_amount" value="0">
 <input type="hidden" id="voucher_code" name="voucher_code" value="">
 <input type="hidden" id="is_direct_purchase" name="is_direct_purchase" value="<?= $is_direct_purchase ? '1' : '0' ?>">
 
 <?php if ($is_direct_purchase && !empty($data)) { ?>
   <?php foreach ($data as $item) { ?>
     <input type="hidden" name="direct_product_id" value="<?= $item['id_product'] ?>">
     <input type="hidden" name="direct_qty" value="<?= $item['qty'] ?>">
   <?php } ?>
 <?php } ?>

 <!-- Step 1: Keranjang -->
 <div class="checkout-step" id="step-1" style="display:block;max-width:900px;margin:0 auto;">
   <div class="card mb-3 shadow-sm">
     <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
       <h6 class="mb-0"><i class="bi bi-cart3"></i> Keranjang Belanja</h6>
     </div>
     <div class="card-body">
       <table class="table table-sm">
         <thead>
           <tr>
             <th>Produk</th>
             <th>Harga</th>
             <th>Qty</th>
             <th>Subtotal</th>
           </tr>
         </thead>
         <tbody>
           <?php 
           if ($is_direct_purchase) {
             // Direct purchase - display single item
             foreach ($data as $item) {
               $subtotal = $item['harga'] * $item['qty'];
           ?>
           <tr>
             <td><?= htmlspecialchars($item['nama_product']) ?></td>
             <td>Rp <?= number_format($item['harga']) ?></td>
             <td><?= $item['qty'] ?></td>
             <td>Rp <?= number_format($subtotal) ?></td>
           </tr>
           <?php
             }
           } else {
             // Normal cart checkout
             if (!empty($data)) {
               foreach ($data as $c) {
                 $subtotal = $c['harga'] * $c['qty'];
           ?>
           <tr>
             <td><?= htmlspecialchars($c['nama_product']) ?></td>
             <td>Rp <?= number_format($c['harga']) ?></td>
             <td><?= $c['qty'] ?></td>
             <td>Rp <?= number_format($subtotal) ?></td>
           </tr>
           <?php
               }
             }
           }
           ?>
       </table>
       <div class="text-end">
         <h5>Subtotal: <span class="text-primary fw-bold">Rp <?= number_format($total) ?></span></h5>
       </div>
     </div>
   </div>

   <div style="text-align:center;margin-bottom:20px;">
     <button type="button" class="btn btn-primary" onclick="switchStep(2)" style="background:linear-gradient(90deg,#00a7ff,#00d1ff);border:none;">Lanjut ke Pengiriman <i class="bi bi-chevron-right"></i></button>
   </div>
 </div>

 <!-- Step 2: Info & Pengiriman -->
 <div class="checkout-step" id="step-2" style="display: none;max-width:900px;margin:0 auto;">
   <div class="card shadow-sm">
     <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
       <h6 class="mb-0 text-center"><i class="bi bi-geo-alt"></i> Alamat Pengiriman & Metode Pengiriman</h6>
     </div>
     <div class="card-body">
       <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;align-items:start;">
         <!-- Alamat Pengiriman -->
         <div>
           <h6 class="fw-bold mb-2"><i class="bi bi-map-pin"></i> Pilih Alamat</h6>
           <div style="max-height: 220px; overflow-y: auto;">
             <?php
             $alamatQuery = mysqli_query($conn, "SELECT id_alamat, id_user, nama_alamat, alamat FROM alamat WHERE id_user='$id_user' ORDER BY id_alamat DESC");
             
             if (!$alamatQuery) {
               echo "<div class='alert alert-warning' role='alert'>";
               echo "Error query alamat: " . htmlspecialchars(mysqli_error($conn));
               echo "</div>";
             } else {
               $hasAlamat = mysqli_num_rows($alamatQuery) > 0;
               
               while ($a = mysqli_fetch_assoc($alamatQuery)) {
                 echo "<div class='form-check p-2 border rounded mb-2' style='margin-left: 0; cursor: pointer; transition: all 0.2s;' onmouseover=\"this.style.backgroundColor='#f0f8ff'\" onmouseout=\"this.style.backgroundColor='white'\" onclick=\"document.getElementById('alamat_{$a['id_alamat']}').click();\">";
                 echo "<input class='form-check-input' type='radio' name='id_alamat' id='alamat_{$a['id_alamat']}' value='{$a['id_alamat']}' style='cursor: pointer; margin-top: 3px;'>";
                 echo "<label class='form-check-label' for='alamat_{$a['id_alamat']}' style='margin-left: 8px; cursor: pointer; margin-bottom: 0;'>";
                 echo "<strong>".htmlspecialchars($a['nama_alamat'])."</strong><br>";
                 echo "<small class='text-muted'>".htmlspecialchars($a['alamat'])."</small>";
                 echo "</label>";
                 echo "</div>";
               }
               
               if (!$hasAlamat) {
                 echo "<p class='text-muted'><i class='bi bi-info-circle'></i> Belum ada alamat tersimpan.</p>";
               }
             }
             ?>
           </div>
           <button class="btn btn-outline-primary btn-sm w-100 mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#newAddress">+ Tambah Alamat</button>
           <div class="collapse mt-2" id="newAddress">
             <div class="card card-body bg-light">
               <div class="mb-2">
                 <label class="form-label form-label-sm">Nama Alamat</label>
                 <input type="text" name="nama_alamat" class="form-control form-control-sm">
               </div>
               <div class="mb-2">
                 <label class="form-label form-label-sm">Alamat Lengkap</label>
                 <textarea name="alamat" class="form-control form-control-sm" rows="2" placeholder="Jalan, RT/RW, Kecamatan, Kota"></textarea>
               </div>
               <div class="mb-2">
                 <label class="form-label form-label-sm">Telepon</label>
                 <input type="text" name="telepon" class="form-control form-control-sm" placeholder="Nomor telepon">
               </div>
             </div>
           </div>
         </div>

         <!-- Metode Pengiriman -->
         <div>
           <h6 class="fw-bold mb-2"><i class="bi bi-truck"></i> Pilih Metode Pengiriman</h6>
           <div class="form-check p-2 border rounded mb-2" style="margin-left: 0;">
             <input class="form-check-input kurir-option" type="radio" name="kurir" id="kurir_jne" value="JNE" data-cost="10000" checked style="margin-top: 3px;">
             <label class="form-check-label w-100" for="kurir_jne" style="margin-left: 8px; cursor: pointer;">
               <strong>JNE</strong> - Rp 10.000
               <br><small class="text-muted">2-4 hari kerja</small>
             </label>
           </div>
           <div class="form-check p-2 border rounded mb-2" style="margin-left: 0;">
             <input class="form-check-input kurir-option" type="radio" name="kurir" id="kurir_jnt" value="JNT" data-cost="12000" style="margin-top: 3px;">
             <label class="form-check-label w-100" for="kurir_jnt" style="margin-left: 8px; cursor: pointer;">
               <strong>J&T</strong> - Rp 12.000
               <br><small class="text-muted">2-4 hari kerja</small>
             </label>
           </div>
           <div class="form-check p-2 border rounded" style="margin-left: 0;">
             <input class="form-check-input kurir-option" type="radio" name="kurir" id="kurir_sicepat" value="SICEPAT" data-cost="15000" style="margin-top: 3px;">
             <label class="form-check-label w-100" for="kurir_sicepat" style="margin-left: 8px; cursor: pointer;">
               <strong>Sicepat</strong> - Rp 15.000
               <br><small class="text-muted">1-3 hari kerja</small>
             </label>
           </div>
         </div>
       </div>
     </div>
   </div>

   <div style="text-align:center;margin-top:20px;">
     <button type="button" class="btn btn-secondary me-2" onclick="switchStep(1)"><i class="bi bi-chevron-left"></i> Kembali</button>
     <button type="button" class="btn btn-primary" onclick="validateAndNext(3)" style="background:linear-gradient(90deg,#00a7ff,#00d1ff);border:none;">Lanjut ke Pembayaran <i class="bi bi-chevron-right"></i></button>
   </div>
 </div>

 <!-- Step 3: Pembayaran -->
 <div class="checkout-step" id="step-3" style="display: none;max-width:900px;margin:0 auto;">
   <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;align-items:start;">
     <!-- Metode Pembayaran -->
     <div class="card shadow-sm">
       <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
         <h6 class="mb-0"><i class="bi bi-credit-card"></i> Metode Pembayaran</h6>
       </div>
       <div class="card-body">
         <div class="form-check p-2 border rounded mb-2" style="margin-left: 0;">
           <input class="form-check-input payment-method" type="radio" name="metode_pembayaran" id="pay_transfer" value="transfer" checked style="margin-top: 3px;">
           <label class="form-check-label w-100" for="pay_transfer" style="margin-left: 8px; cursor: pointer;">
             <strong><i class="bi bi-bank"></i> Bank Transfer</strong>
             <br><small class="text-muted">Transfer ke rekening toko</small>
           </label>
         </div>
         <div class="form-check p-2 border rounded mb-2" style="margin-left: 0;">
           <input class="form-check-input payment-method" type="radio" name="metode_pembayaran" id="pay_ewallet" value="ewallet" style="margin-top: 3px;">
           <label class="form-check-label w-100" for="pay_ewallet" style="margin-left: 8px; cursor: pointer;">
             <strong><i class="bi bi-wallet-fill"></i> E-Wallet QRIS</strong>
             <br><small class="text-muted">OVO, Dana, LinkAja</small>
           </label>
         </div>
         <div class="form-check p-2 border rounded" style="margin-left: 0;">
           <input class="form-check-input payment-method" type="radio" name="metode_pembayaran" id="pay_cod" value="cod" style="margin-top: 3px;">
           <label class="form-check-label w-100" for="pay_cod" style="margin-left: 8px; cursor: pointer;">
             <strong><i class="bi bi-box-seam"></i> Bayar COD</strong>
             <br><small class="text-muted">Bayar saat tiba</small>
           </label>
         </div>
       </div>
     </div>

     <!-- Bukti Pembayaran -->
     <div class="card shadow-sm">
       <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
         <h6 class="mb-0"><i class="bi bi-receipt"></i> Bukti Pembayaran</h6>
       </div>
       <div class="card-body">
         <p class="small text-muted mb-2" id="uploadHelpText">Upload bukti transfer. Wajib untuk Bank Transfer.</p>
         <div id="uploadSection">
           <input type="file" name="bukti" class="form-control form-control-sm mb-2" accept="image/*" onchange="previewImage(event)" id="buktiInput">
           <div id="imagePreview" class="mt-2" style="display:none;">
             <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-width:100px;">
           </div>
           <small class="text-muted d-block" id="buktiRequired" style="color: #dc3545; display: none;">
             <i class="bi bi-exclamation-circle"></i> Bukti wajib
           </small>
         </div>

         <!-- QR Code -->
         <div id="qrisSection" style="display: none; margin-top: 15px; padding: 15px; border: 2px solid #00a7ff; border-radius: 8px; background: #f0f8ff;">
           <p class="small text-center mb-3" style="font-weight: bold; color: #00a7ff;">
             <i class="bi bi-qr-code"></i> SCAN QR CODE UNTUK MEMBAYAR
           </p>
           <div style="text-align: center; padding: 15px; background: white; border-radius: 8px; display: inline-block; width: 100%; box-sizing: border-box;">
             <div id="qrcode" style="margin: 0 auto; display: flex; justify-content: center; align-items: center;"></div>
           </div>
           <p class="small text-center mt-3 mb-0" style="color: #666; font-size: 0.75rem;">
             <i class="bi bi-info-circle"></i> Gunakan aplikasi pembayaran digital Anda untuk scan QR Code ini
           </p>
         </div>
       </div>
     </div>
   </div>

   <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;align-items:start;">
     <div class="card shadow-sm">
       <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
         <h6 class="mb-0"><i class="bi bi-receipt-cutoff"></i> Ringkasan Pembayaran</h6>
       </div>
       <div class="card-body">
         <div class="d-flex justify-content-between mb-1"><div>Subtotal</div><div class="fw-bold">Rp <span id="subtotalVal"><?= number_format($total) ?></span></div></div>
         <div class="d-flex justify-content-between mb-1"><div>Ongkos Kirim</div><div>Rp <span id="shippingVal">10.000</span></div></div>
         <div class="d-flex justify-content-between mb-2"><div>Diskon</div><div>- Rp <span id="discountVal">0</span></div></div>
         <hr>
         <div class="d-flex justify-content-between"><div class="fw-bold">Total Bayar</div><div class="fw-bold text-primary">Rp <span id="grandTotalVal"><?= number_format($total + 10000) ?></span></div></div>
       </div>
     </div>

     <div class="card shadow-sm">
       <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
         <h6 class="mb-0"><i class="bi bi-ticket-detailed"></i> Voucher / Kode Promo</h6>
       </div>
       <div class="card-body">
         <div class="input-group input-group-sm">
           <input type="text" id="voucherCode" class="form-control" placeholder="Masukkan kode voucher">
           <button type="button" id="applyVoucherBtn" class="btn btn-outline-primary">
             <span id="applyText">Terapkan</span>
             <span id="applySpinner" class="spinner-border spinner-border-sm" style="display:none;"></span>
           </button>
         </div>
         <div id="voucherMessage" class="small mt-2" style="display:none;"></div>
       </div>
     </div>
   </div>

   <div style="text-align:center;margin-bottom:20px;">
     <button type="button" class="btn btn-secondary me-2" onclick="switchStep(2)"><i class="bi bi-chevron-left"></i> Kembali</button>
     <button type="button" class="btn btn-primary" onclick="switchStep(4)" style="background:linear-gradient(90deg,#00a7ff,#00d1ff);border:none;">Lanjut ke Konfirmasi <i class="bi bi-chevron-right"></i></button>
   </div>
 </div>

 <!-- Step 4: Konfirmasi -->
 <div class="checkout-step" id="step-4" style="display: none;max-width:900px;margin:0 auto;">
   <div class="card shadow-sm mb-3">
     <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
       <h6 class="mb-0"><i class="bi bi-check-circle"></i> Konfirmasi Pesanan</h6>
     </div>
     <div class="card-body">
       <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-bottom:20px;">
         <div>
           <h6><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h6>
           <p id="confirmAlamat" class="mb-3">-</p>
           
           <h6><i class="bi bi-truck"></i> Metode Pengiriman</h6>
           <p id="confirmKurir" class="mb-3">-</p>
         </div>
         <div>
           <h6><i class="bi bi-credit-card"></i> Metode Pembayaran</h6>
           <p id="confirmMetode" class="mb-3">-</p>
         </div>
       </div>

       <h6><i class="bi bi-receipt-cutoff"></i> Rincian Pembayaran</h6>
       <div class="bg-light p-3 rounded mb-3">
         <div class="d-flex justify-content-between mb-2"><div>Subtotal</div><div class="fw-bold">Rp <span id="confirmSubtotal"><?= number_format($total) ?></span></div></div>
         <div class="d-flex justify-content-between mb-2"><div>Ongkos Kirim</div><div>Rp <span id="confirmShipping">10.000</span></div></div>
         <div class="d-flex justify-content-between mb-2"><div>Diskon</div><div>- Rp <span id="confirmDiscount">0</span></div></div>
         <hr class="my-2">
         <div class="d-flex justify-content-between"><div class="fw-bold">Total Bayar</div><div class="fw-bold text-primary" style="font-size: 1.1rem;">Rp <span id="confirmGrandTotal"><?= number_format($total + 10000) ?></span></div></div>
       </div>
     </div>
   </div>

   <div style="text-align:center;margin-bottom:20px;">
     <button type="button" class="btn btn-secondary me-2" onclick="switchStep(3)"><i class="bi bi-chevron-left"></i> Kembali</button>
     <button type="submit" class="btn btn-primary btn-lg" name="submit_order" style="background:linear-gradient(90deg,#00a7ff,#00d1ff);border:none;"><i class="bi bi-check-circle"></i> Konfirmasi & Proses Pesanan</button>
   </div>
 </div>

 


  <!-- Modal Konfirmasi -->
  <div class="modal fade" id="confirmOrderModal" tabindex="-1" aria-labelledby="confirmOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmOrderModalLabel">Konfirmasi Pesanan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modalBody">
          <!-- Isi akan diisi oleh JS -->
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="confirmSubmitBtn">Konfirmasi & Bayar</button>
        </div>
      </div>
    </div>
  </div>

  </form>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.5/JsBarcode.all.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script>
  const baseTotal = <?= (int)$total ?>;
  let appliedDiscount = 0;
  const baseUrl = '<?= $base_url ?>';
  let selectedPaymentMethod = 'transfer';

  function formatRupiah(n){ return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }

  // Validate Step 2 before proceeding
  function validateAndNext(step) {
    const alamatChecked = document.querySelector('input[name="id_alamat"]:checked');
    const newAlamatName = document.querySelector('input[name="nama_alamat"]')?.value || '';
    const newAlamat = document.querySelector('textarea[name="alamat"]')?.value || '';
    const newTelepon = document.querySelector('input[name="telepon"]')?.value || '';
    const kurirChecked = document.querySelector('input[name="kurir"]:checked');

    // Check if either existing address is selected OR new address form is filled
    const hasExistingAddress = !!alamatChecked;
    const hasNewAddress = newAlamatName.trim() && newAlamat.trim() && newTelepon.trim();

    if ((!hasExistingAddress && !hasNewAddress) || !kurirChecked) {
      alert('Mohon lengkapi pilihan alamat pengiriman dan metode pengiriman terlebih dahulu!');
      return false;
    }

    switchStep(step);
  }

  // Payment Method Handler
  function handlePaymentMethodChange(method) {
    selectedPaymentMethod = method;
    const uploadSection = document.getElementById('uploadSection');
    const qrisSection = document.getElementById('qrisSection');
    const buktiInput = document.getElementById('buktiInput');
    const buktiRequired = document.getElementById('buktiRequired');
    const uploadHelpText = document.getElementById('uploadHelpText');

    if (method === 'transfer') {
      uploadHelpText.textContent = 'Upload bukti transfer bank Anda. Bukti pembayaran WAJIB untuk metode ini.';
      uploadSection.style.display = 'block';
      qrisSection.style.display = 'none';
      buktiRequired.style.display = 'block';
      buktiInput.required = true;
    } else if (method === 'ewallet') {
      uploadHelpText.textContent = 'Scan QR Code di bawah untuk melakukan pembayaran. Upload bukti pembayaran opsional.';
      uploadSection.style.display = 'block';
      qrisSection.style.display = 'block';
      buktiRequired.style.display = 'none';
      buktiInput.required = false;
      generateQRCode();
    } else if (method === 'cod') {
      uploadHelpText.textContent = 'Anda akan membayar saat barang sampai. Upload bukti tidak diperlukan.';
      uploadSection.style.display = 'none';
      qrisSection.style.display = 'none';
      buktiRequired.style.display = 'none';
      buktiInput.required = false;
    }
  }

  function generateQRCode() {
    const totalBayar = baseTotal + (document.querySelector('input[name="kurir"]:checked') ? parseInt(document.querySelector('input[name="kurir"]:checked').dataset.cost) : 10000);
    const qrText = `Pembayaran QRIS - Total: Rp ${totalBayar}`;
    
    const qrcodeDiv = document.getElementById('qrcode');
    qrcodeDiv.innerHTML = '';
    
    new QRCode(qrcodeDiv, {
      text: qrText,
      width: 250,
      height: 250,
      colorDark: '#000000',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.H
    });
  }

  // Stepper Navigation
  function switchStep(step) {
    document.querySelectorAll('.checkout-step').forEach(el => el.style.display = 'none');
    document.getElementById('step-' + step).style.display = 'block';
    
    document.querySelectorAll('.stepper-btn').forEach((btn, idx) => {
      if (btn.dataset.step <= step) {
        btn.style.background = '#00a7ff';
        btn.style.color = 'white';
      } else {
        btn.style.background = '#e9ecef';
        btn.style.color = '#666';
      }
    });
    
    if (step === 4) updateConfirmationData();
    
    window.scrollTo(0, 0);
  }

  function updateConfirmationData() {
    const alamatSelect = document.querySelector('input[name="id_alamat"]:checked');
    const kurirSelect = document.querySelector('input[name="kurir"]:checked');
    const metodeSelect = document.querySelector('input[name="metode_pembayaran"]:checked');
    
    if (alamatSelect) {
      const alamatLabel = document.querySelector(`label[for="${alamatSelect.id}"]`);
      document.getElementById('confirmAlamat').textContent = alamatLabel ? alamatLabel.textContent : '-';
    }
    
    if (kurirSelect) {
      const kurirLabel = document.querySelector(`label[for="${kurirSelect.id}"]`);
      document.getElementById('confirmKurir').textContent = kurirSelect.value + ' - Rp ' + formatRupiah(parseInt(kurirSelect.dataset.cost));
    }
    
    if (metodeSelect) {
      const metodeLabel = document.querySelector(`label[for="${metodeSelect.id}"]`);
      document.getElementById('confirmMetode').textContent = metodeLabel ? metodeLabel.textContent : '-';
    }
    
    updateTotals();
  }

  function updateTotals(){
    const kurirRadio = document.querySelector('input[name="kurir"]:checked');
    const cost = kurirRadio ? parseInt(kurirRadio.dataset.cost) : 10000;
    
    document.getElementById('shippingVal').textContent = formatRupiah(cost);
    document.getElementById('subtotalVal').textContent = formatRupiah(baseTotal);
    document.getElementById('discountVal').textContent = formatRupiah(appliedDiscount);
    
    document.getElementById('confirmShipping').textContent = formatRupiah(cost);
    document.getElementById('confirmSubtotal').textContent = formatRupiah(baseTotal);
    document.getElementById('confirmDiscount').textContent = formatRupiah(appliedDiscount);
    
    const grand = baseTotal + cost - appliedDiscount;
    document.getElementById('grandTotalVal').textContent = formatRupiah(grand);
    document.getElementById('confirmGrandTotal').textContent = formatRupiah(grand);
    
    // Update hidden form fields
    document.getElementById('shipping_cost').value = cost;
    document.getElementById('discount_amount').value = appliedDiscount;
    
    // Regenerate QR code if E-Wallet is selected (to update total)
    const ewalletSelected = document.getElementById('pay_ewallet').checked;
    if (ewalletSelected) {
      generateQRCode();
    }
  }

  // Payment method listeners
  document.querySelectorAll('.payment-method').forEach(radio => {
    radio.addEventListener('change', (e) => {
      handlePaymentMethodChange(e.target.value);
    });
  });

  // Kurir change listener
  document.querySelectorAll('.kurir-option').forEach(radio => {
    radio.addEventListener('change', updateTotals);
  });

  // Stepper button listeners
  document.querySelectorAll('.stepper-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      switchStep(parseInt(btn.dataset.step));
    });
  });

  document.getElementById('applyVoucherBtn').addEventListener('click', async function(){
    const code = document.getElementById('voucherCode').value.trim();
    if(!code) return;
    const btn = this;
    const text = document.getElementById('applyText');
    const spinner = document.getElementById('applySpinner');
    btn.disabled = true;
    text.style.display = 'none';
    spinner.style.display = 'inline-block';
    try {
      const res = await fetch(baseUrl + '/customer/apply_voucher.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({code:code,total:baseTotal})});
      const j = await res.json();
      const msgEl = document.getElementById('voucherMessage');
      if(j.success){ 
        appliedDiscount = parseInt(j.discount); 
        msgEl.className = 'small text-success'; 
        msgEl.style.display='block'; 
        msgEl.textContent = j.message;
        document.getElementById('voucher_code').value = code;
      } else { 
        appliedDiscount = 0; 
        msgEl.className = 'small text-danger'; 
        msgEl.style.display='block'; 
        msgEl.textContent = j.message;
        document.getElementById('voucher_code').value = '';
      }
      updateTotals();
    } finally {
      btn.disabled = false;
      text.style.display = 'inline';
      spinner.style.display = 'none';
    }
  });

  // Validate before proceeding to next step
  document.querySelectorAll('.btn').forEach(btn => {
    if (btn.textContent.includes('Lanjut ke Konfirmasi')) {
      btn.addEventListener('click', function(e) {
        if (selectedPaymentMethod === 'transfer') {
          const buktiFile = document.getElementById('buktiInput').files;
          if (!buktiFile || buktiFile.length === 0) {
            e.preventDefault();
            alert('Bukti transfer bank WAJIB diunggah untuk metode Bank Transfer!');
            return false;
          }
        }
      });
    }
  });

  // initial totals and payment method
  updateTotals();
  handlePaymentMethodChange('transfer');

  function previewImage(event) {
      const file = event.target.files[0];
      if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
              document.getElementById('previewImg').src = e.target.result;
              document.getElementById('imagePreview').style.display = 'block';
          };
          reader.readAsDataURL(file);
      } else {
          document.getElementById('imagePreview').style.display = 'none';
      }
  }

  // Submit order to checkout process
  function submitOrder() {
    const form = document.querySelector('form');
    if (form) {
      form.submit();
    } else {
      alert('Form tidak ditemukan');
    }
  }

  // Add form submission handler
  document.querySelector('form').addEventListener('submit', function(e) {
    if (e.submitter && e.submitter.name === 'submit_order') {
      e.preventDefault();
      
      // Capture selected values from each step
      const alamatRadio = document.querySelector('input[name="id_alamat"]:checked');
      const kurirRadio = document.querySelector('input[name="kurir"]:checked');
      const metodeRadio = document.querySelector('input[name="metode_pembayaran"]:checked');
      
      // If selecting existing address
      if (alamatRadio) {
        // Form already has the id_alamat input
      } else {
        // New address form is filled (nama_alamat, alamat, telepon already in form)
      }
      
      // All form data is already in the form via radio buttons and text inputs
      // Just submit normally
      this.submit();
    }
  });
  </script>

 <?php include "layout/footer.php"; ?>

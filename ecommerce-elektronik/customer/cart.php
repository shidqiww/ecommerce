<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "layout/header.php";

 $id_user = $_SESSION['id_user'];

 $data = mysqli_query($conn, 
     "SELECT cart.*, products.nama_product, products.harga, products.foto
      FROM cart
      JOIN products ON cart.id_product = products.id_product
      WHERE cart.id_user='$id_user'"
 );

 $total = 0;
 ?>

 <div class="container py-4 compact-cart">
 <h4 class="mb-3">🛒 Keranjang Belanja</h4>

 <div class="row">
   <div class="col-md-8">
     <div class="card shadow-sm">
       <div class="card-body">

         <table class="table align-middle">
 <thead>
 <tr>
   <th>Produk</th>
   <th>Harga</th>
   <th width="120">Qty</th>
   <th>Subtotal</th>
   <th>Aksi</th>
 </tr>
 </thead>
 <tbody>

 <?php while($c=mysqli_fetch_assoc($data)) { 
   $subtotal = $c['harga'] * $c['qty'];
   $total += $subtotal;
 ?>
 <tr>
 <td style="min-width:220px; display:flex; align-items:center; gap:10px;">
    <?php $img = $base_url . '/assets/images/products/' . $c['foto'];
      $fs = $_SERVER['DOCUMENT_ROOT'] . $base_url . '/assets/images/products/' . $c['foto']; ?>
    <img src="<?= (file_exists($fs) && filesize($fs) > 0) ? $img : $base_url . '/assets/images/ui/placeholder-product.svg' ?>" class="product-image" alt="<?= htmlspecialchars($c['nama_product']) ?>" loading="lazy">
    <div style="flex:1">
      <div class="fw-bold"><?= htmlspecialchars($c['nama_product']) ?></div>
      <div class="text-muted small">Rp <?= number_format($c['harga']) ?></div>
    </div>
 </td>

 <td style="width:110px;">
 <form method="POST" action="cart_update.php" class="d-flex align-items-center">
   <input type="hidden" name="id_cart" value="<?= $c['id_cart'] ?>">
   <input type="number" name="qty" value="<?= $c['qty'] ?>" min="1" class="form-control form-control-sm me-2" style="width:70px">
   <button class="btn btn-sm btn-outline-success">OK</button>
 </form>
 </td>

 <td style="width:140px">Rp <?= number_format($subtotal) ?></td>

 <td style="width:100px">
   <a href="cart_delete.php?id=<?= $c['id_cart'] ?>" onclick="return confirm('Hapus item?')" class="btn btn-sm btn-danger">Hapus</a>
 </td>
 </tr>
 <?php } ?>

 </tbody>
 </table>
       </div>
     </div>
   </div>

   <div class="col-md-4">
     <div class="card shadow-sm summary-card">
       <div class="card-body">
         <h6 class="mb-2">Ringkasan</h6>
         <div class="d-flex justify-content-between small"><div>Subtotal</div><div>Rp <?= number_format($total) ?></div></div>
         <div class="d-flex justify-content-between small mt-1"><div>Estimasi Ongkir</div><div>Rp 10.000</div></div>
         <div class="d-flex justify-content-between small mt-1"><div>Diskon</div><div>- Rp 0</div></div>
         <hr>
         <div class="d-flex justify-content-between fw-bold"><div>Total</div><div>Rp <?= number_format($total + 10000) ?></div></div>

         <div class="mt-3">
           <div class="mb-2">
             <label class="form-label small">Voucher</label>
             <div class="input-group">
               <input type="text" name="voucher" class="form-control form-control-sm" placeholder="Kode voucher">
               <button class="btn btn-sm btn-outline-primary">Terapkan</button>
             </div>
           </div>
           <a href="checkout.php" class="btn btn-primary w-100">Checkout</a>
         </div>
       </div>
     </div>
   </div>
 </div>

 </div>
 </div>

 <?php include "layout/footer.php"; ?>

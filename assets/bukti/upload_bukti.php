<?php
include "layout/header.php";

$id_order = $_GET['id'];
$order = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM orders WHERE id_order='$id_order'")
);
?>

<h4 class="mb-3">Upload Bukti Pembayaran</h4>

<div class="card shadow-sm">
<div class="card-body">

<p><strong>Total Bayar:</strong> 
   Rp <?= number_format($order['total']) ?></p>

<form method="POST" action="upload_bukti_process.php" 
      enctype="multipart/form-data">

<input type="hidden" name="id_order" value="<?= $id_order ?>">

<label class="form-label">Upload Bukti (jpg/png)</label>
<input type="file" name="bukti" class="form-control" required>

<button class="btn btn-success mt-3">
  Upload Bukti Pembayaran
</button>

</form>

</div>
</div>

<?php include "layout/footer.php"; ?>

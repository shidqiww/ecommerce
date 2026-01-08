<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "layout/header.php";

$id_user = $_SESSION['id_user'];

$data = mysqli_query($conn,
    "SELECT * FROM orders 
     WHERE id_user='$id_user'
     ORDER BY id_order DESC"
);
?>

<h4>📦 Riwayat Pesanan</h4>

<table class="table table-bordered">
<thead>
<tr>
  <th>No</th>
  <th>Tanggal</th>
  <th>Total</th>
  <th>Status</th>
  <th>Bukti</th>
</tr>
</thead>
<tbody>

<?php $no=1; while($o=mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $o['tanggal_order'] ?></td>
<td>Rp <?= number_format($o['total']) ?></td>
<td>
<span class="badge bg-warning"><?= $o['status'] ?></span>
</td>

<td>
<?php if ($o['bukti_bayar']) { ?>
<button class="btn btn-sm btn-info me-1" 
        data-bs-toggle="modal" 
        data-bs-target="#buktiModal" 
        onclick="viewBukti('../assets/bukti/<?= $o['bukti_bayar'] ?>')">
   Lihat Bukti
</button>
<?php } else { ?>
<a href="upload_bukti.php?id=<?= $o['id_order'] ?>" 
   class="btn btn-sm btn-warning">
   Upload Bukti
</a>
<?php } ?>
</td>

</tr>
<?php } ?>
</tbody>
</table>

<!-- Modal View Bukti -->
<div class="modal fade" id="buktiModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bukti Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="buktiImage" src="" alt="Bukti" class="img-fluid">
      </div>
    </div>
  </div>
</div>

<script>
function viewBukti(src) {
    document.getElementById('buktiImage').src = src;
}
</script>

<?php include "layout/footer.php"; ?>

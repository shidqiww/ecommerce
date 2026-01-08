<?php
include "../layout/header.php";
include "../../config/database.php";
include "../layout/sidebar.php";

$data = mysqli_query($conn,
    "SELECT orders.*, users.username
     FROM orders
     JOIN users ON orders.id_user = users.id_user
     ORDER BY orders.id_order DESC"
);
?>

<style>
.page-title {
    font-weight: 700;
}
.status-badge {
    padding: 6px 12px;
    font-size: 0.85rem;
}
</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title">
        <i class="bi bi-box-seam"></i> Kelola Pesanan
    </h4>
    <span class="text-muted">
        Total Pesanan: <?= mysqli_num_rows($data) ?>
    </span>
</div>

<!-- CARD -->
<div class="card shadow-sm border-0">
<div class="card-body p-0">

<table class="table align-middle mb-0">
<thead class="table-light">
<tr>
  <th>#</th>
  <th>Customer</th>
  <th>Tanggal</th>
  <th>Total</th>
  <th>Status</th>
  <th>Bukti</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php $no=1; while($o=mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $no++ ?></td>

<td>
<div class="fw-semibold"><?= $o['username'] ?></div>
<small class="text-muted">Order #<?= $o['id_order'] ?></small>
</td>

<td><?= date("d M Y, H:i", strtotime($o['tanggal_order'])) ?></td>

<td class="fw-bold text-success">
Rp <?= number_format($o['total']) ?>
</td>

<td>
<span class="badge status-badge
<?php
if ($o['status']=='Pending') echo 'bg-warning';
elseif ($o['status']=='Diproses') echo 'bg-info';
elseif ($o['status']=='Dikirim') echo 'bg-primary';
else echo 'bg-success';
?>">
<?= $o['status'] ?>
</span>
</td>

<td>
<?php if ($o['bukti_bayar']) { ?>
<button class="btn btn-sm btn-outline-info" 
        data-bs-toggle="modal" 
        data-bs-target="#buktiModal" 
        onclick="viewBukti('../../assets/bukti/<?= $o['bukti_bayar'] ?>')">
   <i class="bi bi-receipt"></i> Lihat
</button>
<?php } else { ?>
<span class="text-muted fst-italic">Belum upload</span>
<?php } ?>
</td>

<td width="220">
<form method="POST" action="update_status.php" class="d-flex">
<input type="hidden" name="id_order" value="<?= $o['id_order'] ?>">

<select name="status" class="form-select form-select-sm me-2">
  <option value="Pending"   <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
  <option value="Diproses"  <?= $o['status']=='Diproses'?'selected':'' ?>>Diproses</option>
  <option value="Dikirim"   <?= $o['status']=='Dikirim'?'selected':'' ?>>Dikirim</option>
  <option value="Selesai"   <?= $o['status']=='Selesai'?'selected':'' ?>>Selesai</option>
</select>

<button class="btn btn-sm btn-success">
  <i class="bi bi-check-circle"></i>
</button>
</form>
</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>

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

<?php include "../layout/footer.php"; ?>

<?php
include "layout/header.php";
include "../config/database.php";
include "layout/sidebar.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $diskon = $_POST['diskon'];
    $min_belanja = $_POST['min_belanja'];
    $tanggal_berlaku = $_POST['tanggal_berlaku'];
    mysqli_query($conn, "INSERT INTO voucher (kode, diskon, min_belanja, tanggal_berlaku) VALUES ('$kode', '$diskon', '$min_belanja', '$tanggal_berlaku')");
    header("Location: voucher.php");
}

$vouchers = mysqli_query($conn, "SELECT * FROM voucher");
?>

<h3 class="mb-4">Manajemen Voucher & Promo</h3>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Voucher</button>

<table class="table table-striped">
<thead>
<tr>
  <th>Kode</th>
  <th>Diskon (%)</th>
  <th>Min Belanja</th>
  <th>Tanggal Berlaku</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($v = mysqli_fetch_assoc($vouchers)) { ?>
<tr>
  <td><?= $v['kode'] ?></td>
  <td><?= $v['diskon'] ?>%</td>
  <td>Rp <?= number_format($v['min_belanja']) ?></td>
  <td><?= $v['tanggal_berlaku'] ?></td>
  <td>
    <a href="voucher_delete.php?id=<?= $v['id_voucher'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
  </td>
</tr>
<?php } ?>
</tbody>
</table>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Voucher</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Kode Voucher</label>
            <input type="text" name="kode" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Diskon (%)</label>
            <input type="number" name="diskon" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Min Belanja</label>
            <input type="number" name="min_belanja" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Tanggal Berlaku</label>
            <input type="date" name="tanggal_berlaku" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include "layout/footer.php"; ?>
<?php
include "../layout/header.php";
include "../../config/database.php";
include "../layout/sidebar.php";

$produk = mysqli_query($conn, "
    SELECT products.*, categories.nama_category 
    FROM products 
    JOIN categories ON products.id_category = categories.id_category
");

$kategori = mysqli_query($conn, "SELECT * FROM categories");
?>

<h4 class="mb-3">Manajemen Produk</h4>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahProduk">
  <i class="bi bi-plus-circle"></i> Tambah Produk
</button>

<div class="card shadow-sm">
<div class="card-body">
<table class="table table-bordered table-hover align-middle">
<thead class="table-dark">
<tr>
  <th>No</th>
  <th>Foto</th>
  <th>Nama</th>
  <th>Kategori</th>
  <th>Harga</th>
  <th>Stok</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php $no=1; while($row=mysqli_fetch_assoc($produk)) { ?>
<tr>
  <td><?= $no++ ?></td>
  <td>
    <?php $imgPath = '../../assets/images/products/' . $row['foto']; ?>
    <img src="<?= (file_exists(__DIR__ . '/../../assets/images/products/' . $row['foto']) && filesize(__DIR__ . '/../../assets/images/products/' . $row['foto'])>0) ? $imgPath : '../../assets/images/ui/placeholder-product.svg' ?>"
         width="70" class="rounded shadow-sm">
  </td>
  <td><?= $row['nama_product'] ?></td>
  <td><?= $row['nama_category'] ?></td>
  <td>Rp <?= number_format($row['harga']) ?></td>
  <td><?= $row['stok'] ?></td>
  <td>
    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
      data-bs-target="#edit<?= $row['id_product'] ?>">
      <i class="bi bi-pencil"></i>
    </button>

    <a href="delete.php?id=<?= $row['id_product'] ?>"
       onclick="return confirm('Hapus produk?')"
       class="btn btn-danger btn-sm">
      <i class="bi bi-trash"></i>
    </a>
  </td>
</tr>

<?php } ?>

</tbody>
</table>
</div>
</div>

<!-- MODALS - OUTSIDE TABLE -->
<?php 
$produk = mysqli_query($conn, "
    SELECT products.*, categories.nama_category 
    FROM products 
    JOIN categories ON products.id_category = categories.id_category
");
while($row=mysqli_fetch_assoc($produk)) { 
?>

<!-- MODAL EDIT -->
<div class="modal fade" id="edit<?= $row['id_product'] ?>" tabindex="-1">
<div class="modal-dialog modal-lg">
<form method="POST" action="update.php" enctype="multipart/form-data">
<div class="modal-content">
<div class="modal-header">
  <h5 class="modal-title">Edit Produk</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
  <div class="row g-3">
    <input type="hidden" name="id_product" value="<?= $row['id_product'] ?>">
    <input type="hidden" name="foto_lama" value="<?= $row['foto'] ?>">

    <div class="col-md-6">
      <label class="form-label">Nama Produk</label>
      <input type="text" name="nama_product" value="<?= $row['nama_product'] ?>" class="form-control">
    </div>

    <div class="col-md-6">
      <label class="form-label">Kategori</label>
      <select name="id_category" class="form-control">
        <?php
        $kat = mysqli_query($conn,"SELECT * FROM categories");
        while($k=mysqli_fetch_assoc($kat)) {
        ?>
          <option value="<?= $k['id_category'] ?>"
            <?= $k['id_category']==$row['id_category']?'selected':'' ?>>
            <?= $k['nama_category'] ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Harga</label>
      <input type="number" name="harga" value="<?= $row['harga'] ?>" class="form-control">
    </div>

    <div class="col-md-4">
      <label class="form-label">Stok</label>
      <input type="number" name="stok" value="<?= $row['stok'] ?>" class="form-control">
    </div>

    <div class="col-md-4">
      <label class="form-label">Foto</label>
      <input type="file" name="foto" class="form-control">
    </div>

    <div class="col-12">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control"><?= $row['deskripsi'] ?></textarea>
    </div>
  </div>
</div>
<div class="modal-footer">
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
  <button type="submit" class="btn btn-warning">Update</button>
</div>
</div>
</form>
</div>
</div>

<?php } ?>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahProduk" tabindex="-1">
<div class="modal-dialog modal-lg">
<form method="POST" action="store.php" enctype="multipart/form-data">
<div class="modal-content">
<div class="modal-header">
  <h5 class="modal-title">Tambah Produk</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nama Produk</label>
      <input type="text" name="nama_product" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Kategori</label>
      <select name="id_category" class="form-control" required>
        <option value="">-- Pilih --</option>
        <?php 
        $kategori = mysqli_query($conn, "SELECT * FROM categories");
        while($k=mysqli_fetch_assoc($kategori)) { ?>
          <option value="<?= $k['id_category'] ?>"><?= $k['nama_category'] ?></option>
        <?php } ?>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Harga</label>
      <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Stok</label>
      <input type="number" name="stok" class="form-control" required>
    </div>

    <div class="col-md-4">
      <label class="form-label">Foto</label>
      <input type="file" name="foto" class="form-control" required>
    </div>

    <div class="col-12">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control"></textarea>
    </div>
  </div>
</div>
<div class="modal-footer">
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
  <button type="submit" class="btn btn-primary">Simpan</button>
</div>
</div>
</form>
</div>
</div>

<?php include "../layout/footer.php"; ?>

<?php
include "../layout/header.php";
include "../../config/database.php";
include "../layout/sidebar.php";

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$where = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE nama_category LIKE '%$search%'";
}

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM categories $where"));
$totalPages = ceil($total / $limit);

$data = mysqli_query($conn, "SELECT * FROM categories $where ORDER BY id_category DESC LIMIT $limit OFFSET $offset");
?>

<h4 class="mb-3">Manajemen Kategori</h4>

<!-- Search -->
<form method="GET" class="mb-3">
  <div class="input-group">
    <input type="text" name="search" class="form-control" placeholder="Cari kategori..." value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
    <button class="btn btn-outline-secondary" type="submit">Cari</button>
  </div>
</form>

<!-- Button Tambah -->
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
    <i class="bi bi-plus-circle"></i> Tambah Kategori
</button>

<!-- Tabel -->
<div class="card shadow-sm">
  <div class="card-body">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th width="10%">No</th>
          <th>Nama Kategori</th>
          <th width="25%">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $row['nama_category'] ?></td>
          <td>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
              data-bs-target="#edit<?= $row['id_category'] ?>">
              <i class="bi bi-pencil"></i> Edit
            </button>

            <a href="delete.php?id=<?= $row['id_category'] ?>"
               onclick="return confirm('Hapus kategori?')"
               class="btn btn-danger btn-sm">
              <i class="bi bi-trash"></i> Hapus
            </a>
          </td>
        </tr>

        <!-- MODAL EDIT -->
        <div class="modal fade" id="edit<?= $row['id_category'] ?>" tabindex="-1">
          <div class="modal-dialog">
            <form method="POST" action="update.php">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Kategori</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_category" value="<?= $row['id_category'] ?>">
                  <input type="text" name="nama_category" class="form-control"
                         value="<?= $row['nama_category'] ?>" required>
                </div>
                <div class="modal-footer">
                  <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  <button class="btn btn-warning">Update</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Pagination -->
<nav aria-label="Page navigation">
  <ul class="pagination justify-content-center">
    <?php if ($page > 1): ?>
      <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a></li>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <li class="page-item <?= $i == $page ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
      <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>">Next</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="store.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="text" name="nama_category" class="form-control"
                 placeholder="Nama kategori" required>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include "../layout/footer.php"; ?>

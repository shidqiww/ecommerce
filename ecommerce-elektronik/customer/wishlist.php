<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "layout/header.php";

$id_user = $_SESSION['id_user'];

$wishlist = mysqli_query($conn, "SELECT wishlist.*, products.nama_product, products.harga, products.foto FROM wishlist JOIN products ON wishlist.id_product = products.id_product WHERE wishlist.id_user='$id_user'");
?>

<h4>Wishlist Saya</h4>

<div class="row">
  <?php while ($w = mysqli_fetch_assoc($wishlist)) { ?>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="../assets/images/products/<?= $w['foto'] ?>" class="card-img-top">
        <div class="card-body">
          <h6><?= $w['nama_product'] ?></h6>
          <p>Rp <?= number_format($w['harga']) ?></p>
          <a href="detail.php?id=<?= $w['id_product'] ?>" class="btn btn-primary">Lihat</a>
          <a href="remove_wishlist.php?id=<?= $w['id_wishlist'] ?>" class="btn btn-danger">Hapus</a>
        </div>
      </div>
    </div>
  <?php } ?>
</div>

<?php include "layout/footer.php"; ?>
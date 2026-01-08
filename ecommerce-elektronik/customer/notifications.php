<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "layout/header.php";

$id_user = $_SESSION['id_user'];

// Mark as read
mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE id_user='$id_user'");

$notifs = mysqli_query($conn, "SELECT * FROM notifications WHERE id_user='$id_user' ORDER BY tanggal DESC");
?>

<div class="container mt-4">
<h2 class="mb-4 text-primary"><i class="bi bi-bell"></i> Notifikasi</h2>

<?php if (mysqli_num_rows($notifs) > 0) { ?>
<div class="row">
<?php while ($n = mysqli_fetch_assoc($notifs)) { ?>
<div class="col-md-12 mb-3">
<div class="card shadow-sm border-0">
<div class="card-body">
  <div class="d-flex align-items-start">
    <div class="flex-shrink-0 me-3">
      <i class="bi bi-info-circle text-info fs-4"></i>
    </div>
    <div class="flex-grow-1">
      <p class="mb-1 fw-semibold"><?= $n['message'] ?></p>
      <small class="text-muted">
        <i class="bi bi-clock"></i> <?= date("d M Y, H:i", strtotime($n['tanggal'])) ?>
      </small>
    </div>
  </div>
</div>
</div>
</div>
<?php } ?>
</div>
<?php } else { ?>
<div class="text-center mt-5">
  <i class="bi bi-bell-slash text-muted fs-1"></i>
  <p class="text-muted mt-3">Belum ada notifikasi.</p>
</div>
<?php } ?>
</div>

<?php include "layout/footer.php"; ?>
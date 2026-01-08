<?php
include "layout/header.php";
include "../config/database.php";
include "layout/sidebar.php";
?>

<style>
.page-title {
    font-weight: 700;
}
</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title">
        <i class="bi bi-bar-chart"></i> Laporan dan Riwayat Penjualan
    </h4>
</div>

<!-- TABS -->
<ul class="nav nav-tabs" id="reportTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="transaksi-tab" data-bs-toggle="tab" data-bs-target="#transaksi" type="button" role="tab">Riwayat Transaksi per Pelanggan</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="penjualan-tab" data-bs-toggle="tab" data-bs-target="#penjualan" type="button" role="tab">Laporan Penjualan</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="stok-tab" data-bs-toggle="tab" data-bs-target="#stok" type="button" role="tab">Laporan Stok Menipis</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="terlaris-tab" data-bs-toggle="tab" data-bs-target="#terlaris" type="button" role="tab">Produk Terlaris</button>
  </li>
</ul>

<div class="tab-content mt-4" id="reportTabsContent">
  <!-- Riwayat Transaksi per Pelanggan -->
  <div class="tab-pane fade show active" id="transaksi" role="tabpanel">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Riwayat Transaksi per Pelanggan</h5>
        <form method="GET" class="mb-3">
          <div class="row">
            <div class="col-md-4">
              <select name="customer" class="form-select">
                <option value="">Pilih Pelanggan</option>
                <?php
                $customers = mysqli_query($conn, "SELECT * FROM users WHERE role='customer'");
                while ($c = mysqli_fetch_assoc($customers)) {
                  echo "<option value='{$c['id_user']}' " . (isset($_GET['customer']) && $_GET['customer'] == $c['id_user'] ? 'selected' : '') . ">{$c['username']}</option>";
                }
                ?>
              </select>
            </div>
            <div class="col-md-2">
              <button class="btn btn-primary">Filter</button>
            </div>
          </div>
        </form>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>ID Order</th>
              <th>Tanggal</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (isset($_GET['customer']) && !empty($_GET['customer'])) {
              $id_user = $_GET['customer'];
              $orders = mysqli_query($conn, "SELECT * FROM orders WHERE id_user='$id_user' ORDER BY tanggal_order DESC");
              while ($o = mysqli_fetch_assoc($orders)) {
                echo "<tr>
                  <td>{$o['id_order']}</td>
                  <td>{$o['tanggal_order']}</td>
                  <td>Rp " . number_format($o['total']) . "</td>
                  <td>{$o['status']}</td>
                </tr>";
              }
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Laporan Penjualan -->
  <div class="tab-pane fade" id="penjualan" role="tabpanel">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Laporan Penjualan</h5>
        <form method="GET" class="mb-3">
          <div class="row">
            <div class="col-md-3">
              <input type="date" name="start_date" class="form-control" value="<?= isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01') ?>">
            </div>
            <div class="col-md-3">
              <input type="date" name="end_date" class="form-control" value="<?= isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d') ?>">
            </div>
            <div class="col-md-2">
              <select name="period" class="form-select">
                <option value="daily" <?= isset($_GET['period']) && $_GET['period'] == 'daily' ? 'selected' : '' ?>>Harian</option>
                <option value="weekly" <?= isset($_GET['period']) && $_GET['period'] == 'weekly' ? 'selected' : '' ?>>Mingguan</option>
                <option value="monthly" <?= isset($_GET['period']) && $_GET['period'] == 'monthly' ? 'selected' : '' ?>>Bulanan</option>
              </select>
            </div>
            <div class="col-md-2">
              <button class="btn btn-primary">Generate</button>
            </div>
          </div>
        </form>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Periode</th>
              <th>Total Penjualan</th>
              <th>Jumlah Order</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (isset($_GET['start_date']) && isset($_GET['end_date'])) {
              $start = $_GET['start_date'];
              $end = $_GET['end_date'];
              $period = $_GET['period'];

              if ($period == 'daily') {
                $group = "DATE(tanggal_order)";
              } elseif ($period == 'weekly') {
                $group = "YEARWEEK(tanggal_order)";
              } else {
                $group = "DATE_FORMAT(tanggal_order, '%Y-%m')";
              }

              $sales = mysqli_query($conn, "SELECT $group AS periode, SUM(total) AS total, COUNT(*) AS jumlah FROM orders WHERE tanggal_order BETWEEN '$start' AND '$end' GROUP BY $group ORDER BY periode DESC");
              while ($s = mysqli_fetch_assoc($sales)) {
                echo "<tr>
                  <td>{$s['periode']}</td>
                  <td>Rp " . number_format($s['total']) . "</td>
                  <td>{$s['jumlah']}</td>
                </tr>";
              }
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Laporan Stok Menipis -->
  <div class="tab-pane fade" id="stok" role="tabpanel">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Laporan Stok Menipis (Stok < 10)</h5>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Nama Produk</th>
              <th>Stok</th>
              <th>Harga</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $low_stock = mysqli_query($conn, "SELECT * FROM products WHERE stok < 10 ORDER BY stok ASC");
            while ($p = mysqli_fetch_assoc($low_stock)) {
              echo "<tr>
                <td>{$p['nama_product']}</td>
                <td>{$p['stok']}</td>
                <td>Rp " . number_format($p['harga']) . "</td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Produk Terlaris -->
  <div class="tab-pane fade" id="terlaris" role="tabpanel">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Produk Terlaris</h5>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Nama Produk</th>
              <th>Total Terjual</th>
              <th>Pendapatan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $top_products = mysqli_query($conn, "SELECT products.nama_product, SUM(order_detail.qty) AS total_qty, SUM(order_detail.qty * order_detail.harga) AS revenue FROM order_detail JOIN products ON order_detail.id_product = products.id_product GROUP BY order_detail.id_product ORDER BY total_qty DESC LIMIT 10");
            while ($p = mysqli_fetch_assoc($top_products)) {
              echo "<tr>
                <td>{$p['nama_product']}</td>
                <td>{$p['total_qty']}</td>
                <td>Rp " . number_format($p['revenue']) . "</td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include "layout/footer.php"; ?>
<?php

include "layout/header.php";
include "../config/database.php";

$produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$kategori = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM categories"));
$order = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE status='Pending'"));

// Hitung Omset (total penjualan dari orders selesai)
$omset_query = mysqli_query($conn, "SELECT SUM(total) as omset FROM orders WHERE status='Selesai'");
$omset_row = mysqli_fetch_assoc($omset_query);
$omset = $omset_row['omset'] ?? 0;

// Hitung Keuntungan (asumsi margin 30%)
$keuntungan = $omset * 0.7;

// Hitung Total Pendapatan dari semua order (tidak hanya selesai)
$total_pendapatan_query = mysqli_query($conn, "SELECT SUM(total) as total FROM orders");
$total_pendapatan_row = mysqli_fetch_assoc($total_pendapatan_query);
$total_pendapatan = $total_pendapatan_row['total'] ?? 0;

// Data untuk grafik penjualan bulanan
$sales_data = [];
for ($i = 11; $i >= 0; $i--) {
    $date = date('Y-m', strtotime("-$i months"));
    $month_query = mysqli_query($conn, "SELECT SUM(total) as total FROM orders WHERE DATE_FORMAT(tanggal_order, '%Y-%m') = '$date'");
    $month_row = mysqli_fetch_assoc($month_query);
    $sales_data[] = $month_row['total'] ?? 0;
}
$sales_labels = [];
for ($i = 11; $i >= 0; $i--) {
    $sales_labels[] = date('M Y', strtotime("-$i months"));
}

// Order Status Distribution
$status_distribution = [];
$status_query = mysqli_query($conn, "SELECT status, COUNT(*) as count FROM orders GROUP BY status");
while ($row = mysqli_fetch_assoc($status_query)) {
    $status_distribution[] = $row;
}

// Get recent orders
$recent_orders = [];
$recent_query = mysqli_query($conn, "SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.id_user = u.id_user ORDER BY o.tanggal_order DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($recent_query)) {
    $recent_orders[] = $row;
}

?>

<!-- Welcome Alert -->
<div class="alert alert-info mb-4" role="alert">
    <div class="d-flex">
        <div>
            <h4 class="alert-heading"><i class="bi bi-info-circle"></i> Selamat Datang di Dashboard Admin!</h4>
            <p class="mb-0">Kelola produk, kategori, pesanan, dan laporan penjualan dengan mudah. Gunakan menu navigasi di sebelah kiri untuk mengakses fitur-fitur admin.</p>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <!-- Total Produk -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Total Produk</h6>
                        <h3 class="text-primary"><?= $produk ?></h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #00a7ff; opacity: 0.2;">
                        <i class="bi bi-box-fill"></i>
                    </div>
                </div>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-arrow-up"></i> Kelola semua produk
                </small>
            </div>
        </div>
    </div>

    <!-- Kategori -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Kategori</h6>
                        <h3 class="text-success"><?= $kategori ?></h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #28a745; opacity: 0.2;">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                </div>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-arrow-up"></i> Kategori aktif
                </small>
            </div>
        </div>
    </div>

    <!-- Total Pesanan -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Total Pesanan</h6>
                        <h3 class="text-warning"><?= $order ?></h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #ffc107; opacity: 0.2;">
                        <i class="bi bi-receipt-fill"></i>
                    </div>
                </div>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-arrow-up"></i> Semua pesanan
                </small>
            </div>
        </div>
    </div>

    <!-- Pesanan Pending -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Pesanan Pending</h6>
                        <h3 class="text-danger"><?= $pending ?></h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #dc3545; opacity: 0.2;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-alert-circle"></i> Menunggu pembayaran
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Financial Statistics -->
<div class="row g-3 mb-4">
    <!-- Total Pendapatan -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Total Pendapatan</h6>
                        <h3 class="text-info">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #17a2b8; opacity: 0.2;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Omset Selesai -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Omset (Selesai)</h6>
                        <h3 class="text-success">Rp <?= number_format($omset, 0, ',', '.') ?></h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #28a745; opacity: 0.2;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Keuntungan -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Keuntungan (30%)</h6>
                        <h3 class="text-primary">Rp <?= number_format($keuntungan, 0, ',', '.') ?></h3>
                    </div>
                    <div style="font-size: 2.5rem; color: #00a7ff; opacity: 0.2;">
                        <i class="bi bi-coin"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted mb-3">Aksi Cepat</h6>
                <div class="d-flex flex-column gap-2">
                    <a href="/ecommerce-elektronik/admin/produk/index.php" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Produk
                    </a>
                    <a href="/ecommerce-elektronik/admin/pesanan/index.php" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-box-arrow-down"></i> Kelola Pesanan
                    </a>
                    <a href="/ecommerce-elektronik/admin/brands.php" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-star"></i> Kelola Brand
                    </a>
                    <a href="/ecommerce-elektronik/reset.php" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin reset semua data? Tindakan ini tidak dapat dibatalkan!')">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Recent Orders -->
<div class="row g-3 mb-4">
    <!-- Sales Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-graph-up"></i> Grafik Penjualan 12 Bulan Terakhir
                </h5>
                <canvas id="salesChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Status Summary -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-pie-chart"></i> Status Pesanan
                </h5>
                <div class="list-group list-group-flush">
                    <?php foreach($status_distribution as $s) {
                        $colors = [
                            'Pending' => ['bg-danger', 'Menunggu Pembayaran'],
                            'Diproses' => ['bg-warning', 'Sedang Diproses'],
                            'Dikirim' => ['bg-info', 'Sedang Dikirim'],
                            'Selesai' => ['bg-success', 'Selesai']
                        ];
                        $color_class = $colors[$s['status']][0] ?? 'bg-secondary';
                        $label = $colors[$s['status']][1] ?? $s['status'];
                    ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge <?= $color_class ?>"><?= $s['count'] ?></span>
                            <span><?= $label ?></span>
                        </div>
                        <small class="text-muted"><?= $s['count'] ?> pesanan</small>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history"></i> Pesanan Terbaru
                    </h5>
                    <a href="/ecommerce-elektronik/admin/pesanan/index.php" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>

                <?php if (!empty($recent_orders)) { ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_orders as $order) {
                                $status_colors = [
                                    'Pending' => 'danger',
                                    'Diproses' => 'warning',
                                    'Dikirim' => 'info',
                                    'Selesai' => 'success'
                                ];
                                $color = $status_colors[$order['status']] ?? 'secondary';
                            ?>
                            <tr>
                                <td><strong>#<?= $order['id_order'] ?></strong></td>
                                <td><?= htmlspecialchars($order['username'] ?? 'Guest') ?></td>
                                <td><strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong></td>
                                <td>
                                    <span class="badge bg-<?= $color ?>">
                                        <?= $order['status'] ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($order['tanggal_order'])) ?></td>
                                <td>
                                    <a href="/ecommerce-elektronik/admin/pesanan/index.php" class="btn btn-xs btn-primary" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } else { ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Tidak ada pesanan.
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
<script>
    // Sales Chart
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($sales_labels) ?>,
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: <?= json_encode($sales_data) ?>,
                    borderColor: '#00a7ff',
                    backgroundColor: 'rgba(0, 167, 255, 0.05)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#00a7ff',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: {
                                size: 12,
                                weight: '600'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
</script>

<?php include "layout/footer.php"; ?>

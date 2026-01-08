<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Get current page for active nav highlighting
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kubik - Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

    <style>
        :root {
            --primary-1: #00a7ff;
            --primary-2: #00d1ff;
            --accent: #764ba2;
            --muted: #f1f5f9;
            --text: #23303b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--muted);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
        }

        .sidebar {
            background: linear-gradient(180deg, #00a7ff 0%, #00d1ff 100%);
            min-height: 100vh;
            padding: 30px 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
        }

        .sidebar h5 {
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav {
            gap: 8px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            border-radius: 8px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            border-left: 3px solid transparent;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white !important;
            border-left-color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.25);
            color: white !important;
            border-left-color: white;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            font-size: 1.2rem;
            min-width: 24px;
        }

        .main-content {
            padding: 30px;
            background-color: var(--muted);
            min-height: 100vh;
        }

        .top-navbar {
            background: white;
            border-bottom: 2px solid var(--primary-1);
            padding: 15px 30px;
            margin-bottom: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-navbar h6 {
            color: var(--primary-1);
            font-weight: 700;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00a7ff, #00d1ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .user-info .username {
            font-size: 0.9rem;
            color: var(--text);
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            background: white;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0, 167, 255, 0.15);
        }

        .card-body {
            padding: 20px;
        }

        .stat-card h6 {
            color: #999;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .stat-card h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
        }

        .badge {
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 6px;
        }

        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .table thead {
            background: linear-gradient(90deg, #00a7ff, #00d1ff);
            color: white;
        }

        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafb;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
        }

        .btn-primary {
            background: linear-gradient(90deg, #00a7ff, #00d1ff);
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 167, 255, 0.3);
            background: linear-gradient(90deg, #0096e6, #00c2ff);
        }

        .alert-info {
            background-color: rgba(0, 167, 255, 0.1);
            border-left: 4px solid var(--primary-1);
            border-radius: 6px;
            color: var(--text);
        }

        .alert-info .alert-heading {
            color: var(--primary-1);
            font-weight: 600;
        }

        h3, h4, h5 {
            color: var(--text);
            font-weight: 700;
        }

        .sidebar .logout-btn {
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -250px;
                top: 0;
                width: 250px;
                z-index: 1000;
                transition: left 0.3s ease;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                padding: 15px;
            }

            .top-navbar {
                flex-wrap: wrap;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="d-flex" style="min-height: 100vh;">
        <!-- Sidebar Navigation -->
        <nav class="sidebar col-md-2">
            <h5>
                <i class="bi bi-graph-up-fill"></i>
                <span>Kubik Admin</span>
            </h5>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="/ecommerce-elektronik/admin/dashboard.php" class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ecommerce-elektronik/admin/kategori/index.php" class="nav-link <?= ($current_dir == 'kategori') ? 'active' : '' ?>">
                        <i class="bi bi-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ecommerce-elektronik/admin/produk/index.php" class="nav-link <?= ($current_dir == 'produk') ? 'active' : '' ?>">
                        <i class="bi bi-box"></i>
                        <span>Produk</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ecommerce-elektronik/admin/banners.php" class="nav-link <?= ($current_page == 'banners.php') ? 'active' : '' ?>">
                        <i class="bi bi-image"></i>
                        <span>Banner</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ecommerce-elektronik/admin/pesanan/index.php" class="nav-link <?= ($current_dir == 'pesanan') ? 'active' : '' ?>">
                        <i class="bi bi-receipt"></i>
                        <span>Kelola Pesanan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ecommerce-elektronik/admin/laporan.php" class="nav-link <?= ($current_page == 'laporan.php') ? 'active' : '' ?>">
                        <i class="bi bi-bar-chart"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/ecommerce-elektronik/admin/voucher.php" class="nav-link <?= ($current_page == 'voucher.php') ? 'active' : '' ?>">
                        <i class="bi bi-tag"></i>
                        <span>Voucher & Promo</span>
                    </a>
                </li>

                <li class="nav-item logout-btn">
                    <a href="/ecommerce-elektronik/auth/logout.php" class="nav-link" style="color: #ffcccc !important;">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content col-md-10 flex-grow-1">
            <!-- Top Navigation Bar -->
            <div class="top-navbar">
                <h6>
                    <i class="bi bi-graph-up"></i>
                    Dashboard Admin
                </h6>
                <div class="user-info">
                    <div class="avatar">
                        <?= strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)) ?>
                    </div>
                    <div>
                        <div class="username"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></div>
                        <small class="text-muted">Administrator</small>
                    </div>
                </div>
            </div>

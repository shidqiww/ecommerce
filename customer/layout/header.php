<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "../config/database.php";
// compute dynamic base url (project folder path relative to webroot)
$docRoot = realpath($_SERVER['DOCUMENT_ROOT']);
$projectRoot = realpath(dirname(__DIR__, 2));
$base_url = str_replace('\\', '/', str_replace($docRoot, '', $projectRoot));
if ($base_url === '') $base_url = '/';
if ($base_url[0] !== '/') $base_url = '/'.$base_url;

// load categories: prefer data passed from controller (MVC), fallback to query
$categories_for_nav = [];
if (isset($data) && is_array($data) && isset($data['categories']) && is_array($data['categories'])) {
    $categories_for_nav = $data['categories'];
} else {
    // Fallback query jika belum ada data dari controller
    if (isset($conn) && $conn) {
        $q = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_category LIMIT 20");
        if ($q && mysqli_num_rows($q) > 0) {
            while ($r = mysqli_fetch_assoc($q)) $categories_for_nav[] = $r;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Kubik</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base_url ?>/assets/css/theme.css">
</head>
<body>

<div class="site-topbar">
    <div class="container">
        <div>Welcome to Kubik — Smart shopping, simplified</div>
        <div>Deliver to: <strong>Indonesia</strong></div>
    </div>
</div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <!-- Brand - Just Text "Kubik" -->
            <a class="navbar-brand fw-bold" href="<?= $base_url ?>/customer/index.php" style="font-size: 1.5rem; letter-spacing: 1px;">
                Kubik
            </a>
            
            <!-- Hamburger Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Collapse -->
            <div class="collapse navbar-collapse" id="mainNav">
                <!-- Center Navigation Links -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/customer/index.php">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Kategori</a>
                        <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="categoriesDropdown">
                            <?php if (!empty($categories_for_nav)) { ?>
                                <?php foreach($categories_for_nav as $cat) { ?>
                                    <li><a class="dropdown-item" href="<?= $base_url ?>/customer/index.php?category=<?= $cat['id_category'] ?>"><?= htmlspecialchars($cat['nama_category']) ?></a></li>
                                <?php } ?>
                            <?php } else { ?>
                                <li><a class="dropdown-item disabled">Tidak ada kategori</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/customer/brands.php">Brands</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/customer/deals.php">Deals</a></li>
                </ul>

                <!-- Search Form -->
                <form class="d-flex me-3 mb-2 mb-lg-0" method="GET" action="<?= $base_url ?>/customer/index.php" style="gap: 8px;">
                    <input class="form-control form-control-sm" type="search" name="search" placeholder="Search essentials, gr..." style="border-radius: 20px; min-width: 200px;">
                    <button class="btn btn-light btn-sm" type="submit" style="border-radius: 20px; white-space: nowrap;">Search</button>
                </form>

                <!-- Right Navigation Actions -->
                <div class="d-flex align-items-center gap-2">
                    <?php if (isset($_SESSION['id_user'])) { ?>
                        <a class="text-white btn btn-link btn-sm p-1" href="<?= $base_url ?>/customer/cart.php" title="Cart"><i class="bi bi-cart3" style="font-size: 1.2rem;"></i></a>
                        <a class="text-white btn btn-link btn-sm p-1" href="<?= $base_url ?>/customer/profile.php" title="Profile"><i class="bi bi-person-circle" style="font-size: 1.2rem;"></i></a>
                        <a class="text-white btn btn-link btn-sm p-1" href="<?= $base_url ?>/customer/riwayat_pesanan.php" title="Orders" style="font-size: 0.85rem;">Orders</a>
                        <a class="text-white btn btn-link btn-sm p-1 position-relative" href="<?= $base_url ?>/customer/notifications.php" title="Notifications"> 
                            <i class="bi bi-bell" style="font-size: 1.2rem;"></i>
                            <?php
                            $id_user = $_SESSION['id_user'];
                            $result = mysqli_query($conn, "SELECT * FROM notifications WHERE id_user='$id_user' AND is_read=0");
                            if ($result) {
                                    $unread = mysqli_num_rows($result);
                                    if ($unread > 0) echo " <span class='badge bg-danger position-absolute' style='font-size: 0.65rem; top: 0; right: 0;'>$unread</span>";
                            }
                            ?>
                        </a>
                        <a class="text-white btn btn-link btn-sm p-1" href="<?= $base_url ?>/auth/logout.php" title="Logout" style="font-size: 0.85rem;">Logout</a>
                    <?php } else { ?>
                        <a class="text-white btn btn-link btn-sm p-1" href="<?= $base_url ?>/auth/login.php" style="font-size: 0.85rem;">Login</a>
                        <a class="text-white btn btn-link btn-sm p-1" href="<?= $base_url ?>/auth/register.php" style="font-size: 0.85rem;">Register</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<div class="container mt-4">

<?php
include "layout/header.php";
include "../config/database.php";
include "layout/sidebar.php";

// Set banner directory using absolute path
$bannerDir = realpath(__DIR__ . "/../assets/images/banners");
if (!$bannerDir || !is_dir($bannerDir)) {
    $bannerDir = __DIR__ . "/../assets/images/banners";
    if (!is_dir($bannerDir)) {
        mkdir($bannerDir, 0755, true);
    }
}

// Ensure directory is writable
if (!is_writable($bannerDir)) {
    chmod($bannerDir, 0755);
}

$message = '';
$messageType = '';

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['banner_image'])) {
    $file = $_FILES['banner_image'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($ext, $allowed) && $file['size'] <= 2097152) { // 2MB max
            $filename = "banner_" . time() . "." . $ext;
            $target = $bannerDir . "/" . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $target)) {
                chmod($target, 0644);
                $message = "Banner uploaded successfully!";
                $messageType = "success";
            } else {
                $message = "Failed to move uploaded file. Directory may not be writable.";
                $messageType = "danger";
            }
        } else {
            $message = "Invalid file format or size. Allowed: JPG, PNG, GIF, WebP (Max 2MB)";
            $messageType = "danger";
        }
    } else {
        $message = "Upload error: " . ($file['error'] == 1 ? "File too large" : "Unknown error");
        $messageType = "danger";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $filename = basename($_GET['delete']);
    $filepath = $bannerDir . "/" . $filename;
    
    // Security check: ensure file is in the banners directory
    $realpath = realpath($filepath);
    $realbannerdir = realpath($bannerDir);
    
    if ($realpath && $realbannerdir && strpos($realpath, $realbannerdir) === 0 && file_exists($filepath) && is_file($filepath)) {
        if (unlink($filepath)) {
            $message = "Banner deleted successfully!";
            $messageType = "success";
        } else {
            $message = "Failed to delete banner.";
            $messageType = "danger";
        }
    }
}

// Get existing banners
$banners = [];
if (is_dir($bannerDir)) {
    $files = scandir($bannerDir);
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, $imageExtensions)) {
                $banners[] = $file;
            }
        }
    }
}
rsort($banners); // Sort in descending order
?>

<h4 class="mb-3">Manajemen Banner</h4>

<?php if ($message): ?>
<div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($message) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Upload Form -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
        <h6 class="mb-0"><i class="bi bi-image"></i> Upload Banner Baru</h6>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Pilih Gambar Banner</label>
                <input type="file" name="banner_image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" required>
                <small class="text-muted">Format: JPG, PNG, GIF, WebP. Ukuran maksimal: 2MB. Ukuran recommended: 1200x300px</small>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">
                    <strong>Upload Path:</strong> <?= htmlspecialchars($bannerDir) ?><br>
                    <strong>Writable:</strong> <?= is_writable($bannerDir) ? '<span class="text-success">Yes</span>' : '<span class="text-danger">No</span>' ?>
                </small>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-upload"></i> Upload Banner
            </button>
        </form>
    </div>
</div>

<!-- Banners List -->
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white" style="background: linear-gradient(90deg, #00a7ff, #00d1ff) !important;">
        <h6 class="mb-0"><i class="bi bi-collection"></i> Banner yang Ada (<?= count($banners) ?>)</h6>
    </div>
    <div class="card-body">
        <?php if (empty($banners)): ?>
        <p class="text-muted text-center">Belum ada banner. Upload banner terlebih dahulu.</p>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($banners as $banner): 
                $bannerPath = $bannerDir . "/" . $banner;
                $bannerUrl = "../../assets/images/banners/" . $banner;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="<?= htmlspecialchars($bannerUrl) ?>" class="card-img-top" alt="<?= htmlspecialchars($banner) ?>" style="height: 180px; object-fit: cover;" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22180%22%3E%3Crect fill=%22%23ccc%22 width=%22400%22 height=%22180%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22%3EImage Error%3C/text%3E%3C/svg%3E'">
                    <div class="card-body p-2">
                        <small class="text-muted d-block text-truncate" title="<?= htmlspecialchars($banner) ?>">
                            <?= htmlspecialchars($banner) ?>
                        </small>
                        <small class="text-muted d-block">
                            <?= file_exists($bannerPath) ? round(filesize($bannerPath) / 1024, 2) : '0' ?> KB
                        </small>
                    </div>
                    <div class="card-footer bg-light p-2 text-center">
                        <a href="?delete=<?= urlencode($banner) ?>" 
                           onclick="return confirm('Hapus banner ini?')" 
                           class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<hr class="my-4">

<!-- Instructions -->
<div class="alert alert-info">
    <h6 class="alert-heading"><i class="bi bi-info-circle"></i> Informasi Banner</h6>
    <ul class="mb-0 small">
        <li>Banner akan ditampilkan di carousel homepage sesuai urutan upload (terbaru di depan)</li>
        <li>Ukuran optimal untuk banner: <strong>1200 x 300 pixel</strong></li>
        <li>Format yang didukung: JPG, PNG, GIF, WebP</li>
        <li>Ukuran file maksimal: 2MB</li>
        <li>Gunakan banner berkualitas tinggi untuk tampilan terbaik</li>
    </ul>
</div>

<?php include "layout/footer.php"; ?>

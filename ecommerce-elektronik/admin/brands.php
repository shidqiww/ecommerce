<?php
include "layout/header.php";
include "../config/database.php";

// Get all brands
$brandsQuery = mysqli_query($conn, "SELECT * FROM brands ORDER BY display_order ASC");
$brands = [];
while ($row = mysqli_fetch_assoc($brandsQuery)) {
    $brands[] = $row;
}

// Handle add brand
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'add') {
        $nama = mysqli_real_escape_string($conn, $_POST['nama_brand']);
        $icon = mysqli_real_escape_string($conn, $_POST['icon']);
        $discount = mysqli_real_escape_string($conn, $_POST['discount']);
        $order = intval($_POST['display_order']);
        
        mysqli_query($conn, "INSERT INTO brands (nama_brand, icon, discount, display_order, active) VALUES ('$nama', '$icon', '$discount', '$order', 1)");
        header("Location: brands.php");
        exit;
    }
    
    elseif ($action === 'delete') {
        $id = intval($_POST['id_brand']);
        mysqli_query($conn, "DELETE FROM brands WHERE id_brand = $id");
        header("Location: brands.php");
        exit;
    }
    
    elseif ($action === 'edit') {
        $id = intval($_POST['id_brand']);
        $nama = mysqli_real_escape_string($conn, $_POST['nama_brand']);
        $icon = mysqli_real_escape_string($conn, $_POST['icon']);
        $discount = mysqli_real_escape_string($conn, $_POST['discount']);
        $order = intval($_POST['display_order']);
        
        mysqli_query($conn, "UPDATE brands SET nama_brand='$nama', icon='$icon', discount='$discount', display_order='$order' WHERE id_brand=$id");
        header("Location: brands.php");
        exit;
    }
}

// Icon options
$iconOptions = [
    'apple' => '🍎',
    'smartphone' => '📱',
    'circle' => '🔴',
    'lightning' => '⚡',
    'gamepad' => '🎮',
    'laptop' => '💻',
    'heart' => '❤️',
    'star' => '⭐',
    'fire' => '🔥',
    'gift' => '🎁',
    'truck' => '🚚',
    'camera' => '📷',
];
?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col">
            <h3><i class="bi bi-star-fill"></i> Kelola Brand Elektronik</h3>
            <p class="text-muted">Tambah, edit, atau hapus brand dari tampilan homepage</p>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                <i class="bi bi-plus-circle"></i> Tambah Brand Baru
            </button>
        </div>
    </div>

    <!-- Brands List -->
    <div class="row g-3">
        <?php foreach ($brands as $brand) { ?>
        <div class="col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div style="font-size: 3rem; margin-bottom: 15px;">
                        <?= $iconOptions[$brand['icon']] ?? '⭐' ?>
                    </div>
                    <h5 class="card-title"><?= htmlspecialchars($brand['nama_brand']) ?></h5>
                    <p class="badge bg-danger mb-2">
                        <?= htmlspecialchars($brand['discount']) ?>
                    </p>
                    <p class="text-muted small">
                        <i class="bi bi-arrow-down-up"></i> Urutan: <?= $brand['display_order'] ?>
                    </p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary flex-fill" 
                                onclick="editBrand(<?= htmlspecialchars(json_encode($brand)) ?>)"
                                data-bs-toggle="modal" data-bs-target="#editBrandModal">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <form method="POST" action="brands.php" class="d-inline flex-fill">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id_brand" value="<?= $brand['id_brand'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100" 
                                    onclick="return confirm('Yakin ingin hapus brand ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<!-- Add Brand Modal -->
<div class="modal fade" id="addBrandModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Brand Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="brands.php">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Brand</label>
                        <input type="text" class="form-control" name="nama_brand" required placeholder="Contoh: Apple">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Icon/Emoji</label>
                        <select class="form-control" name="icon" required>
                            <option value="">- Pilih Icon -</option>
                            <?php foreach ($iconOptions as $key => $icon) { ?>
                                <option value="<?= $key ?>"><?= $icon ?> <?= ucfirst($key) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Diskon</label>
                        <input type="text" class="form-control" name="discount" required placeholder="Contoh: UP TO 80% OFF">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" class="form-control" name="display_order" value="0" min="0">
                        <small class="text-muted">Angka kecil tampil lebih depan</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Brand</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Brand Modal -->
<div class="modal fade" id="editBrandModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Brand</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="brands.php">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id_brand" id="edit_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Brand</label>
                        <input type="text" class="form-control" name="nama_brand" id="edit_nama" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Icon/Emoji</label>
                        <select class="form-control" name="icon" id="edit_icon" required>
                            <?php foreach ($iconOptions as $key => $icon) { ?>
                                <option value="<?= $key ?>"><?= $icon ?> <?= ucfirst($key) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Diskon</label>
                        <input type="text" class="form-control" name="discount" id="edit_discount" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Urutan Tampilan</label>
                        <input type="number" class="form-control" name="display_order" id="edit_order" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editBrand(brand) {
    document.getElementById('edit_id').value = brand.id_brand;
    document.getElementById('edit_nama').value = brand.nama_brand;
    document.getElementById('edit_icon').value = brand.icon;
    document.getElementById('edit_discount').value = brand.discount;
    document.getElementById('edit_order').value = brand.display_order;
}
</script>

<?php include "layout/footer.php"; ?>

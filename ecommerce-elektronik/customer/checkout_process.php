<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$tanggal = date("Y-m-d H:i:s");

// sanitize incoming fields
$shipping_cost = isset($_POST['shipping_cost']) ? (int)$_POST['shipping_cost'] : 10000;
$discount_amount = isset($_POST['discount_amount']) ? (int)$_POST['discount_amount'] : 0;
$voucher_code = isset($_POST['voucher_code']) ? mysqli_real_escape_string($conn, $_POST['voucher_code']) : '';
$metode_pembayaran = isset($_POST['metode_pembayaran']) ? mysqli_real_escape_string($conn, $_POST['metode_pembayaran']) : '';
$posted_id_alamat = isset($_POST['id_alamat']) ? (int)$_POST['id_alamat'] : 0;
$nama_alamat = isset($_POST['nama_alamat']) ? mysqli_real_escape_string($conn, $_POST['nama_alamat']) : '';
$alamat_text = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';
$telepon = isset($_POST['telepon']) ? mysqli_real_escape_string($conn, $_POST['telepon']) : '';

// Calculate cart subtotal or direct purchase subtotal
$is_direct_purchase = isset($_POST['is_direct_purchase']) && $_POST['is_direct_purchase'] == '1';
$subtotal = 0;

if ($is_direct_purchase) {
    // Direct purchase from product detail page
    $direct_product_id = isset($_POST['direct_product_id']) ? (int)$_POST['direct_product_id'] : 0;
    $direct_qty = isset($_POST['direct_qty']) ? (int)$_POST['direct_qty'] : 1;
    
    if ($direct_product_id > 0) {
        $prodQuery = mysqli_query($conn, "SELECT harga FROM products WHERE id_product='$direct_product_id'");
        if ($prodQuery && $prod = mysqli_fetch_assoc($prodQuery)) {
            $subtotal = $prod['harga'] * $direct_qty;
        }
    }
} else {
    // Normal cart checkout
    $cart = mysqli_query($conn,
        "SELECT cart.*, products.harga
         FROM cart
         JOIN products ON cart.id_product = products.id_product
         WHERE cart.id_user='$id_user'"
    );

    while ($c = mysqli_fetch_assoc($cart)) {
        $subtotal += $c['harga'] * $c['qty'];
    }
}

// Handle alamat: if user selected existing alamat, fetch it; if provided new alamat, insert into table if exists
$use_id_alamat = 0;
$final_alamat_text = '';
if ($posted_id_alamat) {
    $r = mysqli_query($conn, "SELECT * FROM alamat WHERE id_alamat='$posted_id_alamat' AND id_user='$id_user' LIMIT 1");
    if ($r && mysqli_num_rows($r) > 0) {
        $row = mysqli_fetch_assoc($r);
        $use_id_alamat = (int)$row['id_alamat'];
        $final_alamat_text = $row['nama_alamat'] . ' — ' . $row['alamat'];
    }
}

// if user provided a new address (nama_alamat or alamat_text), try to insert into `alamat` table
if (!$use_id_alamat && ($nama_alamat || $alamat_text)) {
    // check if table exists
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'alamat'");
    if ($check && mysqli_num_rows($check) > 0) {
        $ins_n = mysqli_real_escape_string($conn, $nama_alamat);
        $ins_a = mysqli_real_escape_string($conn, $alamat_text);
        $ins_t = mysqli_real_escape_string($conn, $telepon);
        mysqli_query($conn, "INSERT INTO alamat (id_user, nama_alamat, alamat, telepon) VALUES ('$id_user', '$ins_n', '$ins_a', '$ins_t')");
        $use_id_alamat = mysqli_insert_id($conn);
        $final_alamat_text = $nama_alamat . ' — ' . $alamat_text;
    } else {
        // fallback to storing plain alamat text
        $final_alamat_text = $alamat_text;
    }
}

// if still empty, leave as empty string
if (!$final_alamat_text) $final_alamat_text = '';

// compute final total including shipping & discount
$final_total = max(0, $subtotal + $shipping_cost - $discount_amount);

// Define status first
$status = 'Pending';

// 1️⃣ Simpan ke ORDERS (store final total and alamat text)
mysqli_query($conn,
    "INSERT INTO orders (id_user, tanggal_order, alamat, total, status)
     VALUES ('$id_user', '$tanggal', '".mysqli_real_escape_string($conn, $final_alamat_text)."', '$final_total', '$status')"
);

$id_order = mysqli_insert_id($conn);

// Handle upload bukti jika ada
if ($metode_pembayaran == 'cod') {
    $status = 'Diproses'; // COD langsung diproses
    mysqli_query($conn, "UPDATE orders SET status='Diproses' WHERE id_order='$id_order'");
} elseif (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
    $file = $_FILES['bukti'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $namaFile = "bukti_" . time() . "." . $ext;

    $allowed = ['jpg', 'jpeg', 'png'];
    if (in_array(strtolower($ext), $allowed)) {
        $target = "../assets/bukti/" . $namaFile;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            mysqli_query($conn, "UPDATE orders SET bukti_bayar='$namaFile' WHERE id_order='$id_order'");
            $status = 'Diproses';
        }
    }
} else {
    // Debug: echo "File tidak ada atau error: " . $_FILES['bukti']['error'];
}

// 2️⃣ Simpan ke ORDER_DETAIL
if ($is_direct_purchase) {
    // Direct purchase: insert single product
    $direct_product_id = isset($_POST['direct_product_id']) ? (int)$_POST['direct_product_id'] : 0;
    $direct_qty = isset($_POST['direct_qty']) ? (int)$_POST['direct_qty'] : 1;
    
    if ($direct_product_id > 0) {
        $prodQuery = mysqli_query($conn, "SELECT harga FROM products WHERE id_product='$direct_product_id'");
        if ($prodQuery && $prod = mysqli_fetch_assoc($prodQuery)) {
            mysqli_query($conn,
                "INSERT INTO order_detail (id_order, id_product, qty, harga)
                 VALUES ('$id_order', '$direct_product_id', '$direct_qty', '{$prod['harga']}')"
            );

            // 3️⃣ Kurangi stok
            mysqli_query($conn,
                "UPDATE products
                 SET stok = stok - $direct_qty
                 WHERE id_product='$direct_product_id'"
            );
        }
    }
} else {
    // Normal cart checkout
    $cart = mysqli_query($conn,
        "SELECT cart.*, products.harga
         FROM cart
         JOIN products ON cart.id_product = products.id_product
         WHERE cart.id_user='$id_user'"
    );

    while ($c = mysqli_fetch_assoc($cart)) {

        mysqli_query($conn,
            "INSERT INTO order_detail (id_order, id_product, qty, harga)
             VALUES ('$id_order', '$c[id_product]', '$c[qty]', '$c[harga]')"
        );

        // 3️⃣ Kurangi stok
        mysqli_query($conn,
            "UPDATE products
             SET stok = stok - $c[qty]
             WHERE id_product='$c[id_product]'"
        );
    }

    // 4️⃣ Hapus cart
    mysqli_query($conn, "DELETE FROM cart WHERE id_user='$id_user'");
}

// Try to update order with extra metadata if columns exist
$cols = [];
$check = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'shipping_cost'");
if ($check && mysqli_num_rows($check)>0) {
    $cols[] = "shipping_cost='$shipping_cost'";
}
$check = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'discount_amount'");
if ($check && mysqli_num_rows($check)>0) {
    $cols[] = "discount_amount='$discount_amount'";
}
$check = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'voucher_code'");
if ($check && mysqli_num_rows($check)>0) {
    $cols[] = "voucher_code='".mysqli_real_escape_string($conn,$voucher_code)."'";
}
$check = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'metode_pembayaran'");
if ($check && mysqli_num_rows($check)>0) {
    $cols[] = "metode_pembayaran='".mysqli_real_escape_string($conn,$metode_pembayaran)."'";
}
$check = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'id_alamat'");
if ($check && mysqli_num_rows($check)>0) {
    $cols[] = "id_alamat='".(int)$use_id_alamat."'";
}
$check = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'telepon'");
if ($check && mysqli_num_rows($check)>0) {
    $cols[] = "telepon='".mysqli_real_escape_string($conn,$telepon)."'";
}
if (count($cols)>0) {
    mysqli_query($conn, "UPDATE orders SET " . implode(',', $cols) . " WHERE id_order='$id_order'");
}

header("Location: success.php");

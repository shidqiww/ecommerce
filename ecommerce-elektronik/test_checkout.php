<?php
session_start();
require_once 'config/database.php';

// Simulate being logged in as user 2
$_SESSION['id_user'] = 2;
$id_user = 2;

echo "<h2>Checkout Flow Test</h2>";
echo "<hr>";

// Test 1: Check user exists
echo "<h3>Test 1: User Check</h3>";
$userQuery = mysqli_query($conn, "SELECT id_user, nama FROM users WHERE id_user = $id_user");
if ($user = mysqli_fetch_assoc($userQuery)) {
    echo "✓ User found: " . htmlspecialchars($user['nama']) . "<br>";
} else {
    echo "✗ User not found<br>";
    exit;
}
echo "<hr>";

// Test 2: Check addresses
echo "<h3>Test 2: Address Check</h3>";
$alamatQuery = mysqli_query($conn, "SELECT id_alamat, nama_alamat, alamat FROM alamat WHERE id_user = $id_user");
$addresses = [];
if (mysqli_num_rows($alamatQuery) > 0) {
    while ($a = mysqli_fetch_assoc($alamatQuery)) {
        $addresses[] = $a;
        echo "✓ Address {$a['id_alamat']}: " . htmlspecialchars($a['nama_alamat']) . " - " . htmlspecialchars(substr($a['alamat'], 0, 30)) . "<br>";
    }
} else {
    echo "✗ No addresses found<br>";
}
echo "<hr>";

// Test 3: Check products
echo "<h3>Test 3: Product Check</h3>";
$prodQuery = mysqli_query($conn, "SELECT id_product, nama_product, harga FROM products LIMIT 3");
$products = [];
if (mysqli_num_rows($prodQuery) > 0) {
    while ($p = mysqli_fetch_assoc($prodQuery)) {
        $products[] = $p;
        echo "✓ Product {$p['id_product']}: " . htmlspecialchars($p['nama_product']) . " - Rp " . number_format($p['harga']) . "<br>";
    }
} else {
    echo "✗ No products found<br>";
}
echo "<hr>";

// Test 4: Test direct purchase flow
echo "<h3>Test 4: Direct Purchase Flow Simulation</h3>";
if (!empty($products)) {
    $product = $products[0];
    $id_product = $product['id_product'];
    $qty = 2;
    $harga = $product['harga'];
    $subtotal = $harga * $qty;
    
    echo "Product: " . htmlspecialchars($product['nama_product']) . "<br>";
    echo "Qty: $qty<br>";
    echo "Harga: Rp " . number_format($harga) . "<br>";
    echo "Subtotal: Rp " . number_format($subtotal) . "<br>";
    echo "✓ Direct purchase data ready<br>";
}
echo "<hr>";

// Test 5: Test order creation
echo "<h3>Test 5: Create Test Order</h3>";
$tanggal = date('Y-m-d H:i:s');
$id_alamat = $addresses[0]['id_alamat'] ?? 1;
$total = 500000;
$status = 'Pending';

$insertOrder = mysqli_query($conn, 
    "INSERT INTO orders (id_user, tanggal_order, alamat, total, status, id_alamat)
     VALUES ('$id_user', '$tanggal', 'Test Alamat', '$total', '$status', '$id_alamat')"
);

if ($insertOrder) {
    $id_order = mysqli_insert_id($conn);
    echo "✓ Order created: ID $id_order<br>";
    
    // Insert order detail
    $insertDetail = mysqli_query($conn,
        "INSERT INTO order_detail (id_order, id_product, qty, harga)
         VALUES ('$id_order', '{$products[0]['id_product']}', 1, '{$products[0]['harga']}')"
    );
    
    if ($insertDetail) {
        echo "✓ Order detail inserted<br>";
    } else {
        echo "✗ Order detail insert failed: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "✗ Order creation failed: " . mysqli_error($conn) . "<br>";
}
echo "<hr>";

// Test 6: Test radio button rendering
echo "<h3>Test 6: Address Radio Button Rendering</h3>";
foreach ($addresses as $a) {
    echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 5px 0;'>";
    echo "<input type='radio' name='id_alamat' id='alamat_{$a['id_alamat']}' value='{$a['id_alamat']}'>";
    echo "<label for='alamat_{$a['id_alamat']}'>";
    echo "<strong>" . htmlspecialchars($a['nama_alamat']) . "</strong><br>";
    echo "<small>" . htmlspecialchars($a['alamat']) . "</small>";
    echo "</label>";
    echo "</div>";
}
echo "<hr>";

echo "<h3>✓ All tests completed</h3>";
echo "<p><a href='customer/checkout.php'>Go to Checkout</a></p>";
?>

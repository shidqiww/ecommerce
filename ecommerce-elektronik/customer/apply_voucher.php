<?php
header('Content-Type: application/json');
include __DIR__ . '/../config/database.php';

// read json body
$body = json_decode(file_get_contents('php://input'), true);
if (!isset($body['code'])) {
    echo json_encode(['success'=>false,'message'=>'Kode voucher tidak diberikan']);
    exit;
}
$code = mysqli_real_escape_string($conn, $body['code']);
$total = isset($body['total']) ? (int)$body['total'] : 0;

$today = date('Y-m-d');
$q = mysqli_query($conn, "SELECT * FROM voucher WHERE kode_voucher='$code' AND aktif=1 AND tanggal_mulai <= '$today' AND tanggal_akhir >= '$today' LIMIT 1");
if (!$q || mysqli_num_rows($q) == 0) {
    echo json_encode(['success'=>false,'message'=>'Voucher tidak ditemukan atau tidak aktif']);
    exit;
}
$v = mysqli_fetch_assoc($q);
if ((int)$v['min_belanja'] > 0 && $total < (int)$v['min_belanja']) {
    echo json_encode(['success'=>false,'message'=>"Voucher membutuhkan minimal belanja Rp ".number_format($v['min_belanja'])]);
    exit;
}

$discount_amount = 0;
if ($v['tipe'] == 'percent') {
    $discount_amount = (int) floor($total * ((float)$v['diskon']/100));
    if ((int)$v['max_diskon'] > 0 && $discount_amount > (int)$v['max_diskon']) {
        $discount_amount = (int)$v['max_diskon'];
    }
} else {
    $discount_amount = (int)$v['diskon'];
}

echo json_encode(['success'=>true,'message'=>"Voucher diterapkan: -Rp ".number_format($discount_amount),'discount'=>$discount_amount]);

?>
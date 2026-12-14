<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

function getClientIpAddress(): string {
    $headers = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($headers as $h) {
        if (!empty($_SERVER[$h])) {
            $parts = explode(',', $_SERVER[$h]);
            $ip = trim($parts[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}

$clientIp = getClientIpAddress();

try {
    $blkStmt = $pdo->prepare("SELECT id, reason FROM blocked_ips WHERE ip_address = ? LIMIT 1");
    $blkStmt->execute([$clientIp]);
    if ($blkStmt->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'blocked' => true,
            'message' => 'দুঃখিত, এই IP (' . $clientIp . ') থেকে অর্ডার করা সাময়িকভাবে ব্লক করা হয়েছে।'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
} catch (Throwable $e) {
    // ignore
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON payload'], JSON_UNESCAPED_UNICODE);
    exit;
}

$orderId = trim($data['orderId'] ?? '');
$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$address = trim($data['address'] ?? '');
$deliveryArea = trim($data['deliveryAreaText'] ?? '');
$paymentMethod = trim($data['paymentMethod'] ?? 'cod');
$bkashNum = trim($data['bkashNum'] ?? '');
$bkashTrx = trim($data['bkashTrx'] ?? '');
$cart = is_array($data['cart'] ?? null) ? $data['cart'] : [];
$subtotal = intval($data['subtotal'] ?? 0);
$bkashDiscount = intval($data['bkashDiscount'] ?? 0);
$shipping = intval($data['shipping'] ?? 0);
$grandTotal = intval($data['grandTotal'] ?? 0);

if ($orderId === '') {
    $orderId = 'DB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
}

if ($name === '' || $phone === '' || $address === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'নাম, মোবাইল নম্বর ও ঠিকানা আবশ্যক'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO `orders`
        (`order_id`, `name`, `phone`, `address`, `delivery_area`, `payment_method`, `bkash_num`, `bkash_trx`, `items_json`, `subtotal`, `bkash_discount`, `shipping`, `grand_total`, `customer_ip`, `order_status`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");

    $stmt->execute([
        $orderId,
        $name,
        $phone,
        $address,
        $deliveryArea,
        $paymentMethod,
        $bkashNum,
        $bkashTrx,
        json_encode($cart, JSON_UNESCAPED_UNICODE),
        $subtotal,
        $bkashDiscount,
        $shipping,
        $grandTotal,
        $clientIp
    ]);

    echo json_encode([
        'success' => true,
        'order_id' => $orderId,
        'db_id' => $pdo->lastInsertId()
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

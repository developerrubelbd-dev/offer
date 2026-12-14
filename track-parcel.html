<?php
header('Content-Type: application/json');
require_once 'db.php';

$phone = trim($_GET['phone'] ?? '');
if (empty($phone)) {
    echo json_encode(['status' => 'error', 'orders' => []]);
    exit;
}

$settings = $pdo->query("SELECT steadfast_api_key, steadfast_secret_key FROM site_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT order_id, name, phone, address, grand_total, order_status, steadfast_consignment_id, steadfast_tracking_code, created_at FROM orders WHERE phone LIKE ? ORDER BY id DESC");
$stmt->execute(["%$phone%"]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($orders as &$ord) {
    $ord['live_courier_status'] = '';
    if (!empty($ord['steadfast_tracking_code']) && !empty($settings['steadfast_api_key']) && !empty($settings['steadfast_secret_key'])) {
        $ch = curl_init("https://portal.packzy.com/api/v1/status_by_trackingcode/" . urlencode($ord['steadfast_tracking_code']));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Api-Key: " . $settings['steadfast_api_key'],
            "Secret-Key: " . $settings['steadfast_secret_key'],
            "Content-Type: application/json"
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        $json = json_decode($res, true);
        if (isset($json['delivery_status'])) {
            $ord['live_courier_status'] = strtoupper(str_replace('_', ' ', $json['delivery_status']));
        }
    }
}

echo json_encode(['status' => 'success', 'orders' => $orders]);
?>

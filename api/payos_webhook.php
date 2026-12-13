<?php
/**
 * API Webhook nhận thông báo thanh toán từ PayOS
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$requestBody = file_get_contents('php://input');
$webhookData = json_decode($requestBody, true);

if (!$webhookData || !isset($webhookData['data']) || !is_array($webhookData['data']) || !isset($webhookData['signature']) || !is_string($webhookData['signature'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$payosChecksumKey = getenv('PAYOS_CHECKSUM_KEY') ?: ($_ENV['PAYOS_CHECKSUM_KEY'] ?? '');
if (empty($payosChecksumKey)) {
    echo json_encode(['success' => false, 'message' => 'Checksum Key is not configured']);
    exit;
}

$data = $webhookData['data'];
$signature = $webhookData['signature'];

$signData = [];
foreach ($data as $k => $v) {
    if (is_array($v)) continue;
    $signData[$k] = $v;
}
ksort($signData);

$queryArr = [];
foreach ($signData as $k => $v) {
    $queryArr[] = $k . '=' . $v;
}
$queryString = implode('&', $queryArr);
$calculatedSignature = hash_hmac('sha256', $queryString, $payosChecksumKey);

if (!hash_equals($calculatedSignature, $signature)) {
    echo json_encode(['success' => false, 'message' => 'Invalid signature']);
    exit;
}

$orderCode = $data['orderCode'] ?? 0;
$code = (string) ($data['code'] ?? '');
$reference = trim((string) ($data['reference'] ?? ($data['paymentLinkId'] ?? '')));

if ($code !== '00') {
    echo json_encode(['success' => true, 'message' => 'Payment not successful, ignoring']);
    exit;
}

$db = db();
$orderId = (int) $orderCode;
if ($orderId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid order']);
    exit;
}

try {
    // Tạo bảng lưu reference webhook để chống replay/duplicate
    $db->query("
        CREATE TABLE IF NOT EXISTS payos_webhook_events (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            reference VARCHAR(128) NOT NULL,
            amount INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_order_ref (order_id, reference)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $db->beginTransaction();

    $order = $db->selectOne(
        "SELECT total_amount, payment_status, order_status, payment_method FROM orders WHERE order_id = ? FOR UPDATE",
        [$orderId]
    );

    if (!$order) {
        $db->rollback();
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }

    if ($reference !== '') {
        $existingEvent = $db->selectOne(
            "SELECT id FROM payos_webhook_events WHERE order_id = ? AND reference = ? LIMIT 1",
            [$orderId, $reference]
        );
        if ($existingEvent) {
            $db->commit();
            echo json_encode(['success' => true, 'message' => 'Duplicate webhook ignored']);
            exit;
        }
        $db->insert(
            "INSERT INTO payos_webhook_events (order_id, reference, amount) VALUES (?, ?, ?)",
            [$orderId, $reference, (int) ($data['amount'] ?? 0)]
        );
    }

    if (($order['payment_status'] ?? '') === 'paid') {
        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Order already paid']);
        exit;
    }

    if (in_array($order['order_status'] ?? '', ['cancelled', 'returned', 'delivered'], true) || ($order['payment_method'] ?? '') === 'cod') {
        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Order state ineligible for PayOS confirmation']);
        exit;
    }

    $paidAmount = (int) ($data['amount'] ?? 0);
    if ($paidAmount >= (int) $order['total_amount']) {
        $db->update(
            "UPDATE orders SET payment_status = 'paid', order_status = 'confirmed', updated_at = NOW() WHERE order_id = ? AND payment_status != 'paid'",
            [$orderId]
        );
        try {
            $db->insert(
                "INSERT INTO order_status_logs (order_id, old_status, new_status, note) VALUES (?, ?, 'confirmed', ?)",
                [$orderId, (string) ($order['order_status'] ?? 'pending'), 'PayOS webhook confirmed payment']
            );
        } catch (Exception $logEx) {
            // Optional log table
        }
        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Order updated successfully']);
    } else {
        $db->update(
            "UPDATE orders SET payment_status = 'partial_paid', note = CONCAT(COALESCE(note, ''), '\n[PayOS]: Thanh toán thiếu (', ?, ' / ', ?, ')'), updated_at = NOW() WHERE order_id = ? AND payment_status != 'paid'",
            [$paidAmount, (int) $order['total_amount'], $orderId]
        );
        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Partial payment recorded']);
    }
} catch (Exception $e) {
    if ($db) {
        try { $db->rollback(); } catch (Exception $rb) {}
    }
    error_log('PayOS webhook error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal server error']);
}

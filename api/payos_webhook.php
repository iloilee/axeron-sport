<?php
/**
 * API Webhook nhận thông báo thanh toán từ PayOS
 */
require_once __DIR__ . '/../config/database.php';

// Đảm bảo trả về JSON
header('Content-Type: application/json');

// Lấy raw body
$requestBody = file_get_contents('php://input');
$webhookData = json_decode($requestBody, true);

if (!$webhookData || !isset($webhookData['data']) || !is_array($webhookData['data']) || !isset($webhookData['signature']) || !is_string($webhookData['signature'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$payosChecksumKey = getenv('PAYOS_CHECKSUM_KEY') ?: $_ENV['PAYOS_CHECKSUM_KEY'] ?? '';

if (empty($payosChecksumKey)) {
    echo json_encode(['success' => false, 'message' => 'Checksum Key is not configured']);
    exit;
}

$data = $webhookData['data'];
$signature = $webhookData['signature'];

// Tạo chuỗi ký (Signature verification)
$signData = [];
// Chỉ lấy các trường có giá trị, các trường null/empty có thể gây lỗi signature tùy phiên bản API, 
// nhưng chuẩn nhất của PayOS là lấy tất cả dữ liệu bên trong biến "data"
foreach ($data as $k => $v) {
    if (is_array($v)) continue; // Bỏ qua mảng lồng nhau nếu có
    $signData[$k] = $v;
}
ksort($signData);

$queryArr = [];
foreach ($signData as $k => $v) {
    $queryArr[] = $k . '=' . $v;
}
$queryString = implode('&', $queryArr);

$calculatedSignature = hash_hmac('sha256', $queryString, $payosChecksumKey);

// Nếu signature khớp, nghĩa là request an toàn và chuẩn xác từ PayOS
if (hash_equals($calculatedSignature, $signature)) {
    // Lấy thông tin orderCode và trạng thái
    $orderCode = $data['orderCode'] ?? 0;
    $code = $data['code'] ?? ''; // "00" nghĩa là thanh toán thành công
    
    if ($code == '00') {
        $db = db();
        
        // Cập nhật trạng thái payment của đơn hàng trong DB
        // Do lúc gửi API lên PayOS, ta truyền orderCode = order_id
        $orderId = (int)$orderCode;
        
        $order = $db->selectOne("SELECT total_amount, payment_status FROM orders WHERE order_id = ?", [$orderId]);
        
        if ($order) {
            // Đảm bảo idempotency: không xử lý lại đơn đã thanh toán đủ
            if (($order['payment_status'] ?? '') === 'paid') {
                echo json_encode(['success' => true, 'message' => 'Order already paid']);
                exit;
            }

            $paidAmount = (int)($data['amount'] ?? 0);

            // Kiểm tra số tiền nhận được so với tổng đơn hàng
            if ($paidAmount >= (int)$order['total_amount']) {
                $db->update("UPDATE orders SET payment_status = 'paid', order_status = 'confirmed', updated_at = NOW() WHERE order_id = ? AND payment_status != 'paid'", [$orderId]);
                echo json_encode(['success' => true, 'message' => 'Order updated successfully']);
            } else {
                // Thanh toán thiếu
                $db->update("UPDATE orders SET payment_status = 'partial_paid', note = CONCAT(COALESCE(note, ''), '\n[PayOS]: Thanh toán thiếu (', ?, ' / ', ?, ')'), updated_at = NOW() WHERE order_id = ? AND payment_status != 'paid'", [$paidAmount, (int)$order['total_amount'], $orderId]);
                echo json_encode(['success' => true, 'message' => 'Partial payment recorded']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Order not found']);
        }
    } else {
        echo json_encode(['success' => true, 'message' => 'Payment not successful, ignoring']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid signature']);
}

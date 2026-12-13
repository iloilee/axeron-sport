<?php
/**
 * Trang nhận kết quả redirect từ PayOS sau khi thanh toán
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

$guestToken = (string) ($_GET['token'] ?? '');
$code = $_GET['code'] ?? null;
$cancel = $_GET['cancel'] ?? 'false';
$status = $_GET['status'] ?? ''; // Ví dụ: PAID, CANCELLED

// Lấy orderId từ orderCode (bắt buộc là số nguyên dương để chống path injection)
$orderId = (int) ($_GET['orderCode'] ?? $_GET['id'] ?? 0);

if ($orderId <= 0) {
    redirect(BASE_URL . '/');
}

if ($cancel === 'true' || $status === 'CANCELLED') {
    setFlash('error', 'Bạn đã hủy thanh toán. Đơn hàng vẫn được ghi nhận (Chờ xử lý) nhưng chưa được thanh toán.');
} elseif ($code === '00' || $status === 'PAID') {
    setFlash('success', 'Thanh toán thành công! Cảm ơn bạn đã mua sắm.');

    $payosClientId = getenv('PAYOS_CLIENT_ID') ?: $_ENV['PAYOS_CLIENT_ID'] ?? '';
    $payosApiKey = getenv('PAYOS_API_KEY') ?: $_ENV['PAYOS_API_KEY'] ?? '';

    if ($payosClientId && $payosApiKey) {
        $ch = curl_init("https://api-merchant.payos.vn/v2/payment-requests/{$orderId}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "x-client-id: $payosClientId",
            "x-api-key: $payosApiKey"
        ]);
        $result = curl_exec($ch);
        curl_close($ch);

        if ($result) {
            $response = json_decode($result, true);
            if (isset($response['code']) && (string) $response['code'] === '00') {
                $payosStatus = $response['data']['status'] ?? '';
                if ($payosStatus === 'PAID') {
                    $db = db();
                    try {
                        $db->beginTransaction();
                        $order = $db->selectOne(
                            "SELECT total_amount, order_status, payment_status FROM orders WHERE order_id = ? FOR UPDATE",
                            [$orderId]
                        );
                        if ($order && $order['order_status'] === 'pending' && $order['payment_status'] !== 'paid') {
                            $amountPaid = $response['data']['amountPaid'] ?? $response['data']['amount'] ?? 0;
                            if ((int) $amountPaid >= (int) $order['total_amount']) {
                                $db->update(
                                    "UPDATE orders SET payment_status = 'paid', order_status = 'confirmed', updated_at = NOW() WHERE order_id = ? AND order_status = 'pending' AND payment_status != 'paid'",
                                    [$orderId]
                                );
                                try {
                                    $db->insert(
                                        "INSERT INTO order_status_logs (order_id, old_status, new_status, note) VALUES (?, 'pending', 'confirmed', 'PayOS return verified payment')",
                                        [$orderId]
                                    );
                                } catch (Exception $logEx) {}
                            }
                        }
                        $db->commit();
                    } catch (Exception $e) {
                        try { $db->rollback(); } catch (Exception $rb) {}
                        error_log('PayOS return update error: ' . $e->getMessage());
                    }
                }
            }
        }
    }
} else {
    setFlash('error', 'Giao dịch thanh toán chưa hoàn tất hoặc có lỗi xảy ra.');
}

redirect(BASE_URL . "/shop/order-confirmation.php?id={$orderId}&token=" . rawurlencode($guestToken));

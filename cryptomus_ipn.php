<?php
/**
 * Cryptomus IPN (Instant Payment Notification) Handler
 * This file receives webhook notifications from Cryptomus
 */

ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/payment_config.php';

// Log all incoming requests
$logFile = __DIR__ . '/logs/cryptomus_ipn.log';
$logDir = dirname($logFile);
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

// Get the raw POST data
$rawData = file_get_contents('php://input');
file_put_contents($logFile, date('Y-m-d H:i:s') . " - Received IPN:\n" . $rawData . "\n\n", FILE_APPEND);

// Parse the IPN data
$ipnData = json_decode($rawData, true);

if (!$ipnData) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Invalid JSON\n\n", FILE_APPEND);
    http_response_code(400);
    exit('Invalid JSON');
}

// Verify signature
$receivedSignature = $_SERVER['HTTP_SIGN'] ?? '';
$calculatedSignature = md5(base64_encode($rawData) . CRYPTOMUS_API_KEY);

if ($receivedSignature !== $calculatedSignature) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Invalid signature\n\n", FILE_APPEND);
    http_response_code(400);
    exit('Invalid signature');
}

// Get database connection
$db = getDbConnection();
if (!$db) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Database connection failed\n\n", FILE_APPEND);
    http_response_code(500);
    exit('Database error');
}

try {
    $orderId = $ipnData['order_id'] ?? '';
    $paymentStatus = $ipnData['status'] ?? '';
    $paymentId = $ipnData['uuid'] ?? '';
    
    // Get transaction
    $stmt = $db->prepare("SELECT * FROM transactions WHERE order_id = :order_id");
    $stmt->execute([':order_id' => $orderId]);
    $transaction = $stmt->fetch();
    
    if (!$transaction) {
        file_put_contents($logFile, date('Y-m-d H:i:s') . " - Transaction not found: $orderId\n\n", FILE_APPEND);
        http_response_code(404);
        exit('Transaction not found');
    }
    
    // Update transaction status
    $newStatus = 'pending';
    if ($paymentStatus === 'paid' || $paymentStatus === 'paid_over') {
        $newStatus = 'completed';
        
        // Update user balance
        $stmt = $db->prepare("UPDATE users SET balance = balance + :amount WHERE id = :user_id");
        $stmt->execute([
            ':amount' => $transaction['amount'],
            ':user_id' => $transaction['user_id']
        ]);
        
        file_put_contents($logFile, date('Y-m-d H:i:s') . " - Payment completed for order: $orderId\n\n", FILE_APPEND);
    } elseif (in_array($paymentStatus, ['fail', 'cancel', 'system_fail', 'refund_process', 'refund_fail', 'refund_paid'])) {
        $newStatus = 'failed';
        file_put_contents($logFile, date('Y-m-d H:i:s') . " - Payment failed for order: $orderId (status: $paymentStatus)\n\n", FILE_APPEND);
    }
    
    // Update transaction
    $stmt = $db->prepare("UPDATE transactions SET status = :status, payment_id = :payment_id WHERE order_id = :order_id");
    $stmt->execute([
        ':status' => $newStatus,
        ':payment_id' => $paymentId,
        ':order_id' => $orderId
    ]);
    
    http_response_code(200);
    echo json_encode(['status' => 'ok']);
    
} catch (Exception $e) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n\n", FILE_APPEND);
    http_response_code(500);
    exit('Error processing IPN');
}
?>

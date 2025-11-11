<?php
/**
 * Deposit Page - Marfbet.io
 * Handles both frontend display and payment gateway integration
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Login required. Please <a href="login.php">login</a> first.');
}

// Load payment configuration
require_once __DIR__ . '/payment_config.php';

// If GET request, show the deposit form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Deposit | Marfbet.io</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                background: linear-gradient(135deg, #0b0f16, #0a0d12);
                font-family: 'Poppins', sans-serif;
                color: #fff;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                padding: 20px;
            }
            .deposit-box {
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 16px;
                padding: 28px;
                max-width: 420px;
                width: 100%;
                text-align: center;
                box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            }
            h2 {
                color: #ff3bbf;
                font-family: 'Orbitron', sans-serif;
                letter-spacing: 1px;
                text-transform: uppercase;
                margin-bottom: 20px;
                font-size: 24px;
            }
            form {
                display: flex;
                flex-direction: column;
                gap: 15px;
            }
            label {
                text-align: left;
                font-size: 14px;
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: -10px;
            }
            input, select {
                padding: 12px;
                border-radius: 10px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                background: rgba(255, 255, 255, 0.1);
                font-size: 16px;
                text-align: center;
                color: #fff;
                font-family: 'Poppins', sans-serif;
            }
            input:focus, select:focus {
                outline: none;
                border-color: #ff3bbf;
                background: rgba(255, 255, 255, 0.15);
            }
            select option {
                background: #0b0f16;
                color: #fff;
            }
            button {
                background: linear-gradient(90deg, #ff3bbf, #7b61ff);
                border: none;
                padding: 14px;
                border-radius: 10px;
                color: #fff;
                font-weight: 700;
                letter-spacing: .5px;
                cursor: pointer;
                transition: 0.2s;
                font-size: 16px;
                text-transform: uppercase;
            }
            button:hover {
                filter: brightness(1.1);
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(255, 59, 191, 0.4);
            }
            button:active {
                transform: translateY(0);
            }
            small {
                opacity: 0.75;
                display: block;
                margin-top: 10px;
                font-size: 13px;
            }
            .error {
                background: rgba(255, 0, 0, 0.2);
                border: 1px solid rgba(255, 0, 0, 0.5);
                padding: 10px;
                border-radius: 8px;
                margin-bottom: 15px;
                color: #ff6b6b;
            }
        </style>
    </head>
    <body>
        <div class="deposit-box">
            <h2>💰 Deposit Funds</h2>
            <form action="deposit.php" method="post" id="depositForm">
                <label for="amount">Amount (USD)</label>
                <input 
                    type="number" 
                    id="amount"
                    name="amount" 
                    min="10" 
                    max="10000"
                    step="0.01" 
                    value="10.00" 
                    required
                    placeholder="Enter amount">
                
                <label for="gateway">Payment Method</label>
                <select name="gateway" id="gateway" required>
                    <option value="now">💠 Crypto (NOWPayments)</option>
                    <option value="cryptomus">💳 Card / Crypto (Cryptomus)</option>
                </select>
                
                <button type="submit">Continue to Payment</button>
            </form>
            <small>Minimum deposit: $10 USD • Maximum: $10,000 USD</small>
        </div>

        <script>
            document.getElementById('depositForm').addEventListener('submit', function(e) {
                const amount = parseFloat(document.getElementById('amount').value);
                if (amount < 10) {
                    e.preventDefault();
                    alert('Minimum deposit amount is $10 USD');
                    return false;
                }
                if (amount > 10000) {
                    e.preventDefault();
                    alert('Maximum deposit amount is $10,000 USD');
                    return false;
                }
            });
        </script>
    </body>
    </html>
    <?php
    exit;
}

// ==================== BACKEND PROCESSING ====================

try {
    // Validate and sanitize input
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $gateway = isset($_POST['gateway']) ? trim($_POST['gateway']) : '';
    
    // Validate amount
    if ($amount < 10) {
        throw new Exception('Minimum deposit amount is $10 USD');
    }
    if ($amount > 10000) {
        throw new Exception('Maximum deposit amount is $10,000 USD');
    }
    
    // Validate gateway
    if (!in_array($gateway, ['now', 'cryptomus'])) {
        throw new Exception('Invalid payment gateway selected');
    }
    
    // Get user ID
    $uid = (int)$_SESSION['user_id'];
    if ($uid <= 0) {
        throw new Exception('Invalid user session');
    }
    
    // Generate unique order ID
    $orderId = 'U' . $uid . '-' . time() . '-' . bin2hex(random_bytes(4));
    
    // Get database connection
    $db = getDbConnection();
    if (!$db) {
        throw new Exception('Database connection failed');
    }
    
    // Store pending transaction in database
    $stmt = $db->prepare("
        INSERT INTO transactions (user_id, order_id, amount, gateway, status, created_at) 
        VALUES (:user_id, :order_id, :amount, :gateway, 'pending', NOW())
    ");
    $stmt->execute([
        ':user_id' => $uid,
        ':order_id' => $orderId,
        ':amount' => $amount,
        ':gateway' => $gateway
    ]);
    
    // ==================== NOWPAYMENTS ====================
    if ($gateway === 'now') {
        $payload = [
            'price_amount'      => $amount,
            'price_currency'    => 'USD',
            'order_id'          => $orderId,
            'order_description' => "Deposit for user $uid - Marfbet.io",
            'success_url'       => NOW_SUCCESS_URL,
            'cancel_url'        => NOW_CANCEL_URL,
            'ipn_callback_url'  => NOW_IPN_URL,
        ];

        $ch = curl_init('https://api.nowpayments.io/v1/invoice');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-api-key: ' . NOW_API_KEY,
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            error_log("NOWPayments cURL Error: " . $curlError);
            throw new Exception('Payment gateway connection failed. Please try again.');
        }
        
        $data = json_decode($response, true);
        
        if ($httpCode !== 200) {
            error_log("NOWPayments API Error (HTTP $httpCode): " . $response);
            $errorMsg = isset($data['message']) ? $data['message'] : 'Payment gateway error';
            throw new Exception('NOWPayments error: ' . $errorMsg);
        }
        
        if (!empty($data['invoice_url'])) {
            // Update transaction with invoice URL
            $stmt = $db->prepare("UPDATE transactions SET invoice_url = :url WHERE order_id = :order_id");
            $stmt->execute([':url' => $data['invoice_url'], ':order_id' => $orderId]);
            
            header('Location: ' . $data['invoice_url']);
            exit;
        }
        
        throw new Exception('Invalid response from NOWPayments API');
    }

    // ==================== CRYPTOMUS ====================
    if ($gateway === 'cryptomus') {
        $payload = [
            "amount" => (string)$amount,
            "currency" => "USD",
            "order_id" => $orderId,
            "url_callback" => CRYPTOMUS_IPN_URL,
            "url_success" => CRYPTOMUS_SUCCESS_URL,
            "url_return" => CRYPTOMUS_FAIL_URL,
            "is_payment_multiple" => false,
            "lifetime" => 3600
        ];

        $jsonData = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $sign = md5(base64_encode($jsonData) . CRYPTOMUS_API_KEY);

        $ch = curl_init("https://api.cryptomus.com/v1/payment");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "merchant: " . CRYPTOMUS_MERCHANT_ID,
                "sign: " . $sign,
                "Content-Type: application/json"
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            error_log("Cryptomus cURL Error: " . $curlError);
            throw new Exception('Payment gateway connection failed. Please try again.');
        }
        
        $data = json_decode($response, true);
        
        if ($httpCode !== 200) {
            error_log("Cryptomus API Error (HTTP $httpCode): " . $response);
            $errorMsg = isset($data['message']) ? $data['message'] : 'Payment gateway error';
            throw new Exception('Cryptomus error: ' . $errorMsg);
        }
        
        if (!empty($data['result']['url'])) {
            // Update transaction with payment URL
            $stmt = $db->prepare("UPDATE transactions SET invoice_url = :url WHERE order_id = :order_id");
            $stmt->execute([':url' => $data['result']['url'], ':order_id' => $orderId]);
            
            header('Location: ' . $data['result']['url']);
            exit;
        }
        
        throw new Exception('Invalid response from Cryptomus API');
    }
    
} catch (Exception $e) {
    error_log("Deposit Error: " . $e->getMessage());
    
    // Show user-friendly error page
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error | Marfbet.io</title>
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                background: linear-gradient(135deg, #0b0f16, #0a0d12);
                font-family: 'Poppins', sans-serif;
                color: #fff;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                padding: 20px;
            }
            .error-box {
                background: rgba(255, 0, 0, 0.1);
                border: 1px solid rgba(255, 0, 0, 0.3);
                border-radius: 16px;
                padding: 28px;
                max-width: 420px;
                width: 100%;
                text-align: center;
            }
            h2 {
                color: #ff3bbf;
                font-family: 'Orbitron', sans-serif;
                margin-bottom: 20px;
            }
            p { margin: 15px 0; line-height: 1.6; }
            a {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 24px;
                background: linear-gradient(90deg, #ff3bbf, #7b61ff);
                color: #fff;
                text-decoration: none;
                border-radius: 10px;
                font-weight: 700;
                transition: 0.2s;
            }
            a:hover { filter: brightness(1.1); }
        </style>
    </head>
    <body>
        <div class="error-box">
            <h2>⚠️ Error</h2>
            <p><?php echo htmlspecialchars($e->getMessage()); ?></p>
            <a href="deposit.php">← Try Again</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>

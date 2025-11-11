<?php
/**
 * Payment Gateway Configuration Template
 * 
 * INSTRUCTIONS:
 * 1. Copy this file to payment_config.php
 * 2. Replace all placeholder values with your actual credentials
 * 3. Never commit payment_config.php to version control
 */

// ==================== NOWPAYMENTS CONFIGURATION ====================
// Get your API key from: https://nowpayments.io/
define('NOW_API_KEY', 'YOUR_NOWPAYMENTS_API_KEY_HERE');

// Replace 'yourdomain.com' with your actual domain
define('NOW_SUCCESS_URL', 'https://yourdomain.com/payment_success.php');
define('NOW_CANCEL_URL', 'https://yourdomain.com/payment_cancel.php');
define('NOW_IPN_URL', 'https://yourdomain.com/nowpayments_ipn.php');

// ==================== CRYPTOMUS CONFIGURATION ====================
// Get your credentials from: https://cryptomus.com/
define('CRYPTOMUS_MERCHANT_ID', 'YOUR_CRYPTOMUS_MERCHANT_ID_HERE');
define('CRYPTOMUS_API_KEY', 'YOUR_CRYPTOMUS_API_KEY_HERE');

// Replace 'yourdomain.com' with your actual domain
define('CRYPTOMUS_SUCCESS_URL', 'https://yourdomain.com/payment_success.php');
define('CRYPTOMUS_FAIL_URL', 'https://yourdomain.com/payment_cancel.php');
define('CRYPTOMUS_IPN_URL', 'https://yourdomain.com/cryptomus_ipn.php');

// ==================== DATABASE CONFIGURATION ====================
// Update these with your database credentials
define('DB_HOST', 'localhost');        // Usually 'localhost'
define('DB_NAME', 'marfbet');          // Database name
define('DB_USER', 'root');             // Database username
define('DB_PASS', '');                 // Database password

/**
 * Get database connection
 * DO NOT MODIFY THIS FUNCTION
 */
function getDbConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

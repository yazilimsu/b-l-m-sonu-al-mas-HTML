<?php
/**
 * Setup and Diagnostic Script
 * Run this file to check if your environment is properly configured
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marfbet.io - Setup Diagnostic</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .check-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #ddd;
            background: #f9f9f9;
        }
        .check-item.success {
            border-left-color: #10b981;
            background: #ecfdf5;
        }
        .check-item.error {
            border-left-color: #ef4444;
            background: #fef2f2;
        }
        .check-item.warning {
            border-left-color: #f59e0b;
            background: #fffbeb;
        }
        .check-title {
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .check-message {
            font-size: 14px;
            color: #666;
        }
        .icon {
            font-size: 20px;
        }
        .section {
            margin: 30px 0;
        }
        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Marfbet.io Setup Diagnostic</h1>
        <p class="subtitle">Checking your environment configuration...</p>

        <?php
        $allGood = true;

        // Check PHP Version
        echo '<div class="section">';
        echo '<h2 class="section-title">PHP Environment</h2>';
        
        $phpVersion = phpversion();
        if (version_compare($phpVersion, '7.4.0', '>=')) {
            echo '<div class="check-item success">';
            echo '<div class="check-title"><span class="icon">✅</span> PHP Version</div>';
            echo '<div class="check-message">PHP ' . $phpVersion . ' (OK)</div>';
            echo '</div>';
        } else {
            echo '<div class="check-item error">';
            echo '<div class="check-title"><span class="icon">❌</span> PHP Version</div>';
            echo '<div class="check-message">PHP ' . $phpVersion . ' - Requires PHP 7.4 or higher</div>';
            echo '</div>';
            $allGood = false;
        }

        // Check Required Extensions
        $requiredExtensions = ['pdo', 'pdo_mysql', 'curl', 'json', 'mbstring'];
        foreach ($requiredExtensions as $ext) {
            if (extension_loaded($ext)) {
                echo '<div class="check-item success">';
                echo '<div class="check-title"><span class="icon">✅</span> Extension: ' . $ext . '</div>';
                echo '<div class="check-message">Loaded</div>';
                echo '</div>';
            } else {
                echo '<div class="check-item error">';
                echo '<div class="check-title"><span class="icon">❌</span> Extension: ' . $ext . '</div>';
                echo '<div class="check-message">Not loaded - Please install php-' . $ext . '</div>';
                echo '</div>';
                $allGood = false;
            }
        }

        echo '</div>';

        // Check Configuration File
        echo '<div class="section">';
        echo '<h2 class="section-title">Configuration</h2>';
        
        if (file_exists(__DIR__ . '/payment_config.php')) {
            echo '<div class="check-item success">';
            echo '<div class="check-title"><span class="icon">✅</span> Configuration File</div>';
            echo '<div class="check-message">payment_config.php exists</div>';
            echo '</div>';
            
            require_once __DIR__ . '/payment_config.php';
            
            // Check if constants are defined
            $constants = ['NOW_API_KEY', 'CRYPTOMUS_MERCHANT_ID', 'CRYPTOMUS_API_KEY', 'DB_HOST', 'DB_NAME', 'DB_USER'];
            foreach ($constants as $const) {
                if (defined($const) && constant($const) !== 'YOUR_' . $const . '_HERE' && constant($const) !== '') {
                    echo '<div class="check-item success">';
                    echo '<div class="check-title"><span class="icon">✅</span> ' . $const . '</div>';
                    echo '<div class="check-message">Configured</div>';
                    echo '</div>';
                } else {
                    echo '<div class="check-item warning">';
                    echo '<div class="check-title"><span class="icon">⚠️</span> ' . $const . '</div>';
                    echo '<div class="check-message">Not configured - Update payment_config.php</div>';
                    echo '</div>';
                }
            }
        } else {
            echo '<div class="check-item error">';
            echo '<div class="check-title"><span class="icon">❌</span> Configuration File</div>';
            echo '<div class="check-message">payment_config.php not found. Copy payment_config.example.php to payment_config.php</div>';
            echo '</div>';
            $allGood = false;
        }

        echo '</div>';

        // Check Database Connection
        echo '<div class="section">';
        echo '<h2 class="section-title">Database</h2>';
        
        if (function_exists('getDbConnection')) {
            $db = getDbConnection();
            if ($db) {
                echo '<div class="check-item success">';
                echo '<div class="check-title"><span class="icon">✅</span> Database Connection</div>';
                echo '<div class="check-message">Successfully connected to database</div>';
                echo '</div>';
                
                // Check tables
                try {
                    $tables = ['users', 'transactions'];
                    foreach ($tables as $table) {
                        $stmt = $db->query("SHOW TABLES LIKE '$table'");
                        if ($stmt->rowCount() > 0) {
                            echo '<div class="check-item success">';
                            echo '<div class="check-title"><span class="icon">✅</span> Table: ' . $table . '</div>';
                            echo '<div class="check-message">Exists</div>';
                            echo '</div>';
                        } else {
                            echo '<div class="check-item error">';
                            echo '<div class="check-title"><span class="icon">❌</span> Table: ' . $table . '</div>';
                            echo '<div class="check-message">Not found - Import database_setup.sql</div>';
                            echo '</div>';
                            $allGood = false;
                        }
                    }
                } catch (Exception $e) {
                    echo '<div class="check-item error">';
                    echo '<div class="check-title"><span class="icon">❌</span> Database Tables</div>';
                    echo '<div class="check-message">Error checking tables: ' . htmlspecialchars($e->getMessage()) . '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="check-item error">';
                echo '<div class="check-title"><span class="icon">❌</span> Database Connection</div>';
                echo '<div class="check-message">Failed to connect. Check your database credentials in payment_config.php</div>';
                echo '</div>';
                $allGood = false;
            }
        }

        echo '</div>';

        // Check File Permissions
        echo '<div class="section">';
        echo '<h2 class="section-title">File System</h2>';
        
        $logsDir = __DIR__ . '/logs';
        if (!is_dir($logsDir)) {
            mkdir($logsDir, 0755, true);
        }
        
        if (is_writable($logsDir)) {
            echo '<div class="check-item success">';
            echo '<div class="check-title"><span class="icon">✅</span> Logs Directory</div>';
            echo '<div class="check-message">Writable</div>';
            echo '</div>';
        } else {
            echo '<div class="check-item error">';
            echo '<div class="check-title"><span class="icon">❌</span> Logs Directory</div>';
            echo '<div class="check-message">Not writable - Run: chmod 755 logs/</div>';
            echo '</div>';
            $allGood = false;
        }

        echo '</div>';

        // Final Status
        echo '<div class="section">';
        if ($allGood) {
            echo '<div class="check-item success">';
            echo '<div class="check-title"><span class="icon">🎉</span> Setup Complete!</div>';
            echo '<div class="check-message">Your environment is properly configured. You can now use the payment system.</div>';
            echo '</div>';
            echo '<a href="login.php" class="btn">Go to Login Page</a>';
        } else {
            echo '<div class="check-item error">';
            echo '<div class="check-title"><span class="icon">⚠️</span> Setup Incomplete</div>';
            echo '<div class="check-message">Please fix the errors above before using the payment system.</div>';
            echo '</div>';
        }
        echo '</div>';
        ?>
    </div>
</body>
</html>

<?php
/**
 * Payment Cancel/Failed Page
 */

session_start();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled | Marfbet.io</title>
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
        .cancel-box {
            background: rgba(255, 165, 0, 0.05);
            border: 1px solid rgba(255, 165, 0, 0.3);
            border-radius: 16px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        h2 {
            color: #f59e0b;
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 15px;
            font-size: 28px;
        }
        p { margin: 15px 0; line-height: 1.6; opacity: 0.9; }
        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
        }
        a {
            padding: 12px 24px;
            background: linear-gradient(90deg, #ff3bbf, #7b61ff);
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            transition: 0.2s;
        }
        a:hover { filter: brightness(1.1); transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="cancel-box">
        <div class="icon">⚠️</div>
        <h2>Payment Cancelled</h2>
        <p>Your payment was cancelled or failed to process.</p>
        <p>No charges were made to your account.</p>
        <div class="buttons">
            <a href="deposit.php">Try Again</a>
            <a href="index.html">Go to Homepage</a>
        </div>
    </div>
</body>
</html>

<?php
/**
 * Simple Login Page for Testing
 */

session_start();

// If already logged in, redirect to deposit
if (isset($_SESSION['user_id'])) {
    header('Location: deposit.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/payment_config.php';
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        $db = getDbConnection();
        if ($db) {
            $stmt = $db->prepare("SELECT id, username, password FROM users WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: deposit.php');
                exit;
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Database connection failed';
        }
    } else {
        $error = 'Please enter username and password';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Marfbet.io</title>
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
        .login-box {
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
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            font-size: 16px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        input:focus {
            outline: none;
            border-color: #ff3bbf;
            background: rgba(255, 255, 255, 0.15);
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
        }
        .error {
            background: rgba(255, 0, 0, 0.2);
            border: 1px solid rgba(255, 0, 0, 0.5);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            color: #ff6b6b;
        }
        small {
            opacity: 0.75;
            display: block;
            margin-top: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🎮 Marfbet.io</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <small>Test credentials: testuser / test123</small>
    </div>
</body>
</html>

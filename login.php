<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUser = $_POST['username'] ?? '';
    $inputPass = $_POST['password'] ?? '';

    if ($inputUser && $inputPass) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$inputUser]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($inputPass, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password';
        }
    } else {
        $error = 'Please enter username and password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pharmacy System - Login</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        /* Additional styles for professional login page */
        body {
            background-image: url('#');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.6);
            padding: 3rem 4rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
            text-align: center;
            backdrop-filter: blur(5px);
        }
        .login-card h2 {
            margin-bottom: 2rem;
            font-weight: 800;
            color: #212529;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        label {
            display: block;
            font-weight: 700;
            color: #495057;
            margin-bottom: 0.5rem;
            letter-spacing: 0.03em;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 1.5px solid #b0bec5;
            border-radius: 8px;
            font-size: 1.15rem;
            box-sizing: border-box;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-family: inherit;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 8px rgba(0,123,255,0.6);
            background-color: #fff;
        }
        button {
            width: 100%;
            padding: 1rem 0;
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            color: white;
            font-weight: 800;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1.15rem;
            box-shadow: 0 6px 15px rgba(0,123,255,0.6);
            transition: background 0.4s ease, box-shadow 0.3s ease;
        }
        button:hover {
            background: linear-gradient(45deg, #0056b3, #003d80);
            box-shadow: 0 8px 22px rgba(0,86,179,0.8);
        }
        .error {
            color: #dc3545;
            font-weight: 700;
            margin-top: 1rem;
            letter-spacing: 0.02em;
        }
        @media (max-width: 480px) {
            .login-card {
                padding: 2rem 2rem;
                max-width: 90%;
            }
        }
    </style>
</head>
<body>
    <div class="login-card" style="background-color: rgba(255, 255, 255, 0.8);">
        <h3 style="text-align:center; font-weight: 700; margin-bottom: 1rem; color: #212529;">Health Care Hospital Khan Pur</h3>
        <h2>Login</h2>
        <form method="POST" action="login.php" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autocomplete="username" />
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" />
            </div>
            <button type="submit">Login</button>
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        </form>
    </div>
   <?php include 'footer.php'; ?>
</body>
</html>

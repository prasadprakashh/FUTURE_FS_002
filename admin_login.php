<?php
session_start();
require 'db_connect.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['secret_code'])) {
        $secret_code = trim($_POST['secret_code']);

        $stmt = $conn->prepare("SELECT * FROM admin_codes WHERE secret_code = ?");
        $stmt->bind_param("s", $secret_code);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "❌ Invalid admin code";
        }
    } else {
        $error = "❌ Secret code missing from form.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | PrimeWear</title>
  <style>
    body {
      background: linear-gradient(135deg, #2c3e50, #3498db);
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-box {
      background: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }
    .login-box h2 {
      color: #2c3e50;
      margin-bottom: 20px;
    }
    .login-box input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }
    .login-box button {
      padding: 10px 20px;
      background: #3498db;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .login-box button:hover {
      background: #2c3e50;
    }
    .error-msg {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
    }
    .admin-icon {
      font-size: 50px;
      margin-bottom: 15px;
      color: #3498db;
    }
  </style>
</head>
<body>

<div class="login-box">
  <div class="admin-icon">👨‍💼</div>
  <h2>Admin Login</h2>

  <?php if ($error): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST">
    <input type="password" name="secret_code" placeholder="Enter Admin Secret Code" required>
    <button type="submit">🔐 Login</button>
  </form>
</div>

</body>
</html>

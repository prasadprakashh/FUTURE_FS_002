<?php
session_start();

// If already logged in, redirect to homepage or buyer dashboard
if (isset($_SESSION['user'])) {
    header("Location: index.php"); // or buyer_dashboard.php
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Buyer Login - PrimeWear</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: #fff;
      padding: 50px 40px;
      width: 100%;
      max-width: 600px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      text-align: center;
      animation: fadeIn 0.8s ease;
    }

    .tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 2rem;
    }

    .tab {
      flex: 1;
      padding: 15px 0;
      cursor: pointer;
      background: #f5f5f5;
      border: 1px solid #ccc;
      transition: all 0.3s ease;
      font-weight: bold;
    }

    .tab.active {
      background: #000;
      color: #fff;
      border-color: #000;
    }

    h2 {
      color: #111;
      margin-bottom: 1.2rem;
      font-size: 24px;
    }

    .input-group {
      position: relative;
      margin-bottom: 1.2rem;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #121213;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px 15px 12px 42px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
      outline: none;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #121213;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 1rem;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #333;
    }

    p a {
      text-decoration: none;
      color: #121213;
      font-weight: 500;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .msg {
      margin-top: 10px;
      font-size: 14px;
      color: green;
    }

    .error {
      color: red;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="tabs">
      <div class="tab active" id="signInTab">SIGN IN</div>
      <div class="tab" id="registerTab">REGISTER</div>
    </div>

    <h2><i class="fas fa-user-circle"></i> Welcome Back</h2>
    <p style="margin-bottom: 25px;">Please sign in to access your full account</p>

    <!-- Login Form -->
    <form action="buyer_login_process.php" method="POST" id="loginForm">
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email address" required />
      </div>
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required />
      </div>
      <button type="submit">SIGN IN</button>
    </form>

    <!-- Lost password or Logout -->
    <p style="margin-top: 15px;">
      <a href="#">Lost your password?</a> |
      <a href="logout.php">Logout</a>
    </p>

    <?php if (isset($_GET['msg'])): ?>
      <p class="msg"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>
  </div>

  <script>
    const signInTab = document.getElementById('signInTab');
    const registerTab = document.getElementById('registerTab');

    signInTab.addEventListener('click', () => {
      signInTab.classList.add('active');
      registerTab.classList.remove('active');
    });

    registerTab.addEventListener('click', () => {
      window.location.href = 'signup.php';
    });
  </script>
</body>
</html>

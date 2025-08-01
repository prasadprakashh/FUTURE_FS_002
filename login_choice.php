<!-- login_choice.php -->
<!DOCTYPE html>
<html>
<head>
  <title>Login | PrimeWear</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f5f5;
      text-align: center;
      padding: 4rem;
    }

    h2 {
      margin-bottom: 2rem;
    }

    .btn {
      background-color: #111;
      color: white;
      padding: 0.8rem 2rem;
      margin: 1rem;
      text-decoration: none;
      display: inline-block;
      border-radius: 5px;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #333;
    }
  </style>
</head>
<body>
  <h2>Select Login Type</h2>
  <a class="btn" href="buyer_login.php">Login as Buyer</a>
  <a class="btn" href="admin_login.php">Admin</a>
</body>
</html>

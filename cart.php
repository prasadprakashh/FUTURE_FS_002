<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: buyer_login.php");
    exit();
}

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get product details for cart items
$cart_items = [];
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    $placeholders = implode(',', array_fill(0, count($_SESSION['cart']), '?'));
    $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($_SESSION['cart'])), ...$_SESSION['cart']);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $total_price += $row['price'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Your Cart - PrimeWear</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 20px;
      background: #1e1e2f;
      color: #f1f1f1;
    }
    h2 {
      text-align: center;
      color: #ffffff;
      margin-bottom: 30px;
    }
    .cart-container {
      max-width: 900px;
      margin: auto;
      background: #2b2b3d;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
    }
    .cart-item {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 1px solid #444;
    }
    .cart-item img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 10px;
      margin-right: 20px;
    }
    .cart-item h4 {
      margin: 0 0 5px;
      font-size: 18px;
    }
    .cart-item p {
      margin: 0;
      color: #ccc;
    }
    .remove-btn {
      margin-left: auto;
      background: #ff4d4d;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .remove-btn:hover {
      background: #cc0000;
    }
    .total {
      text-align: right;
      font-weight: bold;
      font-size: 22px;
      margin-top: 30px;
      color: #00e676;
    }
    .checkout-btn {
      display: block;
      margin: 30px auto 0;
      padding: 12px 24px;
      background: #00bfa5;
      color: white;
      font-size: 18px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }
    .checkout-btn:hover {
      background: #009e85;
    }
    .empty-cart {
      text-align: center;
      font-size: 20px;
      color: #ccc;
    }
  </style>
</head>
<body>

  <h2><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h2>

  <div class="cart-container">
    <?php if (empty($cart_items)): ?>
      <p class="empty-cart">🛍️ Your cart is empty. Start shopping now!</p>
    <?php else: ?>
      <?php foreach ($cart_items as $item): ?>
        <div class="cart-item">
          <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
          <div>
            <h4><?= htmlspecialchars($item['product_name']) ?></h4>
            <p>₹<?= $item['price'] ?></p>
          </div>
          <a href="remove_from_cart.php?id=<?= $item['id'] ?>" class="remove-btn">
            <i class="fas fa-trash"></i> Remove
          </a>
        </div>
      <?php endforeach; ?>

      <div class="total">Total: ₹<?= $total_price ?></div>

      <form action="checkout.php" method="POST">
        <button type="submit" class="checkout-btn"><i class="fas fa-credit-card"></i> Proceed to Checkout</button>
      </form>
    <?php endif; ?>
  </div>

</body>
</html>

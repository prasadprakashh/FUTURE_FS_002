<?php
require 'db_connect.php';
session_start();

// Redirect if not logged in as buyer
if (!isset($_SESSION['user'])) {
    header("Location: buyer_login.php");
    exit;
}

// Fetch products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Buyer Dashboard - PrimeWear</title>
  <style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #eef1f1ff, #f6f8f8ff, #f4f6f7ff);

   
    color: #f1f1f1;
    margin: 0;
    padding: 20px;
  }

  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #f01212ff;
    font-size: 28px;
  }

  .top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  padding: 0 10px;
  flex-wrap: wrap;
}

.top-buttons {
  display: flex;
  gap: 10px;
}


  .cart-btn,
  .btn {
    background: #0f0f0fff;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease, transform 0.2s ease;
  }

  .cart-btn:hover,
  .btn:hover {
    background: #f2f5f4ff;
    transform: scale(1.05);
  }

  .grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
  }

  .product-card {
    background: #1e1e1e;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,255,255,0.1);
    text-align: center;
    transition: transform 0.3s ease;
  }

  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 20px rgba(231, 238, 238, 0.2);
  }

  .product-card img {
    max-width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 10px;
  }

  .product-card h3 {
    font-size: 20px;
    margin: 10px 0 5px;
    color: #ffffff;
  }

  .product-card p {
    margin: 5px 0;
    font-size: 14px;
    color: #cccccc;
  }

  .product-card .price {
    color: #00e676;
    font-size: 18px;
    font-weight: bold;
  }

  .add-to-cart-btn {
    margin-top: 10px;
    padding: 10px 14px;
    background: #6200ea;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s ease;
  }

  .add-to-cart-btn:hover {
    background: #3700b3;
  }

  p[style*="color: green"] {
    color: #00e676 !important;
  }
</style>

</head>
<body>

<div class="top-bar">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</h2>
  <div class="top-buttons">
    <a href="cart.php" class="cart-btn">🛒 View Cart</a>
    <a href="order_history.php" class="btn">📜 My Orders</a>
  </div>
</div>

<?php if (isset($_SESSION['message'])): ?>
  <p style="color: green; font-weight: bold; text-align: center;">
    <?= $_SESSION['message']; unset($_SESSION['message']); ?>
  </p>
<?php endif; ?>

<div class="grid-container">
  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="product-card">
      <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>">
      <h3><?= htmlspecialchars($row['product_name']) ?></h3>
      <p class="price">₹<?= htmlspecialchars($row['price']) ?></p>
      <p><?= htmlspecialchars($row['description']) ?></p>
      <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
        <button type="submit" class="add-to-cart-btn">Add to Cart</button>
      </form>
    </div>
  <?php endwhile; ?>
</div>

</body>
</html>

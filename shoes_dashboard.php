<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PrimeWear | Shoes Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Navbar -->
  <?php include 'includes/navbar.php'; ?>

  <section class="dashboard">
    <h2 class="section-heading">Shoes Collection</h2>
    <div class="product-grid">
      <!-- Sample product cards -->
      <div class="product-card">
        <img src="uploads/shoe1.jpg" alt="Shoe 1">
        <h3>Classic Sneakers</h3>
        <p>&#8377;1499</p>
        <button class="cart-btn">Add to Cart</button>
      </div>
      <div class="product-card">
        <img src="uploads/shoe2.jpg" alt="Shoe 2">
        <h3>Running Shoes</h3>
        <p>&#8377;1799</p>
        <button class="cart-btn">Add to Cart</button>
      </div>
      <!-- Add more shoe products here -->
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>
</body>
</html>

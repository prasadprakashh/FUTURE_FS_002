<!-- products.php -->
<?php
// You can fetch data from MySQL here if needed
?>

<!DOCTYPE html>
<html>
<head>
  <title>PrimeWear | All Products</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="section">
  <h2>Explore Our Collection</h2>
  <div class="category-grid">
    <div class="category-card">
      <img src="uploads/cloths.webp" alt="Clothing">
      <h3>Clothing</h3>
      <a href="products.php?category=clothing">View</a>
    </div>
    <div class="category-card">
      <img src="uploads/shoes.webp" alt="Shoes">
      <h3>Shoes</h3>
      <a href="products.php?category=shoes">View</a>
    </div>
    <div class="category-card">
      <img src="uploads/accessories.jpeg" alt="Accessories">
      <h3>Accessories</h3>
      <a href="products.php?category=accessories">View</a>
    </div>
  </div>
</section>

</body>
</html>

<?php
require 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header("Location: admin_login.php");
  exit();
}

$id = $_GET['id'];

// Get product
$sql = "SELECT * FROM products WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
  echo "Product not found.";
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['product_name'];
  $desc = $_POST['description'];
  $price = $_POST['price'];
  $cat = $_POST['category'];

  $sql = "UPDATE products SET product_name=?, description=?, price=?, category=? WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssdsi", $name, $desc, $price, $cat, $id);

  if ($stmt->execute()) {
    header("Location: admin_dashboard.php?msg=updated");
    exit();
  } else {
    echo "❌ Error updating.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
</head>
<body>
  <h2>Edit Product</h2>
  <form method="POST">
    <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required><br>
    <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea><br>
    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br>
    <select name="category" required>
      <option <?= $product['category'] === 'Shirts' ? 'selected' : '' ?>>Shirts</option>
      <option <?= $product['category'] === 'T-Shirts' ? 'selected' : '' ?>>T-Shirts</option>
      <option <?= $product['category'] === 'Jeans' ? 'selected' : '' ?>>Jeans</option>
      <option <?= $product['category'] === 'Trousers' ? 'selected' : '' ?>>Trousers</option>
      <option <?= $product['category'] === 'Jackets' ? 'selected' : '' ?>>Jackets</option>
    </select><br>
    <button type="submit">Update Product</button>
  </form>
</body>
</html>

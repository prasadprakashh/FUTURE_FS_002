<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header("Location: admin_login.php");
  exit();
}

$sellerName = "Admin"; // Set from session if needed
$seller_id = 1; // Replace with actual seller_id if implemented
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Seller Dashboard - PrimeWear</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #e0eafc, #cfdef3);
    }

    header {
      background-color: #111;
      color: #fff;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .btn {
      background-color: #3498db;
      color: white;
      padding: 8px 16px;
      text-decoration: none;
      border-radius: 4px;
      font-size: 14px;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #2980b9;
    }

    .container {
      padding: 2rem;
      max-width: 1100px;
      margin: auto;
    }

    h2 {
      color: #2c3e50;
      margin-bottom: 1rem;
    }

    form {
      background-color: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 3rem;
    }

    input, textarea, select {
      width: 100%;
      margin: 0.5rem 0 1rem;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    button {
      background-color: #111;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #444;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    table th, table td {
      padding: 12px 15px;
      text-align: center;
    }

    table thead {
      background-color: #3498db;
      color: #fff;
    }

    table tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    img {
      border-radius: 6px;
    }

    a.action-link {
      color: #3498db;
      text-decoration: none;
      margin: 0 5px;
    }

    a.action-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<header>
  <div><strong>PrimeWear Seller Dashboard</strong></div>
  <div>
    Welcome, <?= htmlspecialchars($sellerName) ?> | 
    <a href="logout.php" class="btn">Logout</a>
  </div>
</header>

<div class="container">

  <h2>Add New Product</h2>
  <form action="insert_product.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="product_name" placeholder="Product Name" required>
    <textarea name="description" placeholder="Product Description" required></textarea>
    <input type="number" name="price" placeholder="Price (₹)" required>
    <select name="category" required>
      <option value="">-- Select Category --</option>
      <option value="Shirts">Shirts</option>
      <option value="T-Shirts">T-Shirts</option>
      <option value="Jeans">Jeans</option>
      <option value="Trousers">Trousers</option>
      <option value="Jackets">Jackets</option>
    </select>
    <input type="file" name="image" required>
    <button type="submit">➕ Add Product</button>
  </form>

  <?php
$sql = "SELECT * FROM products";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->execute();
$result = $stmt->get_result();
?>


  <h2>Your Products</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price (₹)</th>
        <th>Category</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= $row['price'] ?></td>
        <td><?= $row['category'] ?></td>
        <td><img src="<?= htmlspecialchars($row['image']) ?>" width="60" height="60">
</td>
        <td>
          <a href="admin_edit_product.php?id=<?= $row['id'] ?>" class="action-link">✏️ Edit</a>
          <a href="admin_delete_product.php?id=<?= $row['id'] ?>" class="action-link" onclick="return confirm('Are you sure you want to delete this product?')">🗑️ Delete</a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>

</div>

</body>
</html>

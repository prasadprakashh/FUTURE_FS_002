<?php
require 'db_connect.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
  header("Location: buyer_login.php");
  exit();
}

$buyer_id = $_SESSION['user']['id'];

// ✅ Correct SQL using order_date (not created_at)
$stmt = $conn->prepare("SELECT orders.*, products.product_name 
                        FROM orders 
                        JOIN products ON orders.product_id = products.id 
                        WHERE buyer_id = ? 
                        ORDER BY orders.order_date DESC");

$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Order History</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f7f7f7;
      padding: 40px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    table {
      width: 90%;
      margin: 20px auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background-color: #007bff;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    .btn-back {
      display: block;
      width: fit-content;
      margin: 30px auto;
      padding: 10px 20px;
      background: #6c757d;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .btn-back:hover {
      background: #5a6268;
    }
  </style>
</head>
<body>

<h2>📜 Your Order History</h2>

<table>
  <thead>
    <tr>
      <th>Product Name</th>
      <th>Quantity</th>
      <th>Price (₹)</th>
      <th>Order Date</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= $row['price'] ?></td>
        <td><?= $row['order_date'] ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<a href="buyer_dashboard.php" class="btn-back">⬅️ Back to Shopping</a>

</body>
</html>

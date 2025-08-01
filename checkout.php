<?php
require 'db_connect.php';
require 'fpdf/fpdf.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
  header("Location: buyer_login.php");
  exit();
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
  echo "<h2>🛒 Your cart is empty!</h2>";
  exit();
}

$buyer_id = $_SESSION['user']['id'];
$buyer_name = $_SESSION['user']['username'];
$buyer_email = $_SESSION['user']['email'];

$total = 0;
$orderedItems = [];

foreach ($_SESSION['cart'] as $product_id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $product = $result->fetch_assoc();
        $price = $product['price'];
        $total += $price;

        // Save order in DB
        $insert = $conn->prepare("INSERT INTO orders (buyer_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $quantity = 1;
        $insert->bind_param("iiid", $buyer_id, $product_id, $quantity, $price);
        $insert->execute();

        $orderedItems[] = $product;
    }
}

// Clear cart
unset($_SESSION['cart']);

// ✅ Email receipt
$subject = "🧾 PrimeWear Order Confirmation";
$message = "Hello $buyer_name,\n\nYour order has been placed successfully.\n\nOrder Summary:\n";

foreach ($orderedItems as $item) {
    $message .= "- " . $item['product_name'] . " (₹" . $item['price'] . ")\n";
}
$message .= "\nTotal Paid: ₹$total\n\nThank you for shopping with PrimeWear!";
$headers = "From: orders@primewear.com";

  // mail($buyer_email, $subject, $message, $headers);

// ✅ PDF Invoice Generation
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'PrimeWear - Order Invoice',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,"Customer: $buyer_name",0,1);
$pdf->Cell(0,10,"Email: $buyer_email",0,1);
$pdf->Ln(5);
$pdf->Cell(0,10,'Items Ordered:',0,1);

foreach ($orderedItems as $item) {
    $pdf->Cell(0,10,"- {$item['product_name']} (₹{$item['price']})",0,1);
}

$pdf->Ln(3);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,"Total Paid: ₹$total",0,1);

// Save PDF
if (!file_exists("invoices")) {
  mkdir("invoices");
}
$invoiceFile = "invoices/invoice_" . time() . ".pdf";
$pdf->Output('F', $invoiceFile);
?>

<!DOCTYPE html>
<html>
<head>
  <title>🎉 Order Confirmation - PrimeWear</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #fdfbfb, #ebedee);
      padding: 40px;
      text-align: center;
    }

    .confirmation-box {
      background: linear-gradient(145deg, #ffffff, #f0f0f0);
      padding: 40px;
      border-radius: 15px;
      max-width: 650px;
      margin: auto;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      transition: transform 0.3s ease;
    }

    .confirmation-box:hover {
      transform: scale(1.01);
    }

    h2 {
      color: #28a745;
      font-size: 28px;
      margin-bottom: 10px;
    }

    h3 {
      color: #343a40;
      margin-top: 30px;
      font-size: 24px;
    }

    h4 {
      font-size: 20px;
      color: #17a2b8;
      margin-top: 20px;
    }

    p {
      color: #555;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    li {
      background: #f8f9fa;
      margin: 8px 0;
      padding: 10px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .btn {
      margin-top: 20px;
      padding: 12px 25px;
      text-decoration: none;
      border-radius: 8px;
      font-size: 16px;
      transition: all 0.3s ease;
      display: inline-block;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-primary {
      background: #007bff;
      color: white;
    }

    .btn-secondary {
      background: #6c757d;
      color: white;
    }

    .btn-success {
      background: #28a745;
      color: white;
    }

    .btn i {
      margin-right: 6px;
    }

  </style>
</head>
<body>

<div class="confirmation-box">
  <h2><i class="fa-solid fa-circle-check"></i> Thank you, <?= htmlspecialchars($buyer_name) ?>!</h2>
  <p>Your order has been placed successfully.</p>
  <p>A receipt has been sent to <strong><?= $buyer_email ?></strong>.</p>

  <h3><i class="fa-solid fa-bag-shopping"></i> Order Summary:</h3>
  <ul>
    <?php foreach ($orderedItems as $item): ?>
      <li><i class="fa-solid fa-shirt"></i> <?= htmlspecialchars($item['product_name']) ?> - ₹<?= $item['price'] ?></li>
    <?php endforeach; ?>
  </ul>

  <h4><i class="fa-solid fa-wallet"></i> Total Paid: ₹<?= $total ?></h4>

  <a href="<?= $invoiceFile ?>" target="_blank" class="btn btn-primary">
    <i class="fa-solid fa-file-pdf"></i> Download Invoice
  </a>
  <a href="buyer_dashboard.php" class="btn btn-secondary">
    <i class="fa-solid fa-arrow-left"></i> Back to Shopping
  </a>
  <a href="order_history.php" class="btn btn-success">
    <i class="fa-solid fa-clock-rotate-left"></i> View Order History
  </a>
</div>

</body>
</html>


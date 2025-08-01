<?php
require 'fpdf/fpdf.php';
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header("Location: buyer_login.php");
    exit();
}

$buyer_id = $_SESSION['user']['id'];
$buyer_name = $_SESSION['user']['username'];

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

// Header
$pdf->Cell(190,10,'PrimeWear - Order Invoice',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Ln(5);
$pdf->Cell(190,10,"Buyer: $buyer_name",0,1);
$pdf->Cell(190,10,'Date: '.date('d-m-Y H:i:s'),0,1);
$pdf->Ln(5);

// Table header
$pdf->SetFillColor(200,220,255);
$pdf->Cell(80,10,'Product Name',1,0,'C',true);
$pdf->Cell(40,10,'Price (₹)',1,0,'C',true);
$pdf->Cell(30,10,'Qty',1,0,'C',true);
$pdf->Cell(40,10,'Total (₹)',1,1,'C',true);

$total = 0;

// Fetch recent orders (optional: filter by last few mins or session order)
$query = "SELECT p.product_name, o.price, o.quantity
          FROM orders o
          JOIN products p ON o.product_id = p.id
          WHERE o.buyer_id = ?
          ORDER BY o.id DESC LIMIT 5";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;

    $pdf->Cell(80,10,$row['product_name'],1);
    $pdf->Cell(40,10,$row['price'],1);
    $pdf->Cell(30,10,$row['quantity'],1);
    $pdf->Cell(40,10,$subtotal,1,1);
}

// Total
$pdf->SetFont('Arial','B',12);
$pdf->Cell(150,10,'Total Paid',1);
$pdf->Cell(40,10,'₹' . $total,1,1);

// Output PDF
$pdf->Output('D', 'Invoice_' . time() . '.pdf');
?>

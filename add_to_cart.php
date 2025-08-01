<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
   header("Location: buyer_dashboard.php");
exit;

}

// Check if product_id is set
if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    // Verify product exists
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Product exists, add to session cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Prevent duplicates
        if (!in_array($product_id, $_SESSION['cart'])) {
            $_SESSION['cart'][] = $product_id;
            $_SESSION['message'] = "✅ Product added to cart.";
        } else {
            $_SESSION['message'] = "⚠️ Product already in cart.";
        }
    } else {
        $_SESSION['message'] = "❌ Invalid product.";
    }
    $stmt->close();
} else {
    $_SESSION['message'] = "❌ Product ID missing.";
}

// Redirect back
header("Location: buyer_dashboard.php");
exit();

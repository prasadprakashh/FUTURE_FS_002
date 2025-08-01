<?php
require 'db_connect.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['product_name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $cat = $_POST['category'];

    // Handle image upload
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_dir = 'uploads/';
    $target_file = $upload_dir . basename($image_name);

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo "❌ Invalid image file type.";
        exit();
    }

    if (!move_uploaded_file($image_tmp, $target_file)) {
        echo "❌ Failed to upload image.";
        exit();
    }

    // Insert product (without seller_id)
    $sql = "INSERT INTO products (product_name, description, price, category, image) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("❌ Prepare failed: " . $conn->error);
    }

$image_path = $upload_dir . $image_name;
$stmt->bind_param("ssdss", $name, $desc, $price, $cat, $image_path);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?msg=added");
        exit();
    } else {
        echo "❌ Error adding product: " . $stmt->error;
    }
}
?>

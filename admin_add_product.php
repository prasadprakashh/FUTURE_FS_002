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

    // Optional: Check for valid image extension
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo "❌ Invalid image file type.";
        exit();
    }

    // Move uploaded file
    if (!move_uploaded_file($image_tmp, $target_file)) {
        echo "❌ Failed to upload image.";
        exit();
    }

    // Save product (with image)
    $sql = "INSERT INTO products (product_name, description, price, category, image, seller_id) VALUES (?, ?, ?, ?, ?, 0)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdss", $name, $desc, $price, $cat, $image_name);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?msg=added");
        exit();
    } else {
        echo "❌ Error adding product: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>
    <h2>Add New Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="product_name" placeholder="Product Name" required><br>
        <textarea name="description" placeholder="Description" required></textarea><br>
        <input type="number" name="price" placeholder="Price" required step="0.01"><br>
        <select name="category" required>
            <option value="Shirts">Shirts</option>
            <option value="T-Shirts">T-Shirts</option>
            <option value="Jeans">Jeans</option>
            <option value="Trousers">Trousers</option>
            <option value="Jackets">Jackets</option>
        </select><br>
        <input type="file" name="image" accept="image/*" required><br><br>
        <button type="submit">Add Product</button>
    </form>
</body>
</html>


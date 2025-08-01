<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];  // Matches input field name
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);  // Encrypt password

    // Insert only name, email, password (no role)
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");

    if (!$stmt) {
        die("❌ Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $email, $pass);

   if ($stmt->execute()) {
    // Redirect to login page after successful signup
    header("Location: buyer_login.php?registered=1");
    exit();
} else {
    echo "❌ Error: " . $stmt->error;
}


    $stmt->close();
    $conn->close();
}
?>

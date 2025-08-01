<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("❌ Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: buyer_dashboard.php");
            exit();
        } else {
            echo "<script>alert('❌ Incorrect password.'); window.location.href='buyer_login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('❌ Account not found.'); window.location.href='buyer_login.php';</script>";
        exit();
    }
} else {
    echo "Invalid request.";
}
?>

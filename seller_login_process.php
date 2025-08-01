<?php
session_start();

// Define the secret admin code
$secret_code = "primeadmin@123"; // change this code if needed

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entered_code = $_POST['admin_code'];

    if ($entered_code === $secret_code) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: seller_dashboard.php");
        exit;
    } else {
        echo "❌ Invalid secret admin code.";
    }
} else {
    header("Location: seller_login.php");
    exit;
}

<?php
session_start();

if (isset($_GET['id']) && isset($_SESSION['cart'])) {
    $id = $_GET['id'];
    if (($key = array_search($id, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
        echo "🗑️ Removed from cart.";
    }
}

header("Location: cart.php");
exit;
?>

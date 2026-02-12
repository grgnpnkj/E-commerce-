<?php
session_start();
include '../conn_db.php';

if (!isset($_POST['product_id'])) {
    header("Location: welcome.php");
    exit;
}

$product_id = $_POST['product_id'];

// Initialize cart if empty
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
$_SESSION['cart'][] = $product_id;

// Redirect back
header("Location: ../user_related_(UI)/welcome.php");
exit;
?>

<?php
require_once 'db_connect.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle adding product to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Check if the product is already in the cart
    $query = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Update existing cart item
        $row = mysqli_fetch_assoc($result);
        $new_quantity = $row['quantity'] + $quantity;
        $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = " . $row['id'];
        mysqli_query($conn, $update_query);
    } else {
        // Insert new cart item
        $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        mysqli_query($conn, $insert_query);
    }

    // Redirect to cart page
    header("Location: cart.php");
    exit();
} else {
    // Redirect to products page if request is invalid
    header("Location: products.php");
    exit();
}
?>
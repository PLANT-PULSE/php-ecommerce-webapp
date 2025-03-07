<?php
require_once 'db_connect.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validate form input
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);
    $user_id = $_SESSION['user_id'];

    // Validate rating
    if ($rating < 1 || $rating > 5) {
        $_SESSION['error'] = "Invalid rating value.";
        header("Location: product.php?id=" . $product_id);
        exit();
    }

    // Validate comment
    if (empty($comment)) {
        $_SESSION['error'] = "Comment cannot be empty.";
        header("Location: product.php?id=" . $product_id);
        exit();
    }

    // Insert review into the database
    $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("iiis", $product_id, $user_id, $rating, $comment);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    // Redirect back to the product page
    $_SESSION['success'] = "Review submitted successfully.";
    header("Location: product.php?id=" . $product_id);
    exit();
} else {
    // Invalid request method
    header("Location: index.php");
    exit();
}
?>
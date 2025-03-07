<?php
require_once 'db_connect.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Verify payment
if (!isset($_GET['reference'])) {
    header("Location: index.php");
    exit();
}

$reference = $_GET['reference'];

$url = "https://api.paystack.co/transaction/verify/" . rawurlencode($reference);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer YOUR-PAYSTACK-SECRET",
    "Cache-Control: no-cache",
));

$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    // Handle error
    echo "cURL Error #:" . $err;
    exit();
}

$result = json_decode($response, true);

if (!$result['status'] || $result['data']['status'] !== 'success') {
    // Handle failed payment
    echo "Payment verification failed: " . $result['message'];
    exit();
}

// Payment was successful, create the order
$total_amount = $result['data']['amount'] / 100; // Convert back to cedis

// Create order
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
$stmt->bind_param("id", $user_id, $total_amount);
$stmt->execute();
$order_id = $stmt->insert_id;

// Clear cart
$stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

// Redirect to thank you page
header("Location: thank_you.php?order_id=" . $order_id);
exit();
?>
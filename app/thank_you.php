<?php
require_once 'db_connect.php';
session_start();

$pageTitle = "Thank You for Your Order";

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);

// Fetch order details
$stmt = $conn->prepare("SELECT total_amount FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$order = $result->fetch_assoc();

ob_start();
?>

<div class="bg-white shadow-md rounded-lg p-8 max-w-2xl mx-auto text-center">
    <h1 class="text-3xl font-bold mb-4">Thank You for Your Order!</h1>
    <p class="text-xl mb-4">Your order #<?php echo $order_id; ?> has been successfully placed.</p>
    <p class="text-lg mb-8">Total amount paid: $<?php echo number_format($order['total_amount'], 2); ?></p>
    <a href="index.php" class="bg-purple-600 text-white px-6 py-3 rounded-md hover:bg-purple-700 transition-colors">Continue Shopping</a>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>


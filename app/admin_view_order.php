<?php
session_start();
require_once 'db_connect.php';

// Check if the user is logged in as an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$order_id = $_GET['id'] ?? 0;

// Fetch order details
$stmt = mysqli_prepare($conn, "SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    header("Location: admin_orders.php");
    exit();
}

// Fetch order items
$stmt = mysqli_prepare($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$items_result = mysqli_stmt_get_result($stmt);
$order_items = mysqli_fetch_all($items_result, MYSQLI_ASSOC);

$pageTitle = "View Order";
ob_start();
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Order Details</h1>

    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-semibold mb-4">Order #<?php echo $order['id']; ?></h2>
        <p><strong>User:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
        <p><strong>Date:</strong> <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></p>
        <p><strong>Status:</strong> <?php echo ucfirst($order['status']); ?></p>
        <p><strong>Total Amount:</strong> ₵<?php echo number_format($order['total_amount'], 2); ?></p>
    </div>

    <!-- <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-semibold mb-4">Shipping Information</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['shipping_name']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
        <p><strong>City:</strong> <?php echo htmlspecialchars($order['shipping_city']); ?></p>
        <p><strong>State:</strong> <?php echo htmlspecialchars($order['shipping_state']); ?></p>
        <p><strong>Zip Code:</strong> <?php echo htmlspecialchars($order['shipping_zipcode']); ?></p>
    </div> -->

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <h2 class="text-2xl font-semibold p-6">Order Items</h2>
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-6 py-3 text-left">Product</th>
                    <th class="px-6 py-3 text-left">Quantity</th>
                    <th class="px-6 py-3 text-left">Price</th>
                    <th class="px-6 py-3 text-left">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                <tr>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($item['name']); ?></td>
                    <td class="px-6 py-4"><?php echo $item['quantity']; ?></td>
                    <td class="px-6 py-4">₵<?php echo number_format($item['price'], 2); ?></td>
                    <td class="px-6 py-4">₵<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'admin_layout.php';
?>
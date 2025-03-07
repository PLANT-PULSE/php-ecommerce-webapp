<?php
session_start();
require_once 'db_connect.php';

// Check if the user is logged in as an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all orders
$result = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $result->fetch_all(MYSQLI_ASSOC);

$pageTitle = "Manage Orders";
ob_start();
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Manage Orders</h1>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-6 py-3 text-left">Order ID</th>
                    <th class="px-6 py-3 text-left">User</th>
                    <th class="px-6 py-3 text-left">Total Amount</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td class="px-6 py-4"><?php echo $order['id']; ?></td>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($order['username']); ?></td>
                    <td class="px-6 py-4">₵<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td class="px-6 py-4"><?php echo ucfirst($order['status']); ?></td>
                    <td class="px-6 py-4"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                    <td class="px-6 py-4">
                        <a href="admin_view_order.php?id=<?php echo $order['id']; ?>" class="text-blue-500 hover:text-blue-700">View Details</a>
                    </td>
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
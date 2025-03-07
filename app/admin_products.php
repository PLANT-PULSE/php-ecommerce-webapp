<?php
session_start();
require_once 'db_connect.php';

// Check if the user is logged in as an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle product deletion
if (isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
}

// Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products = $result->fetch_all(MYSQLI_ASSOC);

$pageTitle = "Manage Products";
ob_start();
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Manage Products</h1>
    
    <div class="mb-8">
        <a href="admin_add_product.php" class="bg-green-500 text-white py-2 px-4 rounded-md hover:bg-green-600 transition-colors">
            Add New Product
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">Name</th>
                    <th class="px-6 py-3 text-left">Price</th>
                    <th class="px-6 py-3 text-left">Category</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td class="px-6 py-4"><?php echo $product['id']; ?></td>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($product['name']); ?></td>
                    <td class="px-6 py-4">₵<?php echo number_format($product['price'], 2); ?></td>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($product['category']); ?></td>
                    <td class="px-6 py-4">
                        <a href="admin_edit_product.php?id=<?php echo $product['id']; ?>" class="text-blue-500 hover:text-blue-700 mr-2">Edit</a>
                        <form action="" method="POST" class="inline">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="delete_product" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                        </form>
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
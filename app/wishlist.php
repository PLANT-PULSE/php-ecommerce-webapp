<?php
require_once 'db_connect.php';

session_start();

$pageTitle = "Your Wish List";

// Fetch wish list items
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$sql = "SELECT p.* FROM products p
        JOIN wishlist w ON p.id = w.product_id
        WHERE w.user_id = $user_id";
$result = $conn->query($sql);

ob_start();
?>

<h1 class="text-3xl font-bold mb-8">Your Wish List</h1>

<?php if ($result->num_rows > 0): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h2 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($row['name']); ?></h2>
                    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold">$<?php echo number_format($row['price'], 2); ?></span>
                        <div>
                            <a href="product.php?id=<?php echo $row['id']; ?>" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors mr-2">View Details</a>
                            <form action="remove_from_wishlist.php" method="POST" class="inline">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800 transition-colors">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p class="text-gray-600">Your wish list is empty. Start adding products you love!</p>
<?php endif; ?>
<script src="layout.js"></script>
<?php
$content = ob_get_clean();
include 'layout.php';
?>


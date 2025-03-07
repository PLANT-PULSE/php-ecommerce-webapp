<?php
require_once 'db_connect.php';

$pageTitle = "Sales & Discounts";

// Fetch products on sale
$sql = "SELECT * FROM products WHERE discount > 0 ORDER BY discount DESC";
$result = $conn->query($sql);

ob_start();
?>

<h1 class="text-3xl font-bold mb-8">Sales & Discounts</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden relative">
            <div class="absolute top-0 right-0 bg-red-600 text-white px-2 py-1 m-2 rounded-md">
                <?php echo $row['discount']; ?>% OFF
            </div>
            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($row['name']); ?></h2>
                <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($row['description']); ?></p>
                <div class="flex justify-between items-center">
                    <div>
                        <span class="text-lg font-bold text-red-600">$<?php echo number_format($row['price'] * (1 - $row['discount'] / 100), 2); ?></span>
                        <span class="text-sm text-gray-500 line-through ml-2">$<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                    <a href="product.php?id=<?php echo $row['id']; ?>" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">View Details</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>


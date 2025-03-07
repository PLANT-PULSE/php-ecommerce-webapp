<?php
require_once 'db_connect.php';

$pageTitle = "Welcome to Stellar Store";

// Fetch featured products
$stmt = $conn->prepare("SELECT * FROM products WHERE featured = 1 LIMIT 4");
$stmt->execute();
$featuredProducts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch latest products
$stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$stmt->execute();
$latestProducts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

ob_start();
?>

<div class="space-y-12">
    <!-- Hero Section -->
    <section class="relative bg-purple-700 text-white">
        <div class="absolute inset-0">
            <img src="/placeholder.svg?height=600&width=1600" alt="Hero background" class="w-full h-full object-cover opacity-30">
        </div>
        <div class="relative container mx-auto px-4 py-24">
            <h1 class="text-5xl font-bold mb-4">Welcome to Stellar Store</h1>
            <p class="text-xl mb-8">Discover our out-of-this-world products and stellar deals!</p>
            <a href="products.php" class="bg-white text-purple-700 px-6 py-3 rounded-full font-semibold hover:bg-purple-100 transition duration-300">Shop Now</a>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8">Featured Products</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-purple-700">$<?php echo number_format($product['price'], 2); ?></span>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition duration-300">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="bg-gray-100 py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-8 text-center">Shop by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php
                $categories = ['Electronics', 'Clothing', 'Home & Garden', 'Books'];
                foreach ($categories as $category):
                ?>
                    <a href="products.php?category=<?php echo urlencode($category); ?>" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition duration-300">
                        <div class="text-4xl mb-2">
                            <?php
                            switch ($category) {
                                case 'Electronics':
                                    echo '🖥️';
                                    break;
                                case 'Clothing':
                                    echo '👕';
                                    break;
                                case 'Home & Garden':
                                    echo '🏡';
                                    break;
                                case 'Books':
                                    echo '📚';
                                    break;
                            }
                            ?>
                        </div>
                        <h3 class="text-lg font-semibold"><?php echo $category; ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Latest Products Section -->
    <section class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8">Latest Arrivals</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($latestProducts as $product): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-purple-700">$<?php echo number_format($product['price'], 2); ?></span>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition duration-300">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="bg-purple-700 text-white py-12">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
            <p class="mb-8">Stay updated with our latest products and exclusive offers!</p>
            <form class="max-w-md mx-auto flex">
                <input type="email" placeholder="Enter your email" class="flex-grow px-4 py-2 rounded-l-md focus:outline-none focus:ring-2 focus:ring-purple-400 text-gray-900">
                <button type="submit" class="bg-white text-purple-700 px-6 py-2 rounded-r-md font-semibold hover:bg-purple-100 transition duration-300">Subscribe</button>
            </form>
        </div>
    </section>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>


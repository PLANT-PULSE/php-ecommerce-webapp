<?php
require_once 'db_connect.php';
session_start();

// Set the page title
$pageTitle = "Welcome to Adi Store";

// Fetch featured products
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE featured = 1 LIMIT 4");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$featuredProducts = [];
$allProducts = [];

while ($row = mysqli_fetch_assoc($result)) {
    // Check if the 'featured' column exists and is true
    if (isset($row['featured']) && $row['featured']) {
        $featuredProducts[] = $row;
    }
}

// If no featured products, just use the first 3 products
if (empty($featuredProducts)) {
    $featuredProducts = array_slice($allProducts, 0, 3);
}

// Fetch all products excluding featured products
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE featured = 0");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$allProducts = [];
while ($row = mysqli_fetch_assoc($result)) {
    $allProducts[] = $row;
}

// Start output buffering
ob_start();
?>

<div class="space-y-12">
    
    <!-- Hero Section -->
    <section class="relative bg-purple-700 text-white">
        <div class="absolute inset-0">
            <video src="uploads/Sneaker Stock Videos  143333 HD  4K Footage Clips  Adobe Stock.mp4" muted autoplay loop
                class="w-full h-full object-cover"></video>
            <div class="absolute inset-0 bg-black opacity-50"></div> <!--  dark overlay for better text visibility -->
        </div>
        <div class="relative container mx-auto px-4 py-32 text-center">
            <h1 class="text-5xl font-bold mb-4">Welcome to Adi Store</h1>
            <p class="text-xl mb-8">Discover our out-of-this-world products and Adi deals!</p>
            <a href="products.php"
                class="bg-white text-purple-700 px-6 py-3 rounded-full font-semibold hover:bg-purple-100 transition duration-300">Shop
                Now</a>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8">Featured Products</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden transition duration-300 hover:shadow-xl">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 mb-4 trunc"><?php echo htmlspecialchars($product['description']); ?></p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold">₵<?php echo number_format($product['price'], 2); ?></span>
                            <a href="product.php?id=<?php echo $product['id']; ?>"
                                class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">View
                                Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- All Products Section -->
    <section>
        <h2 class="text-2xl font-bold mb-4">All Products</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($allProducts as $product): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 mb-4 trunc"><?php echo htmlspecialchars($product['description']); ?></p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold">₵<?php echo number_format($product['price'], 2); ?></span>
                            <a href="product.php?id=<?php echo $product['id']; ?>"
                                class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">View
                                Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Why Choose Adi Store Section -->
    <section class="mb-12">
        <h2 class="text-3xl font-bold mb-6">Why Choose Adi Store?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-600 mb-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <h3 class="text-xl font-semibold mb-2">Quality Products</h3>
                <p class="text-gray-600">We source only the best products for our customers, ensuring top-notch quality
                    in every purchase.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-600 mb-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-xl font-semibold mb-2">Fast Shipping</h3>
                <p class="text-gray-600">We offer quick and reliable shipping options to get your products to you as
                    soon as possible.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-600 mb-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <h3 class="text-xl font-semibold mb-2">24/7 Support</h3>
                <p class="text-gray-600">Our customer support team is always ready to assist you with any questions or
                    concerns.</p>
            </div>
        </div>
    </section>

    <!-- Latest Blog Posts Section -->
    <section class="container mx-auto px-4 mb-12">
        <h2 class="text-3xl font-bold mb-8">Latest from Our Blog</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            // Fetch latest blog posts
            $blog_stmt = mysqli_prepare($conn, "
                SELECT b.*, u.username as author_name 
                FROM blog_posts b 
                JOIN users u ON b.author_id = u.id 
                ORDER BY b.created_at DESC 
                LIMIT 3
            ");
            mysqli_stmt_execute($blog_stmt);
            $blog_posts = mysqli_stmt_get_result($blog_stmt);

            while ($post = mysqli_fetch_assoc($blog_posts)):
                ?>
                <article class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <a href="blog-post.php?id=<?php echo $post['id']; ?>" class="block">
                        <img src="<?php echo htmlspecialchars($post['image_url']); ?>"
                            alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h3 class="text-xl font-semibold mb-2 hover:text-purple-600 transition-colors">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </h3>
                            <p class="text-gray-600 mb-4">
                                <?php echo htmlspecialchars(substr($post['content'], 0, 100)) . '...'; ?>
                            </p>
                            <div class="flex items-center text-sm text-gray-500">
                                <span>By <?php echo htmlspecialchars($post['author_name']); ?></span>
                                <span class="mx-2">•</span>
                                <time datetime="<?php echo $post['created_at']; ?>">
                                    <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                </time>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-8">
            <a href="blog.php"
                class="inline-block bg-purple-600 text-white px-6 py-3 rounded-md hover:bg-purple-700 transition-colors">
                View All Posts
            </a>
        </div>
    </section>
    <!-- Newsletter Section -->
    <section>
        <h2 class="text-3xl font-bold mb-6">Subscribe to Our Newsletter</h2>
        <form action="subscribe.php" method="POST" class="bg-white rounded-lg shadow-md p-6">
            <div class="flex flex-col md:flex-row gap-4">
                <input type="email" name="email" placeholder="Enter your email" required
                    class="flex-grow px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600">
                <button type="submit"
                    class="bg-purple-600 text-white px-6 py-2 rounded-md hover:bg-purple-700 transition-colors">
                    Subscribe
                </button>
            </div>
        </form>
    </section>

</div>

<?php
$content = ob_get_clean();

include 'layout.php';
?>
<script src="layout.js"></script>




<script>
    document.addEventListener('DOMContentLoaded', function () {
        const videoElement = document.getElementById('hero-video');
        const videoSources = [
            'uploads/Sneaker Stock Videos 143333 HD 4K Footage Clips Adobe Stock.mp4',
            'uploads/YourSecondVideo.mp4',
            'uploads/YourThirdVideo.mp4'
        ];
        let currentVideoIndex = 0;

        function playNextVideo() {
            currentVideoIndex = (currentVideoIndex + 1) % videoSources.length;
            videoElement.src = videoSources[currentVideoIndex];
            videoElement.play();
        }

        videoElement.src = videoSources[currentVideoIndex];
        videoElement.addEventListener('ended', playNextVideo);
    });
</script>
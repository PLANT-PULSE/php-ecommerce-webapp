<?php
require_once 'db_connect.php';
session_start();
// Get the product ID from the query string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details from the database
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    // Redirect to products page if product not found
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);
$pageTitle = $product['name'];

// Fetch reviews for the product
$reviews_sql = "SELECT * FROM reviews WHERE product_id = $id ORDER BY created_at DESC";
$reviews_result = mysqli_query($conn, $reviews_sql);

// Add this block to handle adding to the wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_to_wishlist') {
    session_start();
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    $product_id = intval($_POST['product_id']);

    if ($user_id > 0 && $product_id > 0) {
        // Check if the product is already in the wishlist
        $check_sql = "SELECT * FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
        $check_result = mysqli_query($conn,$check_sql);

        if ($check_result->num_rows == 0) {
            $sql = "INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)";
            $conn->query($sql);
        }
        header("Location: product.php?id=$product_id");
        exit();
    }
}

ob_start();
?>

<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="md:flex">
        <div class="md:flex-shrink-0">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>" class="h-48 w-full object-cover md:w-48">
        </div>
        <div class="p-8">
            <h1 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
            <div class="flex justify-between items-center mb-4">
                <span class="text-2xl font-bold">₵<?php echo number_format($product['price'], 2); ?></span>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                    <button type="submit"
                        class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">Add
                        to Cart</button>
                </form>
            </div>
            <form action="product.php?id=<?php echo $id; ?>" method="POST" class="inline">
                <input type="hidden" name="action" value="add_to_wishlist">
                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                <button type="submit" class="text-purple-600 hover:text-purple-800 transition-colors">Add to Wish
                    List</button>
            </form>
        </div>
    </div>
</div>

<div class="mt-8">
    <h2 class="text-2xl font-bold mb-4">Customer Reviews</h2>
    <?php if (mysqli_num_rows($reviews_result) > 0): ?>
        <div class="space-y-4">
            <?php while ($review = mysqli_fetch_assoc($reviews_result)): ?>
                <div class="bg-white p-4 rounded-lg shadow">
                    <div class="flex items-center mb-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <svg class="w-5 h-5 <?php echo $i <= $review['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?> fill-current"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        <?php endfor; ?>
                    </div>
                    <p class="text-gray-600"><?php echo htmlspecialchars($review['comment']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-gray-600">No reviews yet. Be the first to review this product!</p>
    <?php endif; ?>

    <form action="add_review.php" method="POST" class="mt-8 bg-white p-6 rounded-lg shadow">
        <h3 class="text-xl font-semibold mb-4">Write a Review</h3>
        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
        <div class="mb-4">
            <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
            <div class="flex items-center">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" class="sr-only">
                    <label for="star<?php echo $i; ?>" class="cursor-pointer">
                        <svg class="w-6 h-6 text-gray-700 hover:text-yellow-400 fill-current star"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path
                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                    </label>
                <?php endfor; ?>
            </div>
        </div>
        <div class="mb-4">
            <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
            <textarea id="comment" name="comment" rows="4"
                class="w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600"
                required></textarea>
        </div>
        <button type="submit"
            class="w-full bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">Submit
            Review</button>
    </form>
</div>

<script>
    // Loop to update the star rating color
    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('.star');
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.classList.add('text-yellow-400');
                        s.classList.remove('text-gray-300');
                    } else {
                        s.classList.add('text-gray-300');
                        s.classList.remove('text-yellow-400');
                    }
                });
            });
        });
    });
</script>

<?php
// Get the buffered content and include the layout
$content = ob_get_clean();
include 'layout.php';
?>
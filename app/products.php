<?php
require_once 'db_connect.php';
session_start();
// Set the page title
$pageTitle = "Products";

// Get search and category filters from the query string
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Build the SQL query to fetch products based on filters
$sql = "SELECT * FROM products WHERE 1=1";
if (!empty($search)) {
    $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
}
if (!empty($category)) {
    $sql .= " AND category = '$category'";
}

// Execute the query
$result = mysqli_query($conn, $sql);

// Fetch distinct categories for the filter dropdown
$categories = [];
$cat_result = mysqli_query($conn, "SELECT DISTINCT category FROM products");
while ($row = mysqli_fetch_assoc($cat_result)) {
    $categories[] = $row['category'];
}

// Start output buffering
ob_start();
?>

<h1 class="text-3xl font-bold mb-8">Our Products</h1>

<!-- Search and filter form -->
<form action="" method="GET" class="mb-8 bg-white shadow-md rounded-lg p-6">
    <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-4">
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
            placeholder="Search products..."
            class="flex-grow p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600">
        <select name="category"
            class="p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat; ?>" <?php echo $category == $cat ? 'selected' : ''; ?>><?php echo $cat; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit"
            class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">Search</button>
    </div>
</form>

<!-- Display products -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <img src="<?php echo htmlspecialchars($row['image_url']); ?>"
                alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($row['name']); ?></h2>
                <p class="text-gray-600 mb-4 trunc"><?php echo htmlspecialchars($row['description']); ?></p>
                <div class="flex justify-between items-center">
                    <span class="text-lg font-bold">₵<?php echo number_format($row['price'], 2); ?></span>
                    <a href="product.php?id=<?php echo $row['id']; ?>"
                        class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">View
                        Details</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php
// Get the buffered content and include the layout
$content = ob_get_clean();
include 'layout.php';
?>

<script src="layout.js"></script>
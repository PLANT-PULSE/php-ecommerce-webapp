<?php
session_start();
require_once 'db_connect.php';

// Check if the user is logged in as an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$product_id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image_url = $_FILES['image_url']['name'];
    $image_type = $_FILES['image_url']['type'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    $discount = $_POST['discount'];
    $keep_image = isset($_POST['keep_image']);

    // Handle file upload
    if (!empty($image_url)) {
        if (in_array($image_type, $allowed_types)) {
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($_FILES["image_url"]["name"]);
            move_uploaded_file($_FILES["image_url"]["tmp_name"], $target_file);
        } else {
            $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    } elseif ($keep_image) {
        $image_url = $product['image_url'];
    } else {
        $image_url = null;
    }

    if (!isset($error)) {
        $stmt = mysqli_prepare($conn, "UPDATE products SET name = ?, description = ?, price = ?, category = ?, image_url = ?, featured = ?, discount = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssdssiid", $name, $description, $price, $category, $image_url, $featured, $discount, $product_id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin_products.php");
            exit();
        } else {
            $error = "Error updating product: " . mysqli_error($conn);
        }
    }
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        header("Location: admin_products.php");
        exit();
    }
}

$pageTitle = "Edit Product";
ob_start();
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Edit Product</h1>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $error; ?></span>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Product Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" name="description" rows="4" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>
        <div class="mb-4">
            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
            <input type="text" id="category" name="category"
                value="<?php echo htmlspecialchars($product['category']); ?>" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>
        <?php if (!empty($product['image_url'])): ?>
            <div class="mb-4">
                <?php
                // Debugging information
                echo "<p>Image URL: " . htmlspecialchars($product['image_url']) . "</p>";
                ?>
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Current Image" class="h-32">
                <label class="flex items-center mt-2">
                    <input type="checkbox" name="keep_image" checked
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2">Keep current image</span>
                </label>
            </div>
        <?php endif; ?>
        <div class="mb-4">
            <label for="image_url" class="block text-sm font-medium text-gray-700">Image File</label>
            <input type="file" id="image_url" name="image_url"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                value="<?php echo $product['image_url']; ?>">
        </div>
        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="featured" <?php echo $product['featured'] ? 'checked' : ''; ?>
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <span class="ml-2">Featured Product</span>
            </label>
        </div>
        <div class="mb-4">
            <label for="discount" class="block text-sm font-medium text-gray-700">Discount (%)</label>
            <input type="number" id="discount" name="discount" min="0" max="100"
                value="<?php echo $product['discount']; ?>"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>
        <div>
            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors">
                Update Product
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
include 'admin_layout.php';
?>
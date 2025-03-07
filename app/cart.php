<?php
require_once 'db_connect.php';
session_start();

// Set the page title
$pageTitle = "Your Cart";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle quantity updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cart_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity > 0) {
            $update_query = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";
            mysqli_query($conn, $update_query);
        } else {
            $delete_query = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
            mysqli_query($conn, $delete_query);
        }
    }
}

// Fetch cart items
$query = "
    SELECT c.id as cart_id, p.id, p.name, p.price, p.image_url, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = $user_id
";
$result = mysqli_query($conn, $query);

$cart_items = [];
$total_price = 0;

// Calculate total price and store cart items
while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}

// Start output buffering
ob_start();
?>

<h1 class="text-3xl font-bold mb-8">Your Cart</h1>

<?php if (empty($cart_items)): ?>
    <p class="text-gray-600">Your cart is empty. <a href="products.php"
            class="text-purple-600 hover:text-purple-800">Continue shopping</a></p>
<?php else: ?>
    <form method="POST" action="">
        <table class="w-full mb-8">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 text-left">Product</th>
                    <th class="p-2 text-left">Price</th>
                    <th class="p-2 text-left">Quantity</th>
                    <th class="p-2 text-left">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr class="border-b">
                        <td class="p-2">
                            <div class="flex items-center">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                                    alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-16 h-16 object-cover mr-4">
                                <span><?php echo htmlspecialchars($item['name']); ?></span>
                            </div>
                        </td>
                        <td class="p-2">₵<?php echo number_format($item['price'], 2); ?></td>
                        <td class="p-2">
                            <input type="number" name="quantity[<?php echo $item['cart_id']; ?>]"
                                value="<?php echo $item['quantity']; ?>" min="0" class="w-16 p-1 border rounded">
                        </td>
                        <td class="p-2">₵<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="font-bold">
                    <td colspan="3" class="p-2 text-right">Total:</td>
                    <td class="p-2">₵<?php echo number_format($total_price, 2); ?></td>
                </tr>
            </tfoot>
        </table>
        <div class="flex justify-between items-center">
            <button type="submit" name="update_cart"
                class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">Update
                Cart</button>
            <script src="https://js.paystack.co/v1/inline.js"></script>
            <button type="button" onclick="payWithPaystack()"
                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">Pay with
                Paystack</button>

            <script>
                function payWithPaystack() {
                    var handler = PaystackPop.setup({
                        key: 'pk_live_9bfb761d311ff2e829304a948397d1c74a20bd07', // Replace with your public key
                        email: '<?php echo $_SESSION['user_email']; ?>',
                        amount: <?php echo $total_price * 100; ?>, // the amount value is multiplied by 100 to convert to the lowest currency unit
                        currency: 'GHS', // Use GHS for Ghana Cedis or USD for US Dollars
                        ref: '' + Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
                        callback: function (response) {
                            window.location = "verify_payment.php?reference=" + response.reference;
                        },
                        onClose: function () {
                            alert('Window closed.');
                        }
                    });
                    handler.openIframe();
                }
            </script>
        </div>
    </form>
<?php endif; ?>

<?php
// Get the buffered content and include the layout
$content = ob_get_clean();
include 'layout.php';
?>
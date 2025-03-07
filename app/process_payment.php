<?php
require_once 'db_connect.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items and calculate total
$query = "
    SELECT p.price, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = $user_id
";
$result = mysqli_query($conn, $query);

$total_amount = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $total_amount += $row['price'] * $row['quantity'];
}

// Round to 2 decimal places and convert to pesewas (1 cedi = 100 pesewas)
$amount_in_pesewas = round($total_amount * 100);

// Initialize Paystack transaction
$url = "https://api.paystack.co/transaction/initialize";
$fields = [
    'email' => $_SESSION['user_email'],
    'amount' => $amount_in_pesewas,
    'callback_url' => 'http://localhost/app/cart.php'
];
$fields_string = http_build_query($fields);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer YOUR-PAYSTACK-SECRET",
    "Cache-Control: no-cache",
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    // Handle error
    echo "cURL Error #:" . $err;
} else {
    $result = json_decode($response, true);
    if ($result['status']) {
        // Redirect to Paystack payment page
        header("Location: " . $result['data']['authorization_url']);
        exit();
    } else {
        // Handle error
        echo "Error: " . $result['message'];
    }
}
?>
<?php
session_start();
require 'config.php';
require 'stripe-php/init.php';

\Stripe\Stripe::setApiKey(STRIPE_API_KEY);

if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_required'] = "Please login to continue.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$package_id = $_POST['package_id'];
$package_name = $_POST['package_name'];
$amount = $_POST['price'] * 100; 

$stmt = $conn->prepare("INSERT INTO payments (user_id, package_id, amount, stripe_session_id, payment_status) VALUES (?, ?, ?, '', 'pending')");
$stmt->bind_param("iid", $user_id, $package_id, $amount);
$stmt->execute();
$payment_id = $stmt->insert_id;
$stmt->close();

$YOUR_DOMAIN = 'http://localhost/extension';

$checkout_session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'usd',
            'product_data' => [
                'name' => $package_name,
            ],
            'unit_amount' => $amount,
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'metadata' => [
        'payment_id' => $payment_id, 
        'user_id' => $user_id
    ],
    'success_url' => $YOUR_DOMAIN . '/success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => $YOUR_DOMAIN . '/cancel.php',
]);

$stmt = $conn->prepare("UPDATE payments SET stripe_session_id = ? WHERE id = ?");
$stmt->bind_param("si", $checkout_session->id, $payment_id);
$stmt->execute();
$stmt->close();

header("Location: " . $checkout_session->url);
exit();
?>

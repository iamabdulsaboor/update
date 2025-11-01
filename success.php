<?php
session_start();
require 'config.php';
require 'stripe-php/init.php';

\Stripe\Stripe::setApiKey(STRIPE_API_KEY);

if (isset($_GET['session_id'])) {
    $session_id = $_GET['session_id'];

    $session = \Stripe\Checkout\Session::retrieve($session_id);

    if ($session && $session->payment_status == "paid") {
        $payment_id = $session->metadata->payment_id;
        $user_id = $session->metadata->user_id;

        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }

        if (empty($payment_id) || empty($user_id)) {
            die("Error: Payment ID or User ID is missing!");
        }

        $stmt = $conn->prepare("UPDATE payments SET payment_status = 'paid' WHERE id = ?");
        if (!$stmt) {
            die("Error in SQL query: " . $conn->error); 
        }

        $stmt->bind_param("i", $payment_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("UPDATE users SET package_id = ? WHERE id = ?");
        if (!$stmt) {
            die("Error in SQL query: " . $conn->error); 
        }

        $stmt->bind_param("ii", $payment_id, $user_id);
        $stmt->execute();
        $stmt->close();

        $_SESSION['payment_success'] = "You have purchased the package successfully!";
        header("Location: user/index.php");
        exit();
    } else {
        echo "<h2>Payment Failed</h2>";
    }
} else {
    echo "<h2>Invalid Payment</h2>";
}
?>

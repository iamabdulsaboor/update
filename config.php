<?php
$host = "localhost";
$user = "root"; 
$password = ""; 
$dbname = "extension";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


<?php
// $stmt = $conn->prepare("SELECT api_key, publishable_key FROM stripe_settings LIMIT 1");
// $stmt->execute();
// $stmt->bind_result($stripe_secret_key, $stripe_publishable_key);
// $stmt->fetch();
// $stmt->close();

// define('STRIPE_API_KEY', $stripe_secret_key);
// define('STRIPE_PUBLISHABLE_KEY', $stripe_publishable_key);
?>
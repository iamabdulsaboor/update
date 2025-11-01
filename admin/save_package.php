<?php
require '../config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $num_products = intval($_POST['num_products']);
    $price = floatval($_POST['price']);
    $duration = intval($_POST['duration']); 
    $features = isset($_POST['features']) ? implode(", ", array_filter($_POST['features'])) : ""; 

    if (empty($title) || empty($num_products) || empty($price) || empty($duration) || empty($features)) {
        $_SESSION['message'] = "All fields are required!";
        $_SESSION['message_type'] = "alert-danger";
        header("Location: Packages.php");
        exit();
    }


    $query = "INSERT INTO packages (title, num_products, price, duration, features) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sidis", $title, $num_products, $price, $duration, $features);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Package added successfully!";
        $_SESSION['message_type'] = "alert-success";
    } else {
        $_SESSION['message'] = "Failed to add package!";
        $_SESSION['message_type'] = "alert-danger";
    }

    $stmt->close();
    $conn->close();

    header("Location: Packages.php");
    exit();
}
?>

<?php
require '../config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    $num_products = intval($_POST['num_products']);
    $price = trim($_POST['price']);
    $features = implode(", ", array_map('trim', $_POST['features']));

    $query = "UPDATE packages SET title=?, num_products=?, price=?, features=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sisss", $title, $num_products, $price, $features, $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Package updated successfully!";
        $_SESSION['message_type'] = "alert-success";
    } else {
        $_SESSION['message'] = "Failed to update package!";
        $_SESSION['message_type'] = "alert-danger";
    }

    $stmt->close();
    $conn->close();

    header("Location: Packages.php");
    exit();
}
?>

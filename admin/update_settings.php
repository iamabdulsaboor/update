<?php
require '../config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $site_title = $_POST['site_title'];
    $admin_email = $_POST['admin_email'];
    $site_phone = $_POST['site_phone'];
    $site_address = $_POST['site_address'];
    $timezone = $_POST['timezone'];
    $currency = $_POST['currency'];
    $copyright = $_POST['copyright'];

   
    $query = "SELECT logo, favicon FROM settings WHERE id = 1";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    
    $existing_logo = $row['logo'];
    $existing_favicon = $row['favicon'];

  
    if (!empty($_FILES['logo']['name'])) {
        $logo = "../uploads/" . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], $logo);
    } else {
        $logo = $existing_logo; 
    }

    if (!empty($_FILES['favicon']['name'])) {
        $favicon = "../uploads/" . basename($_FILES['favicon']['name']);
        move_uploaded_file($_FILES['favicon']['tmp_name'], $favicon);
    } else {
        $favicon = $existing_favicon; 
    }

   
    $query = "UPDATE settings SET site_title=?, admin_email=?, site_phone=?, site_address=?, timezone=?, currency=?, copyright=?, logo=?, favicon=? WHERE id=1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssssss", $site_title, $admin_email, $site_phone, $site_address, $timezone, $currency, $copyright, $logo, $favicon);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Settings updated successfully!";
        $_SESSION['message_type'] = "alert-success";
    } else {
        $_SESSION['message'] = "Failed to update settings!";
        $_SESSION['message_type'] = "alert-danger";
    }

    header("Location: Setting.php");
    exit();
}
?>

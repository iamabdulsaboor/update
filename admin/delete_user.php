<?php
session_start();
require '../config.php'; 

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);


    $checkQuery = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
  
        $deleteQuery = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param("i", $user_id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "User deleted successfully!";
            $_SESSION['message_type'] = "alert-success";
        } else {
            $_SESSION['message'] = "Error deleting user!";
            $_SESSION['message_type'] = "alert-danger";
        }
    } else {
        $_SESSION['message'] = "User not found!";
        $_SESSION['message_type'] = "alert-warning";
    }
    $stmt->close();
} else {
    $_SESSION['message'] = "Invalid request!";
    $_SESSION['message_type'] = "alert-danger";
}

$conn->close();
header("Location: userlist.php");
exit();

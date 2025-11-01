<?php
require '../config.php';
session_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

  
    $check_query = "SELECT * FROM packages WHERE id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
       
        $delete_query = "DELETE FROM packages WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_query);
        $delete_stmt->bind_param("i", $id);

        if ($delete_stmt->execute()) {
            $_SESSION['message'] = "Package deleted successfully!";
            $_SESSION['message_type'] = "alert-success";
        } else {
            $_SESSION['message'] = "Failed to delete package!";
            $_SESSION['message_type'] = "alert-danger";
        }
    } else {
        $_SESSION['message'] = "Package not found!";
        $_SESSION['message_type'] = "alert-warning";
    }

    $check_stmt->close();
    $conn->close();
} else {
    $_SESSION['message'] = "Invalid request!";
    $_SESSION['message_type'] = "alert-danger";
}


header("Location: Packages.php");
exit();
?>

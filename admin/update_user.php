<?php
session_start();
require '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = intval($_POST['user_id']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $package = trim($_POST['package']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
   
    if (!empty($password) && $password === $confirm_password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $password_query = ", password = '$hashed_password'";
    } else {
        $password_query = "";
    }


    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_dir = "../uploads/";
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_query = ", image = '$image_name'";
        } else {
            $_SESSION['message'] = "Error uploading image!";
            $_SESSION['message_type'] = "alert-danger";
            header("Location: edit_user.php?id=$user_id");
            exit();
        }
    } else {
        $image_query = "";
    }

   
    $query = "UPDATE users SET first_name=?, last_name=?, email=?, phone=?, package=? $password_query $image_query WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $package, $user_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "User updated successfully!";
        $_SESSION['message_type'] = "alert-success";
    } else {
        $_SESSION['message'] = "Error updating user!";
        $_SESSION['message_type'] = "alert-danger";
    }

    $stmt->close();
    $conn->close();

    header("Location: userlist.php");
    exit();
}
?>

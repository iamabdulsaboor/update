<?php
session_start();
require_once 'config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
      
        if (!isset($conn)) {
            die("Database connection error.");
        }

      
        $query = "SELECT id, email, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            die("Database query failed: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['email'] = $row['email'];

               
                header("Location: user/index.php");
                exit();
            } else {
                $_SESSION['login_error'] = "Invalid password!";
            }
        } else {
            $_SESSION['login_error'] = "User not found!";
        }
    } else {
        $_SESSION['login_error'] = "Please enter email and password!";
    }

    header("Location: index.php"); 
    exit();
}
?>

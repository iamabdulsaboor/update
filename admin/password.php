<?php
session_start();

include 'include/header.php';
include 'include/sidebar.php';
require '../config.php'; 

$admin_id = $_SESSION['admin_id'] ?? 1; 
$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

  
    $query = "SELECT password FROM admin WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    $stmt->close();

   
    if (!password_verify($current_password, $hashed_password)) {
        $message = '<div class="alert alert-danger">Current password is incorrect!</div>';
    } elseif ($new_password !== $confirm_password) {
        $message = '<div class="alert alert-danger">New password and confirm password do not match!</div>';
    } elseif (strlen($new_password) < 6) {
        $message = '<div class="alert alert-warning">New password must be at least 6 characters long!</div>';
    } else {
       
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

       
        $update_query = "UPDATE admin SET password = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("si", $new_hashed_password, $admin_id);
        if ($update_stmt->execute()) {
            $message = '<div class="alert alert-success">Password updated successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Failed to update password. Try again!</div>';
        }
        $update_stmt->close();
    }
}
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-xl px-4 mt-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0 mt-2">Change Password</h4>
                </div>
                <div class="card-body">
                    <?= $message ?> 
                    <form method="POST">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-12 mb-3">
                                <label class="small mb-1">Current Password</label>
                                <input class="form-control" type="password" name="current_password" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="small mb-1">New Password</label>
                                <input class="form-control" type="password" name="new_password" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="small mb-1">Confirm New Password</label>
                                <input class="form-control" type="password" name="confirm_password" required>
                            </div>
                        </div>
                        <button class="btn btn-primary" type="submit">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </main>


<?php include 'include/footer.php'; ?>

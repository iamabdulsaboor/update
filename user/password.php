<?php 
include 'include/header.php'; 
?>
<?php

require_once '../config.php'; 

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    die("Unauthorized Access");
}

$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($db_password);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];


    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required!";
    } elseif (!password_verify($current_password, $db_password)) {
        $error = "Current password is incorrect!";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match!";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters!";
    } else {

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);


        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $user_id);

        if ($stmt->execute()) {
            $success = "Password updated successfully!";
        } else {
            $error = "Failed to update password!";
        }
        $stmt->close();
    }
}
?>
        <div id="layoutSidenav_content">
            <main>
               
                <!-- Main page content-->
                <div class="container-xl px-4 mt-4">
                    <!-- Wizard card example with navigation-->
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="mb-0 mt-2">Change Password</h4>
                                </div>
                                
                             </div>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="cardTabContent">
                                <!-- Wizard tab pane item 1-->
                                <div class="tab-pane  fade active show" id="wizard1" role="tabpanel" aria-labelledby="wizard1-tab">
                                    <div class="row justify-content-center">
                                     
                                       <div class="col-xl-12">
                                       <?php if (isset($error)) { ?>
                                                <div class="alert alert-danger"><?= $error; ?></div>
                                            <?php } elseif (isset($success)) { ?>
                                                <div class="alert alert-success"><?= $success; ?></div>
                                            <?php } ?>

                                            <form method="POST">
                                                <div class="mb-3">
                                                    <label class="form-label">Current Password</label>
                                                    <input type="password" class="form-control" name="current_password" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">New Password</label>
                                                    <input type="password" class="form-control" name="new_password" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Confirm New Password</label>
                                                    <input type="password" class="form-control" name="confirm_password" required>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </form>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <?php 
include 'include/footer.php'; 
?>
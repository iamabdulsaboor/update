<?php 
include 'include/header.php'; 
include 'include/sidebar.php'; 
require '../config.php'; 


if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        $_SESSION['message'] = "User not found!";
        $_SESSION['message_type'] = "alert-danger";
        header("Location: users_list.php");
        exit();
    }
} else {
    $_SESSION['message'] = "Invalid request!";
    $_SESSION['message_type'] = "alert-danger";
    header("Location: users_list.php");
    exit();
}
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-xl px-4 mt-4">
            <div class="card mb-4 mt-5">
                <div class="card-header">
                    <h4 class="mb-0 mt-2">Edit User</h4>
                </div>
                <div class="card-body">

                   
                    <?php if (isset($_SESSION['message'])): ?>
                        <div class="alert <?= $_SESSION['message_type']; ?>">
                            <?= $_SESSION['message']; ?>
                        </div>
                        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                    <?php endif; ?>

                    <form action="update_user.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Image</label>
                                <input class="form-control" type="file" name="image">
                                <?php if (!empty($user['image'])): ?>
                                    <img src="../uploads/<?= $user['image']; ?>" alt="User Image" width="50" class="mt-2">
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">First Name</label>
                                <input class="form-control" type="text" name="first_name" value="<?= $user['first_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Last Name</label>
                                <input class="form-control" type="text" name="last_name" value="<?= $user['last_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Email</label>
                                <input class="form-control" type="email" name="email" value="<?= $user['email']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Phone</label>
                                <input class="form-control" type="number" name="phone" value="<?= $user['phone']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">New Password (leave blank to keep current)</label>
                                <input class="form-control" type="password" name="password" placeholder="Enter new password">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Confirm Password</label>
                                <input class="form-control" type="password" name="confirm_password" placeholder="Confirm new password">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Package</label>
                                <select class="form-select" name="package" required>
                                    <option value="Basic" <?= $user['package'] == 'Basic' ? 'selected' : ''; ?>>Basic</option>
                                    <option value="Standard" <?= $user['package'] == 'Standard' ? 'selected' : ''; ?>>Standard</option>
                                    <option value="Premium" <?= $user['package'] == 'Premium' ? 'selected' : ''; ?>>Premium</option>
                                </select>
                            </div>  
                            <div class="col-md-2 mt-5">
                                <button type="submit" class="btn btn-primary">Update User</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </main>

<?php include 'include/footer.php'; ?>

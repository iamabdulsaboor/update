<?php include 'include/header.php'; ?>
<?php

$user_id = $_SESSION['user_id'] ?? null; // Get logged-in user ID

if (!$user_id) {
    die("Unauthorized Access");
}

// Fetch user details from the database
$stmt = $conn->prepare("SELECT image, first_name, last_name, email, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($image, $first_name, $last_name, $email, $phone);
$stmt->fetch();
$stmt->close();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $upload_dir = "../uploads/";

    // Image Upload
    if (!empty($_FILES['image']['name'])) {
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $upload_dir . time() . "_" . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validate file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed_types)) {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed!";
        } elseif (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $target_file; // Store the uploaded image path
        } else {
            $error = "Image upload failed!";
        }
    }

    // Validate inputs
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // Update user details
        $stmt = $conn->prepare("UPDATE users SET image = ?, first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $image, $first_name, $last_name, $email, $phone, $user_id);

        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
        } else {
            $error = "Failed to update profile!";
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
                                    <h4 class="mb-0 mt-2">Settings</h4>
                                </div>
                                
                             </div>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="cardTabContent">
                                <!-- Wizard tab pane item 1-->
                                <div class="tab-pane  fade active show" id="wizard1" role="tabpanel" aria-labelledby="wizard1-tab">
                                    <div class="row justify-content-center">
                                     
                                       <div class="col-xl-12">
                                       <?php if ($error) { ?>
                                                <div class="alert alert-danger"><?= $error; ?></div>
                                            <?php } elseif ($success) { ?>
                                                <div class="alert alert-success"><?= $success; ?></div>
                                            <?php } ?>

                                            <form method="POST" enctype="multipart/form-data">
                                                <div class="row gx-3 mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="small mb-1">Profile Image</label>
                                                        <input class="form-control" type="file" name="image">
                                                        <?php if ($image) { ?>
                                                            <img src="<?= $image; ?>" alt="Profile Image" width="100" class="mt-2">
                                                        <?php } ?>
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-3"></div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="small mb-1">First Name</label>
                                                        <input class="form-control" type="text" name="first_name" value="<?= htmlspecialchars($first_name); ?>" required>
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-3">
                                                        <label class="small mb-1">Last Name</label>
                                                        <input class="form-control" type="text" name="last_name" value="<?= htmlspecialchars($last_name); ?>" required>
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-3">
                                                        <label class="small mb-1">Email</label>
                                                        <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($email); ?>" required>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="small mb-1">Phone</label>
                                                        <input class="form-control" type="text" name="phone" value="<?= htmlspecialchars($phone); ?>" required>
                                                    </div>
                                                </div>

                                                <button class="btn btn-primary" type="submit">Save Changes</button>
                                            </form>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <?php include 'include/footer.php'; ?>
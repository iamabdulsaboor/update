<?php include 'include/header.php'; ?>
<?php
$user_id = $_SESSION['user_id'] ?? null; 

if (!$user_id) {
    die("Unauthorized Access");
}

$error = "";
$success = "";
$secret_key = "";
$public_key = "";

$stmt = $conn->prepare("SELECT secret_key, public_key FROM user_keys WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($db_secret_key, $db_public_key);
if ($stmt->fetch()) {
    $secret_key = $db_secret_key;
    $public_key = $db_public_key;
}
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $secret_key = trim($_POST['secret_key']);
    $public_key = trim($_POST['public_key']);

    if (empty($secret_key) || empty($public_key)) {
        $error = "Both Secret and Public keys are required!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM user_keys WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $stmt = $conn->prepare("UPDATE user_keys SET secret_key = ?, public_key = ? WHERE user_id = ?");
            $stmt->bind_param("ssi", $secret_key, $public_key, $user_id);
        } else {

            $stmt = $conn->prepare("INSERT INTO user_keys (user_id, secret_key, public_key) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $secret_key, $public_key);
        }

        if ($stmt->execute()) {
            $success = "Keys saved successfully!";
        } else {
            $error = "Failed to save keys!";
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
                                    <h4 class="mb-0 mt-2">TikTok APIS</h4>
                                </div>
                                
                             </div>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="cardTabContent">
                                <div class="tab-pane  fade active show" id="wizard1" role="tabpanel" aria-labelledby="wizard1-tab">
                                    <div class="row justify-content-center">
                                     
                                       <div class="col-xl-12">
                                       <?php if ($error) { ?>
                                            <div class="alert alert-danger"><?= $error; ?></div>
                                        <?php } elseif ($success) { ?>
                                            <div class="alert alert-success"><?= $success; ?></div>
                                        <?php } ?>

                                        <form method="POST">
                                            <div class="row gx-3 mb-3">
                                                <div class="col-md-12 mb-3">
                                                    <label class="small mb-1">Secret Key</label>
                                                    <input class="form-control" type="text" name="secret_key" value="<?= htmlspecialchars($secret_key); ?>" required>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label class="small mb-1">Public Key</label>
                                                    <input class="form-control" type="text" name="public_key" value="<?= htmlspecialchars($public_key); ?>" required>
                                                </div>
                                            </div>
                                            <button class="btn btn-primary" type="submit">Save</button>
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
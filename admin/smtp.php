<?php 
session_start();
include 'include/header.php'; 
include 'include/sidebar.php'; 
require_once '../config.php'; 

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $api_key = trim($_POST['API_key']);
    $publishable_key = trim($_POST['Publishable_key']);

   
    if (empty($api_key) || empty($publishable_key)) {
        $error = "Both API Key and Publishable Key are required!";
    } else {
       
        $stmt = $conn->prepare("SELECT id FROM stripe_settings LIMIT 1");
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
           
            $stmt = $conn->prepare("UPDATE stripe_settings SET api_key = ?, publishable_key = ? WHERE id = 1");
            $stmt->bind_param("ss", $api_key, $publishable_key);
        } else {
          
            $stmt = $conn->prepare("INSERT INTO stripe_settings (api_key, publishable_key) VALUES (?, ?)");
            $stmt->bind_param("ss", $api_key, $publishable_key);
        }

        if ($stmt->execute()) {
            $success = "Stripe API Keys saved successfully!";
        } else {
            $error = "Failed to save Stripe API Keys!";
        }

        $stmt->close();
    }
}
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-xl px-4 mt-4">
            <!-- Wizard card example with navigation-->
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="mb-0 mt-2">Stripe</h4>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="cardTabContent">
                        <!-- Wizard tab pane item 1-->
                        <div class="tab-pane fade active show" id="wizard1" role="tabpanel">
                            <div class="row justify-content-center">

                               
                                <?php if (!empty($success)) : ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <?= $success; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($error)) : ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?= $error; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <?php
                               
                                $stmt = $conn->prepare("SELECT api_key, publishable_key FROM stripe_settings LIMIT 1");
                                $stmt->execute();
                                $stmt->bind_result($api_key, $publishable_key);
                                $stmt->fetch();
                                $stmt->close();
                                ?>

                                <form method="POST" action="APIS.php">
                                    <div class="row gx-3 mb-3">
                                        <div class="col-md-12 mb-3">
                                            <label class="small mb-1">API Key</label>
                                            <input class="form-control" type="text" name="API_key" value="<?= htmlspecialchars($api_key); ?>">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="small mb-1">Publishable Key</label>
                                            <input class="form-control" type="text" name="Publishable_key" value="<?= htmlspecialchars($publishable_key); ?>">
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" type="submit">Save</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include 'include/footer.php'; ?>

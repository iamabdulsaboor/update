<?php
session_start();
include 'include/header.php';
include 'include/sidebar.php';
require '../config.php';

$query = "SELECT * FROM settings LIMIT 1";
$result = $conn->query($query);
$settings = $result->fetch_assoc();

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-xl px-4 mt-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0 mt-2">Settings</h4>
                </div>
                <div class="card-body">
                   
                    <?php if (isset($_SESSION['message'])): ?>
                        <div class="alert <?= $_SESSION['message_type']; ?> alert-dismissible fade show mt-3" role="alert">
                            <?= $_SESSION['message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                    <?php endif; ?>

                    <form action="update_settings.php" method="POST" enctype="multipart/form-data">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Logo</label>
                                <input class="form-control" type="file" name="logo">
                                <?php if ($settings['logo']) : ?>
                                    <img src="../uploads/<?= $settings['logo'] ?>" width="50" class="mt-2">
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Favicon</label>
                                <input class="form-control" type="file" name="favicon">
                                <?php if ($settings['favicon']) : ?>
                                    <img src="../uploads/<?= $settings['favicon'] ?>" width="50" class="mt-2">
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Site Title</label>
                                <input class="form-control" type="text" name="site_title" value="<?= $settings['site_title'] ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Admin Email</label>
                                <input class="form-control" type="email" name="admin_email" value="<?= $settings['admin_email'] ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Site Phone</label>
                                <input class="form-control" type="text" name="site_phone" value="<?= $settings['site_phone'] ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Site Address</label>
                                <input class="form-control" type="text" name="site_address" value="<?= $settings['site_address'] ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Date/Time</label>
                                <input class="form-control" type="datetime-local" name="datetime">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Timezone</label>
                                <select name="timezone" class="form-control">
                                    <?php
                                    $timezones = timezone_identifiers_list();
                                    foreach ($timezones as $timezone) {
                                        $selected = ($timezone == $settings['timezone']) ? 'selected' : '';
                                        echo "<option value='$timezone' $selected>$timezone</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Currency</label>
                                <input class="form-control" type="text" name="currency" value="<?= $settings['currency'] ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="small mb-1">Copyright</label>
                                <input class="form-control" type="text" name="copyright" value="<?= $settings['copyright'] ?>">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary" type="submit">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>


<?php include 'include/footer.php'; ?>

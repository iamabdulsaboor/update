<?php
include 'include/header.php';
include 'include/sidebar.php';
require '../config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);


    $query = "SELECT * FROM packages WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $package = $result->fetch_assoc();
    } else {
        $_SESSION['message'] = "Package not found!";
        $_SESSION['message_type'] = "alert-danger";
        header("Location: Packages.php");
        exit();
    }
} else {
    $_SESSION['message'] = "Invalid request!";
    $_SESSION['message_type'] = "alert-danger";
    header("Location: Packages.php");
    exit();
}

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-xl px-4 mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4 mt-5">
                        <div class="card-header">
                            <h4 class="mb-0 mt-2">Edit Package</h4>
                        </div>
                        <div class="card-body">
                            <form action="update_package.php" method="POST">
                                <input type="hidden" name="id" value="<?= $package['id'] ?>">

                                <div class="col-md-12 mb-3">
                                    <label class="small mb-1">Title</label>
                                    <input class="form-control" type="text" name="title" value="<?= $package['title'] ?>" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="small mb-1">Number of Products</label>
                                    <input class="form-control" type="number" name="num_products" value="<?= $package['num_products'] ?>" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="small mb-1">Price</label>
                                    <input class="form-control" type="text" name="price" value="<?= $package['price'] ?>" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="small mb-1">Feature</label>
                                    <div id="featureFields">
                                        <?php
                                        $features = explode(',', $package['features']);
                                        foreach ($features as $feature) {
                                            echo "<div class='input-group mb-2'>
                                                    <input type='text' name='features[]' class='form-control' value='" . trim($feature) . "' required>
                                                    <button type='button' class='btn btn-danger remove-feature'>-</button>
                                                  </div>";
                                        }
                                        ?>
                                    </div>
                                    <button type="button" class="btn btn-success mt-2" id="addFeature">+ Add Feature</button>
                                </div>

                                <div class="col-md-5 mt-5">
                                    <button type="submit" class="btn btn-primary">Update Package</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'include/footer.php'; ?>

    <script>
        document.getElementById('addFeature').addEventListener('click', function () {
            let featureFields = document.getElementById('featureFields');
            let newFeature = document.createElement('div');
            newFeature.classList.add('input-group', 'mb-2');
            newFeature.innerHTML = `<input type='text' name='features[]' class='form-control' required>
                                    <button type='button' class='btn btn-danger remove-feature'>-</button>`;
            featureFields.appendChild(newFeature);
        });

        document.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('remove-feature')) {
                e.target.parentNode.remove();
            }
        });
    </script>
</div>

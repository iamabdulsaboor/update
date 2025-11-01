<?php 
session_start();
include 'include/header.php'; 
include 'include/sidebar.php'; 
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-xl px-4 mt-4">
            <div class="row">
                <!-- Add Package Form -->
                <div class="col-md-6">
                    <div class="card mb-4 mt-5">
                        <div class="card-header">
                            <h4 class="mb-0 mt-2">Add Package</h4>
                        </div>
                        <div class="card-body">
                           
                            <?php if (isset($_SESSION['message'])): ?>
                                <div class="alert <?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                                    <?php echo $_SESSION['message']; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>

                            <form action="save_package.php" method="POST">
                                <div class="mb-3">
                                    <label class="small mb-1">Title</label>
                                    <input class="form-control" type="text" name="title" placeholder="Enter package title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small mb-1">Number of Products</label>
                                    <input class="form-control" type="number" name="num_products" placeholder="Enter number of products" required>
                                </div>
                                <select class="form-select" name="duration" required>
                                    <option selected disabled>-- Select Duration --</option>
                                    <option value="7">07 Days</option>
                                    <option value="15">15 Days</option>
                                    <option value="30">Monthly</option>
                                </select>

                                <div class="mb-3">
                                    <label class="small mb-1">Price</label>
                                    <input class="form-control" type="text" name="price" placeholder="Enter price" required>
                                </div>

                               
                                <div class="mb-3">
                                    <label class="small mb-1">Features</label>
                                    <div id="featureContainer">
                                        <input class="form-control mb-2" type="text" name="features[]" placeholder="Enter feature" required>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-success" id="addFeature">+ Add Feature</button>
                                </div>

                                <button type="submit" class="btn btn-primary">Add Package</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Packages List -->
                <div class="col-md-6">
                    <div class="card mb-4 mt-5">
                        <div class="card-header">
                            <h4 class="mb-0 mt-2">Packages List</h4>
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Products</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    require '../config.php';
                                    $query = "SELECT * FROM packages ORDER BY id DESC";
                                    $result = $conn->query($query);
                                    $counter = 1; 

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                                <td>{$counter}</td>
                                                <td>{$row['title']}</td>
                                                <td>{$row['num_products']}</td>
                                                <td>\${$row['price']}</td>
                                                <td>
                                                    <a href='edit_package.php?id={$row['id']}'><i class='fa-solid fa-edit text-dark'></i></a>
                                                    <a href='delete_package.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>
                                                        <i class='fa-regular fa-trash-can ms-4 text-danger'></i>
                                                    </a>
                                                </td>
                                            </tr>";
                                            $counter++;
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No users found</td></tr>";
                                }

                                $conn->close();
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'include/footer.php'; ?>
</div>


<script>
document.getElementById('addFeature').addEventListener('click', function () {
    let featureContainer = document.getElementById('featureContainer');
    let input = document.createElement('input');
    input.type = 'text';
    input.name = 'features[]';
    input.className = 'form-control mb-2';
    input.placeholder = 'Enter feature';
    featureContainer.appendChild(input);
});
</script>

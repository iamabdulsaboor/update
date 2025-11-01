<?php
session_start();
require '../config.php';

$message = "";

// Form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = trim($_POST['product_name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $image = "";

    // Upload image
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $image = basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath);
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO products (image, name, price, description, category_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $image, $productName, $price, $description, $category);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success mt-3'>✅ Product added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger mt-3'>❌ Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>

<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>

<!-- MAIN CONTENT -->
<div id="layoutSidenav_content">
    <main class="p-4">
        <div class="container-fluid">
            <div class="card shadow border-0 mt-5">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add Product</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($message)) echo $message; ?>

                    <form action="addproduct.php" method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Product Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Product Name</label>
                                <input type="text" name="product_name" class="form-control" placeholder="Enter Product Name" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Price</label>
                                <input type="number" step="0.01" name="price" class="form-control" placeholder="Enter Price" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    <?php
                                    $query = "SELECT id, title FROM categories ORDER BY title ASC";
                                    $result = $conn->query($query);
                                    if ($result && $result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['title']) . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            
                        </div>
                <div class="row mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Enter Product Description" required></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-5">Add Product</button>
                        </div>
                        
                        
                    </form>
                   
                </div>
            </div>
        </div>
    </main>
    <?php include 'include/footer.php'; ?>
</div>

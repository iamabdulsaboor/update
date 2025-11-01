<?php
session_start();
require '../config.php'; 
?>
<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>
            <div id="layoutSidenav_content">
                <main>
                    <!-- Main page content-->
                    <div class="container-xl px-4 mt-4">
                        <!-- Knowledge base home header option-->
                      
                    
                       
                        <!-- Knowledge base main category card 1-->
                        <div class="card mb-4 mt-5">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="mb-0 mt-2">Users List</h4>
                                    </div>
                                    
                                 </div>
                            </div>
                            <div class="card-body">
            
                            <?php if (isset($_SESSION['message'])): ?>
                                <div class="alert <?= $_SESSION['message_type']; ?>">
                                    <?= $_SESSION['message']; ?>
                                </div>
                                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                            <?php endif; ?>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NAME</th>
                                        <th>EMAIL</th>
                                        <th>Number</th>
                                        <th>Joined Date</th>
                                        <th>Package</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM users ORDER BY id DESC";
                                    $result = $conn->query($query);
                                    $counter = 1;

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>
                                                <td>{$counter}</td>
                                                <td>{$row['first_name']} {$row['last_name']}</td>
                                                <td>{$row['email']}</td>
                                                <td>{$row['phone']}</td>
                                                <td>" . date('d-m-Y', strtotime($row['created_at'])) . "</td>
                                                <td><span class='badge bg-success'>{$row['package_id']}</span></td>
                                                <td>
                                                    <a href='edit_user.php?id={$row['id']}'><i class='fa-solid fa-edit text-dark'></i></a>
                                                    <a href='delete_user.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>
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
                </main>
                <?php include 'include/footer.php'; ?>
             

<?php
session_start();
include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>
<?php require '../config.php'; ?>


<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<div id="layoutSidenav_content">
    <main>
        <div class="container-xl px-4 mt-4">

            

            <div class="card mb-4 mt-5">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="mb-0 mt-2">Promotion List</h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                <i class="fa-solid fa-add pe-2"></i> Send Message
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                
            <?php if (isset($_GET['success'])) { ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> Promotion email sent successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } elseif (isset($_GET['error'])) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Something went wrong. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } elseif (isset($_GET['deleted'])) { ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Deleted!</strong> Promotion has been removed.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } ?>



                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Users</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                             $query = "SELECT * FROM users ORDER BY id DESC";
                           
                             $counter = 1; 
                            $sql = "SELECT * FROM promotions ORDER BY created_at DESC";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>{$counter}</td>";
                                    
                               
                                    $userIds = explode(',', $row['user_ids']);
                                    $userEmails = [];
                                    foreach ($userIds as $userId) {
                                        $userQuery = "SELECT first_name, last_name FROM users WHERE id = '$userId'";
                                        $userResult = $conn->query($userQuery);
                                        if ($userRow = $userResult->fetch_assoc()) {
                                            $userEmails[] = $userRow['first_name'] . ' ' . $userRow['last_name'];

                                        }
                                    }
                                    echo "<td>" . htmlspecialchars(implode(', ', $userEmails)) . "</td>";

                                    echo "<td>" . htmlspecialchars($row['message']) . "</td>";
                                    echo "<td>
                                            <a href='delete_promotion.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this?\")'>
                                                <i class='fa-regular fa-trash-can ms-4 text-danger'></i>
                                            </a>
                                          </td>";
                                    echo "</tr>";
                                    $counter++;
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center'>No promotions found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal for Sending Promotion -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Send a Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="send_promotion.php" method="POST">
                    <div class="modal-body">
                        <div class="col-md-12 mb-3">
                            <label class="small mb-1">Select Users</label>
                            <select class="form-select" id="userSelect" name="user_ids[]" multiple required>
                            <?php
                            $userQuery = "SELECT id, first_name, last_name FROM users";
                            $userResult = $conn->query($userQuery);

                            if ($userResult) {
                                while ($user = $userResult->fetch_assoc()) {
                                    echo "<option value='" . htmlspecialchars($user['id']) . "'>" 
                                        . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) 
                                        . "</option>";
                                }
                            } else {
                                echo "<option value=''>No users found</option>";
                            }
                            ?>

                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="small mb-1">Message</label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#userSelect').select2({
            placeholder: "Select users",
            allowClear: true,
            width: '100%'
        });

        setTimeout(function() {
            $(".alert").fadeOut();
        }, 3000);
    });
</script>

<?php include 'include/footer.php'; ?>

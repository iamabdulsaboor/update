<?php 
include 'include/header.php'; 
?>
<?php



mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT
            p.id AS payment_id,
            pk.title,
            pk.num_products,
            pk.price,
            p.payment_status,
             DATE_ADD(p.created_at, INTERVAL pk.duration DAY) AS expired_on
        FROM
            payments p
        JOIN
            packages pk ON p.package_id = pk.id
        WHERE
            p.user_id = ?
        ORDER BY
            p.created_at DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $purchased_plans = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    echo "Error: " . $e->getMessage();
    exit();
}

?>


            <div id="layoutSidenav_content">
                <main>
                    <!-- Main page content-->
                    <div class="container-xl px-4 mt-4">
                        <!-- Knowledge base main category card 1-->
                        <div class="card mb-4 mt-5">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="mb-0 mt-2">Plan Management</h4>
                                    </div>
                                    
                                 </div>
                            </div>
                            <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Title</th>
                                        <th>Number of Products</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Expired On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Id</th>
                                        <th>Title</th>
                                        <th>Number of Products</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Expired On</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                <?php foreach ($purchased_plans as $plan): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($plan['payment_id']); ?></td>
                                        <td><?php echo htmlspecialchars($plan['title']); ?></td>
                                        <td><?php echo htmlspecialchars($plan['num_products']); ?></td>
                                        <td><?php echo htmlspecialchars($plan['price']); ?></td>
                                        <td>
                                            <?php if ($plan['payment_status'] == 'paid'): ?>
                                                <span class="badge bg-success">Purchased</span>
                                            <?php elseif ($plan['payment_status'] == 'pending'): ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Failed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date("d M Y", strtotime($plan['expired_on'])); ?></td>
                                        <td>
                                            <a href="delete_plan.php?id=<?php echo htmlspecialchars($plan['payment_id']); ?>" 
                                            onclick="return confirm('Are you sure you want to delete this plan?');">
                                                <i class="fa-regular fa-trash-can text-danger"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>

                            </table>
                        </div>
                        

                        </div>
                    </div>
                </main>
                <?php 
include 'include/footer.php'; 
?>
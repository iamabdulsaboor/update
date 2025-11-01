<?php
session_start();
require '../config.php'; 


// $query = "SELECT COUNT(*) AS total_users FROM users";
// $result = $conn->query($query);
// $row = $result->fetch_assoc();
// $total_users = $row['total_users'];


// $query = "SELECT COUNT(*) AS total_orders FROM payments";
// $result = $conn->query($query);
// $row = $result->fetch_assoc();
// $total_orders = $row['total_orders'];


// $query = "SELECT COUNT(*) AS today_orders FROM payments WHERE DATE(created_at) = CURDATE()";
// $result = $conn->query($query);
// $row = $result->fetch_assoc();
// $today_orders = $row['today_orders'];
?>
<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>

<div id="layoutSidenav_content">
    <main>
        <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
            <div class="container-xl px-4">
                <div class="page-header-content pt-4">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-auto mt-4">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="activity"></i></div>
                                Dashboard
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main page content-->
        <div class="container-xl px-4 mt-n10">
            <div class="row">
                <div class="col-lg-6 col-xl-3 mb-4">
                    <div class="card bg-light text-dark h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="me-3">
                                 
                                        <div class="text-lg fw-bold"></div>
                                        <div class="text-dark-75 small">Total Users</div>

                                </div>
                                <i class="feather-xl text-gray-500 fa-regular fa-user"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-xl-3 mb-4">
                    <div class="card bg-light text-dark h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="me-3">
                                    <div class="text-lg fw-bold">3</div>
                                    <div class="text-dark-75 small">Products scrap</div>
                                </div>
                                <i class="feather-xl text-gray-500 fa-regular fa-file"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Today -->
                <div class="col-lg-6 col-xl-3 mb-4">
                    <div class="card bg-light text-dark h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="me-3">
                                    <div class="text-lg fw-bold"></div>
                                    <div class="text-dark-75 small">Orders Today</div>
                                </div>
                                <i class="feather-xl text-gray-500 fa-regular fa-file-lines"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="col-lg-6 col-xl-3 mb-4">
                    <div class="card bg-light text-dark h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="me-3">
                                    <div class="text-lg fw-bold"></div>
                                    <div class="text-dark-75 small">Total Orders</div>
                                </div>
                                <i class="feather-xl text-gray-500 fa-regular fa-copy"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

                    <div class="row mt-5">
                        <div class="col-xl-6 mb-4">
                            <div class="card card-header-actions h-100">
                                <div class="card-header">
                                    Earnings Breakdown
                                    <div class="dropdown no-caret">
                                        <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="areaChartDropdownExample" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="text-gray-500" data-feather="more-vertical"></i></button>
                                        <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="areaChartDropdownExample">
                                            <a class="dropdown-item" href="#!">Last 12 Months</a>
                                            <a class="dropdown-item" href="#!">Last 30 Days</a>
                                            <a class="dropdown-item" href="#!">Last 7 Days</a>
                                            <a class="dropdown-item" href="#!">This Month</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#!">Custom Range</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area"><canvas id="myAreaChart" width="100%" height="30"></canvas></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 mb-4">
                            <div class="card card-header-actions h-100">
                                <div class="card-header">
                                    Products Scrapperd
                                    <div class="dropdown no-caret">
                                        <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="areaChartDropdownExample" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="text-gray-500" data-feather="more-vertical"></i></button>
                                        <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="areaChartDropdownExample">
                                            <a class="dropdown-item" href="#!">Last 12 Months</a>
                                            <a class="dropdown-item" href="#!">Last 30 Days</a>
                                            <a class="dropdown-item" href="#!">Last 7 Days</a>
                                            <a class="dropdown-item" href="#!">This Month</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#!">Custom Range</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-bar"><canvas id="myBarChart" width="100%" height="30"></canvas></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <?php include 'include/footer.php'; ?>
           
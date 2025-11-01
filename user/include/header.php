
<?php
session_start();
require '../config.php'; // Include database connection
require '../stripe-php/init.php';
// Fetch logo, favicon, and copyright from the settings table
$query = "SELECT logo, favicon, copyright FROM settings LIMIT 1";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $logo = $row['logo'];
    $favicon = $row['favicon'];
    $copyright = $row['copyright'];
} else {
    // Set default values if not found in DB
    $logo = 'assets/img/logo.png';
    $favicon = 'assets/img/logo/favicon.png';
    $copyright = '© ' . date('Y') . ' Your Company Name'; // Default copyright text
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <link rel="shortcut icon" type="image/x-icon" href="../uploads/<?php echo $favicon; ?>" />
        <script data-search-pseudo-elements="" defer="" src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" crossorigin="anonymous"></script>
   <style>
    .white{
        color: white !important;
    }
   </style>
    </head>
    <body class="nav-fixed">
        <nav class="topnav navbar navbar-expand shadow justify-content-between justify-content-sm-start navbar-light bg-white" id="sidenavAccordion">
            <!-- Sidenav Toggle Button-->
            <button class="btn btn-icon btn-transparent-dark order-1 order-lg-0 me-2 ms-lg-2 me-lg-0" id="sidebarToggle"><i data-feather="menu"></i></button>
            <!-- Navbar Brand-->
            <a class="navbar-brand pe-3 ps-4 ps-lg-2" href="index.html">User Panel</a>
            <!-- Navbar Search Input-->
            <!-- Navbar Items-->
            <ul class="navbar-nav align-items-center ms-auto">
                <!-- Navbar Search Dropdown-->
                <!-- User Dropdown-->
                <?php
                    $user_id = $_SESSION['user_id'] ?? null; // Get logged-in user ID

                    if (!$user_id) {
                        die("Unauthorized Access");
                    }

                    // Default image
                    $default_image = "assets/img/illustrations/profiles/profile-1.png";

                    // Fetch user details
                    $stmt = $conn->prepare("SELECT first_name, last_name, image FROM users WHERE id = ?");
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $stmt->bind_result($first_name, $last_name, $image);
                    $stmt->fetch();
                    $stmt->close();

                    // Use the uploaded image if available, otherwise use the default
                    $user_image = !empty($image) ? "../uploads/$image" : $default_image;

                    // Full name
                    $user_name = htmlspecialchars($first_name . " " . $last_name);
                    ?>
               <li class="nav-item dropdown no-caret dropdown-user me-3 me-lg-4">
                <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownUserImage" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="img-fluid" src="<?= $user_image; ?>" alt="User Image"/>
                </a>
                <div class="dropdown-menu dropdown-menu-end border-0 shadow animated--fade-in-up" aria-labelledby="navbarDropdownUserImage">
                    <h6 class="dropdown-header d-flex align-items-center">
                        <img class="dropdown-user-img" src="<?= $user_image; ?>" alt="User Image"/>
                        <div class="dropdown-user-details">
                            <div class="dropdown-user-details-name"><?= $user_name; ?></div>
                        </div>
                    </h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="Setting.php">
                        <div class="dropdown-item-icon"><i data-feather="settings"></i></div>
                        Setting
                    </a>
                    <a class="dropdown-item" href="logout.php">
                        <div class="dropdown-item-icon"><i data-feather="log-out"></i></div>
                        Logout
                    </a>
                </div>
            </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sidenav shadow-right sidenav-light">
                    <div class="sidenav-menu">
                        <div class="nav accordion" id="accordionSidenav">
    
                            <!-- Sidenav Menu Heading (Core)-->
                            <div class="sidenav-menu-heading"></div>
                            <!-- Sidenav Accordion (Dashboard)-->
                            <a class="nav-link" href="index.php">
                                <div class="nav-link-icon"><i class="fa-solid fa-gauge-simple"></i></div>
                                Dashboards
                            </a>
    
                            <div class="sidenav-menu-heading">Custom</div>
                            <!-- Sidenav Accordion (Flows)-->
                          
                          
                            <a class="nav-link pt-5" href="Product.php">
                                <div class="nav-link-icon"><i class="fa-regular fa-file"></i></div>
                                Product Management
                            </a>
                            <a class="nav-link pt-5" href="Plan.php">
                                <div class="nav-link-icon"><i  data-feather="dollar-sign"></i></div>
                                Plan Management
                            </a>
                            <a class="nav-link pt-5" href="APIS.php">
                                <div class="nav-link-icon"><i class="fa-regular fa-file-lines"></i></div>
                                APIS Setting
                            </a>
                          
                            <!-- Sidenav Link (Tables)-->
                          
                            <a class="nav-link pt-5 " href="javascript:void(0);" data-bs-toggle="collapse"
                            data-bs-target="#collapseFlows2" aria-expanded="false" aria-controls="collapseFlows2">
                            <div class="nav-link-icon"><i data-feather="settings"></i></div>
                            General
                            <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse " id="collapseFlows2" data-bs-parent="#accordionSidenav">
                            <nav class="sidenav-menu-nested nav">
                                <a class="nav-link pt-4" href="Setting.php"> Setting</a>
                                <a class="nav-link pt-4" href="password.php"> Change Password</a>
                            </nav>
                        </div>
                        </div>
                    </div>
                </nav>
            </div>
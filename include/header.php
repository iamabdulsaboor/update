<?php
session_start();
require 'config.php'; 
require 'stripe-php/init.php';

$query = "SELECT logo, favicon, copyright FROM settings LIMIT 1";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $logo = $row['logo'];
    $favicon = $row['favicon'];
    $copyright = $row['copyright'];
} else {
   
    $logo = 'assets/img/logo.png';
    $favicon = 'assets/img/logo/favicon.png';
    $copyright = '© ' . date('Y') . ' Your Company Name'; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Extension</title>
        <!-- All Plugins Css -->
        <link href="assets/css/plugins.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="assets/css/styles.css" rel="stylesheet">
        <link rel="shortcut icon" type="image/x-icon" href="uploads/<?php echo $favicon; ?>" />
    </head>
    <body class="blue-skin">
        <!-- ============================================================== -->
        <!-- Main wrapper - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <div id="main-wrapper">
            <!-- ============================================================== -->
            <!-- Top header  -->
            <!-- ============================================================== -->
            <!-- Start Navigation -->
			<div class="header header-light">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<nav id="navigation" class="navigation navigation-landscape">
								<div class="nav-header">
									<a class="nav-brand" href="index.php">
                                    <img src="uploads/<?php echo $logo; ?>" class="logo" alt="Company Logo" />
									</a>
									<div class="nav-toggle"></div>
								</div>
								<div class="nav-menus-wrapper" style="float: right;">
									<ul class="nav-menu">
									
										<li class="active mr-4"><a href="index.php">Home</a>
										</li>
										<li class="mr-4"><a href="pricing.php">Pricing</a>
										</li>

										<li  class="mr-4"><a href="contact.php">Contacts</a></li>
										<li>
                                            <?php if (isset($_SESSION['user_id'])): ?>
                                                <a href="user/index.php" class="hv-red">Dashboard</a>
                                                <a href="logout.php" class="hv-red">Logout</a>
                                            <?php else: ?>
                                                <a href="#" data-toggle="modal" data-target="#login" class="hv-red">Login</a>
                                            <?php endif; ?>
                                        </li>
										
									</ul>
								</div>
							</nav>
						</div>
					</div>
				</div>
			</div>
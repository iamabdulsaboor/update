<body class="nav-fixed">
<nav class="topnav navbar navbar-expand shadow justify-content-between justify-content-sm-start navbar-light bg-white"
        id="sidenavAccordion">
        <!-- Sidenav Toggle Button-->
        <button class="btn btn-icon btn-transparent-dark order-1 order-lg-0 me-2 ms-lg-2 me-lg-0" id="sidebarToggle"><i
                data-feather="menu"></i></button>
        <!-- Navbar Brand-->
        <a class="navbar-brand pe-3 ps-4 ps-lg-2" href="index.html">Admin Panel</a>
        <!-- Navbar Search Input-->
        <!-- Navbar Items-->
        <ul class="navbar-nav align-items-center ms-auto">
            <!-- Navbar Search Dropdown-->
            <!-- User Dropdown-->
            <li class="nav-item dropdown no-caret dropdown-user me-3 me-lg-4">
                <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownUserImage"
                    href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false"><img class="img-fluid"
                        src="assets/img/illustrations/profiles/profile-1.png" /></a>
                <div class="dropdown-menu dropdown-menu-end border-0 shadow animated--fade-in-up"
                    aria-labelledby="navbarDropdownUserImage">
                    <h6 class="dropdown-header d-flex align-items-center">
                        <img class="dropdown-user-img" src="assets/img/illustrations/profiles/profile-1.png" />
                        <div class="dropdown-user-details">
                            <div class="dropdown-user-details-name">Valerie Luna</div>
                            <div class="dropdown-user-details-email"><a href="/cdn-cgi/l/email-protection"
                                    class="__cf_email__"
                                    data-cfemail="3a4c564f545b7a5b555614595557">[email&#160;protected]</a></div>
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
                        <a class="nav-link" href="dashboard.php">
                            <div class="nav-link-icon"><i class="fa-solid fa-gauge-simple"></i></div>
                            Dashboards
                        </a>

                        <div class="sidenav-menu-heading">Custom</div>
                        <!-- Sidenav Accordion (Flows)-->
                        <a class="nav-link pt-4 " href="javascript:void(0);" data-bs-toggle="collapse"
                            data-bs-target="#collapseFlows" aria-expanded="false" aria-controls="collapseFlows">
                            <div class="nav-link-icon"><i data-feather="user"></i></div>
                            Products
                            <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse " id="collapseFlows" data-bs-parent="#accordionSidenav">
                            <nav class="sidenav-menu-nested nav">
                                <a class="nav-link pt-4" href="adduser.php"> Add Products</a>
                                <a class="nav-link pt-4" href="userlist.php"> Products List</a>
                            </nav>
                        </div>
                        <!-- Sidenav Accordion (Flows)-->
                       
                        <a class="nav-link pt-5" href="Packages.php">
                            <div class="nav-link-icon"><i  data-feather="dollar-sign"></i></div>
                            Packages
                        </a>
                      
                       
                        
                        <a class="nav-link pt-5" href="Promotion.php">
                            <div class="nav-link-icon"><i class="fa-regular fa-bell"></i></div>
                            Promotion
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
                            <!-- <a class="nav-link pt-4" href="APIS.php"> Stripe</a>
                            <a class="nav-link pt-4" href="smtp.php"> SMTP</a> -->
                            <a class="nav-link pt-4" href="password.php"> Change Password</a>
                        </nav>
                    </div>
                    </div>
                </div>
            </nav>
        </div>
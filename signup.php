<?php 
include 'include/header.php'; 
?>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $package = 'Basic'; 

    if ($password !== $confirm_password) {
        $_SESSION['alert'] = [
            'type' => 'danger',
            'message' => 'Passwords do not match!'
        ];
        header("Location: signup.php");
        exit();
    }

    $check_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['alert'] = [
            'type' => 'warning',
            'message' => 'Email already exists!'
        ];
        header("Location: signup.php");
        exit();
    }
    
    $stmt->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (first_name, last_name, email, password, package) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $package);

    if ($stmt->execute()) {

        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $first_name . ' ' . $last_name;

        $_SESSION['alert'] = [
            'type' => 'success',
            'message' => 'Account created successfully! Redirecting...'
        ];
        header("Location: user/index.php");
    } else {
        $_SESSION['alert'] = [
            'type' => 'danger',
            'message' => 'Something went wrong. Please try again.'
        ];
        header("Location: signup.php");
    }

    $stmt->close();
    $conn->close();
}
?>
<style>
    .btn.btn_apply.w-100{background:#675bca;color:#fff}
</style>
			<!-- End Navigation -->
			<div class="clearfix"></div>
			<!-- ============================================================== -->
			<!-- Top header  -->
			<!-- ============================================================== -->
			
			<!-- ============================ Dashboard Header Start================================== -->
			<div class="_agt_dash dark" style="background:#675bca url(assets/img/tag-light.png) no-repeat;">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="_capt9oi">
								<h1 class="text-light">Create An Account</h1>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- ========================== Dashboard Header header ============================= -->
			
			
			<!-- ========================== SignUp Elements ============================= -->
			<section class="gray-light">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-lg-11 col-md-11">
						
							<div class="row no-gutters position-relative log_rads">
								<div class="col-lg-5 col-md-5 theme-bg">
									<div class="lui_9okt6">
										<h2 class="text-light">Check Out<br>Customers Reviews</h2>
										<p class="text-light">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium.</p>
										<div class="_loh_revu97">
											<div class="owl-carousel owl-theme middle-arrow-hover" id="reviews-login">
											
												<!-- Single Reviews -->
												<div class="_loh_r96">
													<div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
													<div class="_loh_r92">
														<h4>Good Services</h4>
													</div>
													<div class="_loh_r93">
														<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>	
													</div>	
													<div class="_loh_foot_r93">
														<h4>Shilpa D. Setty</h4>
														<span>Team Leader</span>
													</div>												
												</div>
												
												<!-- Single Reviews -->
												<div class="_loh_r96">
													<div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
													<div class="_loh_r92">
														<h4>Good Services</h4>
													</div>
													<div class="_loh_r93">
														<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>	
													</div>	
													<div class="_loh_foot_r93">
														<h4>Adam Wilsom</h4>
														<span>Mak Founder</span>
													</div>												
												</div>
												
												<!-- Single Reviews -->
												<div class="_loh_r96">
													<div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
													<div class="_loh_r92">
														<h4>Customer Support</h4>
													</div>
													<div class="_loh_r93">
														<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>	
													</div>	
													<div class="_loh_foot_r93">
														<h4>Kunal M. Wilsom</h4>
														<span>CEO & Founder</span>
													</div>												
												</div>
												
												<!-- Single Reviews -->
												<div class="_loh_r96">
													<div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
													<div class="_loh_r92">
														<h4>Ultimate Services</h4>
													</div>
													<div class="_loh_r93">
														<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>	
													</div>	
													<div class="_loh_foot_r93">
														<h4>Mark Jugermark</h4>
														<span>MCL Founder</span>
													</div>												
												</div>
												<!-- Single Reviews -->
												<div class="_loh_r96">
													<div class="_bloi_quote"><i class="fa fa-quote-left"></i></div>
													<div class="_loh_r92">
														<h4>Item Support</h4>
													</div>
													<div class="_loh_r93">
														<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>	
													</div>	
													<div class="_loh_foot_r93">
														<h4>Kirti Washinton</h4>
														<span>Web Designer</span>
													</div>												
												</div>
											
											</div>
										</div>
									</div>
								</div>
								
								<div class="col-lg-7 col-md-7 position-static p-4 pl-md-0">
									<div class="log_wraps">
										<div class="log__heads">
											<h4 class="mt-0 logs_title">Sign <span class="theme-cl">Up</span></h4>
										</div>
                                      
                                        <?php if (isset($_SESSION['alert'])): ?>
										<div class="alert alert-<?php echo $_SESSION['alert']['type']; ?> alert-dismissible fade show" role="alert">
											<?php echo $_SESSION['alert']['message']; ?>
											<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
										</div>
										<?php unset($_SESSION['alert']); ?>
									<?php endif; ?>


                                        <form action="signup.php" method="POST">
											<div class="row">
												<div class="col-md-6">
													<div class="form-group">
														<label>First Name*</label>
														<input type="text" name="first_name" class="form-control" required>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label>Last Name*</label>
														<input type="text" name="last_name" class="form-control" required>
													</div>
												</div>
											</div>

											<div class="form-group">
												<label>Email Address*</label>
												<input type="email" name="email" class="form-control" required>
											</div>

											<div class="row">
												<div class="col-md-6">
													<div class="form-group">
														<label>Password*</label>
														<input type="password" name="password" minlength="8" class="form-control" required>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label>Confirm Password*</label>
														<input type="password" name="confirm_password" minlength="8" class="form-control" required>
													</div>
												</div>
											</div>

											<div class="logs_foot mb-3">
												
												<div class="logs_foot_last">
													Already have an account? <a href="#" data-toggle="modal" data-target="#login" class="hv-red">Login</a>
												</div>
											</div>

											<div class="form-group">
												<button type="submit" class="btn btn_apply w-100">Sign Up</button>
											</div>
										</form>

										
										
										
									</div>
								</div>
							</div>
						
						</div>
					</div>
				</div>
			</section>
			<!-- ========================== Login Elements ============================= -->
			<?php 
			include 'include/footer.php'; 
			?>
<?php 
include 'include/header.php'; 
?>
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
								<h1 class="text-light">Pricing</h1>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- ========================== Dashboard Header header ============================= -->
			
			
			<!-- ========================== Pricing Elements ============================= -->
            <section class="min-sec">
				<div class="container">
					
				
					<?php


                    $query = "SELECT * FROM packages ORDER BY price ASC";
                    $result = $conn->query($query);
                    ?>

                    <div class="row">
                        <?php while ($package = $result->fetch_assoc()): ?>
                            <div class="col-lg-4 col-md-4">
                                <div class="pricing_boxes <?php echo ($package['id'] == 2) ? 'featured' : ''; ?>"> 
                                    <div class="pricing_boxes_header">
                                        <div class="pricing_thumb_title">
                                            <h4><?php echo htmlspecialchars($package['title']); ?></h4>
                                        </div>
                                    </div>
                                    <div class="pricing_boxes_middle">
                                        <h2 class="pricing_rate">$<?php echo number_format($package['price'], 2); ?></h2>
                                        <span class="time_esti"><?php echo $package['duration']; ?>/ Days</span>

                                        <?php if (isset($_SESSION['user_id'])): ?>
                                            <form action="checkout.php" method="POST">
                                                <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
                                                <input type="hidden" name="package_name" value="<?php echo htmlspecialchars($package['title']); ?>">
                                                <input type="hidden" name="price" value="<?php echo $package['price']; ?>">
                                                <button type="submit" class="btn pricing_btn">Get Started</button>
                                            </form>
                                        <?php else: ?>
                                            <button type="button" class="btn pricing_btn" data-toggle="modal" data-target="#login">Get Started</button>
                                        <?php endif; ?>
                                    </div>

                                    <div class="pricing_boxes_detail">
                                        <ul class="pricing_lists">
                                            <?php
                                            $features = explode(",", $package['features']); 
                                            foreach ($features as $feature):
                                            ?>
                                                <li><?php echo htmlspecialchars(trim($feature)); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <?php $conn->close(); ?>
					
				</div>
			</section>
			<!-- ========================== Pricing Elements ============================= -->
			
			<!-- ============================ Call To Action Start ================================== -->
			<section class="call-to-act" style="background:#5d47dd url(assets/img/landing-bg.png) no-repeat">
				<div class="container">
					<div class="row justify-content-center">
					
						<div class="col-lg-7 col-md-8">
							<div class="clt-caption text-center mb-4">
								<h3>Subscribe Now!</h3>
								<p>Simple pricing plans. Unlimited web maintenance service</p>
							</div>
							<div class="inner-flexible-box subscribe-box">
								<div class="input-group">
									<input type="text" class="form-control large" placeholder="Enter your mail here">
									<button class="btn btn-subscribe" type="button"><i class="fa fa-arrow-right"></i></button>
								</div>
							</div>
						</div>				
					</div>
				</div>
			</section>
			<!-- ============================ Call To Action End ================================== -->
			
			<?php 
include 'include/footer.php'; 
?>
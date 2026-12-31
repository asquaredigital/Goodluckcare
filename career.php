<!DOCTYPE html>
<html lang="en">
<head>
<title>Career</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Careers at Goodluck Care. Apply to join our team of trained carers.">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="styles/bootstrap4/bootstrap.min.css">
<link href="plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.carousel.css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.theme.default.css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/animate.css">
<link rel="stylesheet" type="text/css" href="styles/about.css">
<link rel="stylesheet" type="text/css" href="styles/about_responsive.css">
<link rel="stylesheet" type="text/css" href="styles/career.css">
</head>
<body>

<div class="super_container">

	<!-- Menu -->

	<div class="menu trans_500">
		<div class="menu_content d-flex flex-column align-items-center justify-content-center text-center">
			<div class="menu_close_container"><div class="menu_close"></div></div>
			<ul>
				<li class="menu_item"><a href="index.php">Home</a></li>
				<li class="menu_item"><a href="about.php">About us</a></li>
				<li class="menu_item"><a href="TeamGLC.php">Team GLC</a></li>
				<li class="menu_item"><a href="ourservices.php">Our Services</a></li>

				<li class="menu_item"><a href="career.php">Career</a></li>
				<li class="menu_item"><a href="contact.php">Contact</a></li>
			</ul>
		</div>
	</div>
	
	<!-- Home -->

	<div class="home">
		<!-- <div class="background_image" style="background-image:url(images/about.jpg)"></div> -->
		<div class="parallax_background parallax-window" data-parallax="scroll" data-image-src="images/about.jpg" data-speed="0.8"></div>

		<!-- Header -->

		<header class="header" id="header">
			<div>
				<div class="header_top">
					<div class="container">
						<div class="row">
							<div class="col">
								<div class="header_top_content d-flex flex-row align-items-center justify-content-start">
									<div class="logo">
										<a href="#"><img src="images/logo.png" width="193px" height="58px" halt=""></a>	
									</div>
								<div class="header_top_extra d-flex flex-row align-items-center justify-content-start ml-auto">
										<div class="header_top_nav">
											<ul class="d-flex flex-row align-items-center justify-content-start">
												<li><a href="contact.php">Help Desk</a></li>
												<li><a href="contact.php">Reach Us</a></li>
											</ul>
										</div>
										<div class="header_top_phone">
											<i class="fa fa-phone" aria-hidden="true"></i>
											<span>020 3011 2119
												</span>
										</div>

									</div>
									<div class="hamburger ml-auto"><i class="fa fa-bars" aria-hidden="true"></i></div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="header_nav" id="header_nav_pin">
					<div class="header_nav_inner">
						<div class="header_nav_container">
							<div class="container">
								<div class="row">
									<div class="col">
										<div class="header_nav_content d-flex flex-row align-items-center justify-content-start">
											<nav class="main_nav">
												<ul class="d-flex flex-row align-items-center justify-content-start">
													<li><a href="index.php">Home</a></li>
													<li><a href="about.php">About Us</a></li>
													<li><a href="TeamGLC.php">Team GLC</a></li>
													<li><a href="ourservices.php">Our Services</a></li>
												

													<li class="active"><a href="career.php">Career</a></li>
													<li><a href="contact.php">Contact&nbsp;&nbsp;&nbsp;</a></li>
												</ul>
											</nav>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>	
			</div>
		</header>

		<div class="home_container">
			<div class="container">
				<div class="row">
					<div class="col">
						<div class="home_content">
							<div class="home_title">Career</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Career -->

	<div class="about career">
		<div class="container">
			<div class="row">

				<!-- Career Form -->
				<div class="col-lg-7 career_col">
					<div class="career_card">
						<h2 class="career_title">Join Our Team</h2>
						<p class="career_lead">Make a difference in someone’s life, every day.</p>
						<div class="career_text">
							<p>At Goodluck Care, we’re always looking for compassionate, reliable and dedicated individuals who share our passion for delivering high-quality, person-centred care.</p>
							<p>Join a friendly, supportive and professional team where your contribution is valued, your development is encouraged and your work makes a meaningful difference.</p>
							<p>Whether you’re an experienced carer or just starting your career in care, we’d love to hear from you.</p>
							<p>Complete the application form below, and a member of our recruitment team will be in touch.</p>
						</div>
						<form action="careermailer.php" id="career-form" method="post">
							<div class="career_field">
								<label for="career-name">Name</label>
								<input type="text" id="career-name" name="name" class="career_input" autocomplete="name" required="required">
							</div>
							<div class="career_field">
								<label for="career-email">E-mail</label>
								<input type="email" id="career-email" name="email" class="career_input" autocomplete="email" required="required">
							</div>
							<div class="career_field">
								<label for="career-phone">Phone Number <span>(optional)</span></label>
								<input type="tel" id="career-phone" name="phone" class="career_input" autocomplete="tel">
							</div>
							<button type="submit" class="career_button">Submit</button>
							<div id="career-messages" role="status"></div>
						</form>
					</div>
				</div>

				<!-- Contact Details -->
				<div class="col-lg-5 career_col">
					<div class="career_card career_contact">
						<h2 class="career_title">Contact details</h2>
						<ul>
							<li>
								<i class="fa fa-map-marker" aria-hidden="true"></i>
								<div><strong>Main Office</strong>Goodluck Care Limited,<br>Vista Business Centre,<br>50, Salisbury Road,<br>Suite 66 1st Floor,<br>Hounslow, Middlesex,<br>TW4 6JQ</div>
							</li>
							<li>
								<i class="fa fa-phone" aria-hidden="true"></i>
								<div><strong>Phone</strong><a href="tel:02030112119">020 3011 2119</a></div>
							</li>
							<li>
								<i class="fa fa-envelope" aria-hidden="true"></i>
								<div><strong>E-mail</strong><a href="mailto:contact@goodluckcare.co.uk">contact@goodluckcare.co.uk</a></div>
							</li>
							<li>
								<i class="fa fa-globe" aria-hidden="true"></i>
								<div><strong>Website</strong>www.goodluckcare.co.uk</div>
							</li>
							<li>
								<i class="fa fa-clock-o" aria-hidden="true"></i>
								<div><strong>Office Hours</strong>9.30 AM to 5.00 PM<small>Outside office hours, if your call is urgent you will be automatically transferred to the on call care coordinator.</small></div>
							</li>
						</ul>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Milestones -->

	

	<!-- CTA -->

	

	<!-- Doctors -->

	<!-- Footer -->
	
		<script>
	window.fwSettings={
	'widget_id':47000001917
	};
	!function(){if("function"!=typeof window.FreshworksWidget){var n=function(){n.q.push(arguments)};n.q=[],window.FreshworksWidget=n}}() 
</script>
<script type='text/javascript' src='https://widget.freshworks.com/widgets/47000001917.js' async defer></script>

	<script src="jquery-2.1.0.min.js"></script>
	<script src="app.js"></script>
	<script src="js/career.js"></script>
	<footer class="footer">
	   

		<div class="parallax_background parallax-window" data-parallax="scroll" data-image-src="images/footer.jpg" data-speed="0.8"></div>
		<div class="footer_content">
			<div class="container">
				<div class="row">

					<!-- Footer About -->
					<div class="col-lg-3 footer_col">
						<div class="footer_about">
									<div>
										<p style="color:#a5a5a5;"> <br>Proud member of</p>
										<img src="images/ukhca.png" height="35%" width="35%"> 
									</div>
							<div class="copyright">
Copyright &copy;<?php echo date('Y'); ?>, All rights reserved by www.goodluckcare.co.uk
</div>
						</div>
					</div>
					
					<!-- Footer Contact -->
					<div class="col-lg-5 footer_col">
						<div class="footer_contact">
							<div class="footer_contact_title">Quick Contact</div>
							<div class="footer_contact_form_container">
									<form action="contactmailer.php" id="ajax-contact" method="post" class="footer_contact_form" >
									<div class="d-flex flex-xl-row flex-column align-items-center justify-content-between">
										<input type="text" id="name" name="name" class="footer_contact_input" placeholder="Name" required="required">
										<input type="email" id="email" name="email" class="footer_contact_input" placeholder="E-mail" required="required">
									</div>
									<textarea name="message" id="message" class="footer_contact_input footer_contact_textarea" placeholder="Message" required="required"></textarea>
									<button type="submit" class="footer_contact_button">send message</button>
										  <div id="form-messages" style="color:#ffffff"></div>


									
						
                         </form>
							</div>
						</div>
					</div>

					<!-- Footer Hours -->
				
				</div>
				
			</div>
		</div>
		<div class="footer_bar">
			<div class="container">
				<div class="row">
					<div class="col">
						<div class="footer_bar_content d-flex flex-sm-row flex-column align-items-lg-center align-items-start justify-content-start">
							<nav class="footer_nav">
								<ul class="d-flex flex-lg-row flex-column align-items-lg-center align-items-start justify-content-start">
									<li ><a href="index.php">Home</a></li>
									<li><a href="about.php">About us</a></li>
									<li><a href="TeamGLC.php">Team GLC</a></li>
									<li><a href="ourservices.php">Our Services</a></li>

									<li class="active"><a href="career.php">Career</a></li>
									<li><a href="contact.php">Contact</a></li>
				
				
								</ul>
							</nav>
							<div class="footer_links">
								<ul class="d-flex flex-lg-row flex-column align-items-lg-center align-items-start justify-content-start">
									<li><a href="contact.php">Help Desk</a></li>
									<li><a href="contact.php">Reach Us</a></li>
								</ul>
							</div>
							<div class="footer_phone ml-lg-auto">
								<i class="fa fa-phone" aria-hidden="true"></i>
								<span>020 3011 2119	</span>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
</div>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="styles/bootstrap4/popper.js"></script>
<script src="styles/bootstrap4/bootstrap.min.js"></script>
<script src="plugins/greensock/TweenMax.min.js"></script>
<script src="plugins/greensock/TimelineMax.min.js"></script>
<script src="plugins/scrollmagic/ScrollMagic.min.js"></script>
<script src="plugins/greensock/animation.gsap.min.js"></script>
<script src="plugins/greensock/ScrollToPlugin.min.js"></script>
<script src="plugins/OwlCarousel2-2.2.1/owl.carousel.js"></script>
<script src="plugins/easing/easing.js"></script>
<script src="plugins/parallax-js-master/parallax.min.js"></script>
<script src="js/about.js"></script>
</body>
</html>
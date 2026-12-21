<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>

	<!-- Basic Page Needs
  	================================================== -->
	<meta charset="utf-8">
	<title>eAdvisor - Contact Us</title>

	<?php include('inc/site-top.php'); ?>
	
</head>
<body>

<?php $page = 'contact'; include('inc/header.php'); ?>

<!-- Hero
================================================== -->
<div class="uk-section uk-section-xlarge uk-position-relative uk-background-cover" style="background-image:url('images/bg-contact.jpg');">
	<div class="uk-position-absolute uk-position-top-right uk-width-1-2@m" style="height:100%; overflow:hidden;">
		<img src="images/contact-circle.svg" width="200" style="position:absolute; top:50px; left:25px;" uk-parallax="y: 0,-400;" />
		<img src="images/contact-arrow01.svg" style="position:absolute; right:-100px; top:100px;" uk-parallax="x: 0,-100;" />
		<img src="images/contact-circle.svg" style="position:absolute; top:150px; right:-200px;" uk-parallax="y: 0,-300;" />
		<img src="images/contact-arrow02.svg" style="position:absolute; left:-100px; bottom:50px;" uk-parallax="x: 0,100;" />
		<img src="images/contact-circle.svg" width="300" style="position:absolute; bottom:25px; left:50px;" uk-parallax="y: 0,-200;" />
	</div>
	
	<div class="uk-position-absolute uk-position-top-left uk-width-1-2@m uk-background-primary" style="height:100%"></div>
	<div class="uk-container">
		<div class="uk-grid-collapse uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m uk-position-relative">
				<h1 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;">Get a Custom Quote</h1>

				<h3 class="uk-text-contrast" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;">RIA Compliance Officer</h3>
				<div class="uk-width-2-3@m uk-text-contrast">
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;">Whether you know where to start or not, we can help. Contact us today to learn how we can help your advisory practice.</p>
				</div>
			</div>
		</div>

	</div>
</div>


<!-- Intro
================================================== -->
<div class="uk-section uk-section-default uk-background-cover uk-position-relative" style="background-image:url('images/about-bg01.jpg');">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-2-5@m uk-text-primary">
				<div class="uk-width-5-6@m">
					<h2 class="uk-h1" uk-scrollspy="cls: uk-animation-fade; delay: 500;">Let's Talk</h2>

					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;">Please let us know what questions you have and we’ll be happy to get back to you as quickly as possible with some answers. 

					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;">Let eAdvisor simplify your compliance needs.</p>

					<h3 uk-scrollspy="cls: uk-animation-fade; delay: 1250;">Headquartered in Gainesville, FL</h3>

					<h3 uk-scrollspy="cls: uk-animation-fade; delay: 1500;">Phone</h3>
					<p class="font13 lh5" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><a href="tel:352-331-1100" class="uk-link-reset">352-331-1100</a></p>
					
					<h3 uk-scrollspy="cls: uk-animation-fade; delay: 1500;">Email</h3>
					<p class="font13 lh5" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><a href="mailto:info@eadvisorcompliance.com" class="uk-link-reset">info@eadvisorcompliance.com</a></p>
				</div>
			</div>

			<div class="uk-width-expand@m" id="form">
				
					<div class="uk-grid-small" uk-grid>
						<div class="uk-width-1-2">
							<input type="text" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="First Name" />
						</div>
						<div class="uk-width-1-2">
							<input type="text" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Last Name" />
						</div>
						<div class="uk-width-1-1@m">
							<input type="text" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Company Name" />
						</div>
						<div class="uk-width-1-2@m">
							<input type="text" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Email Address" />
						</div>
						<div class="uk-width-1-2@m">
							<input type="text" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Phone Number" />
						</div>
					
						<!-- Horizontal Checkboxes with Text on the Left -->
						<div class="uk-width-1-1 uk-margin">
							<div class="uk-grid-small uk-child-width-auto" uk-grid>
								<label>Firm Brochure Design <input class="uk-checkbox" type="checkbox"></label>
								<label>Brochure Supplement Design <input class="uk-checkbox" type="checkbox"></label>
								<label>Manuals <input class="uk-checkbox" type="checkbox"></label>
								<label>Agreements <input class="uk-checkbox" type="checkbox"></label>
								<label>New Registrations <input class="uk-checkbox" type="checkbox"></label>
								<label>Maintenance Services <input class="uk-checkbox" type="checkbox"></label>
								<label>Self-governance Services <input class="uk-checkbox" type="checkbox"></label>
							</div>
						</div>
					
						<!-- Type Message Here Box -->
						<div class="uk-width-1-1">
							<textarea class="uk-textarea uk-box-shadow-medium" rows="8" style="border-color:var(--primary); border-radius:10px;" placeholder="Type Message Here…"></textarea>
						</div>
						<div class="uk-width-1-1 uk-text-right">
							<button class="uk-button uk-button-primary" id="submit">Submit</button>
						</div>
					</div>

				
				
				
				<div class="uk-alert-success" id="message" uk-alert style="display:none;">
					<a href class="uk-alert-close" uk-close></a>
					<p>Thanks for your submission we'll be in contact with you shortly.</p>
				</div>
				
				<script>
					document.getElementById("submit").addEventListener("click", function() {
						document.getElementById("message").style.display = "block";
					});
				</script>
			</div>
		</div>

	</div>
</div>


<?php include('inc/footer.php'); ?>


</body>
</html>
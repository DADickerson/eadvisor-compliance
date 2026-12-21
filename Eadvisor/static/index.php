<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>

	<!-- Basic Page Needs
  	================================================== -->
	<meta charset="utf-8">
	<title>eAdvisor</title>

	<?php include('inc/site-top.php'); ?>
	
</head>
<body>

<?php include('inc/header.php'); ?>


<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-dark uk-position-relative">
	<div class="uk-container">

		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-3-5@m">
				<style>
					#rotating-word { display: inline-block; position: relative; overflow: hidden; height: 1.3em; bottom:-.3em; }

					@keyframes slide-up-out {
					    0% { transform: translateY(0); opacity: 1; }
					    100% { transform: translateY(-100%); opacity: 0; }
					}

					@keyframes slide-up-in {
					    0% { transform: translateY(100%); opacity: 0; }
					    100% {  transform: translateY(0); opacity: 1; }
					}

					.slide-up-out {  animation: slide-up-out 0.5s forwards; }
					.slide-up-in { animation: slide-up-in 0.5s forwards; }
				</style>
				<h1 class="uk-h2 uk-text-secondary">Simple. Efficient. Personal. Compliance <em id="rotating-word" class="uk-text-lowercase uk-text-contrast">Solutions</em></h1>
				<script>
					// Array of words to rotate
					const words = ["Solutions", "Tools", "Resources", "Products", "Consultations", "Expertise", "Updates"];
					let currentWordIndex = 0;

					// Function to change the word
					function rotateWords() {
					    // Get the rotating word element
					    const rotatingWordElement = document.getElementById('rotating-word');

					    // Add the slide-out class
					    rotatingWordElement.classList.add('slide-up-out');

					    // Wait for the slide-out animation to complete
					    setTimeout(() => {
					        // Update the word after sliding out
					        rotatingWordElement.textContent = words[currentWordIndex];
					        
					        // Move to the next word or loop back to the start
					        currentWordIndex = (currentWordIndex + 1) % words.length;

					        // Remove the slide-out class and add the slide-in class
					        rotatingWordElement.classList.remove('slide-up-out');
					        rotatingWordElement.classList.add('slide-up-in');

					        // Remove the slide-in class after animation completes to reset
					        setTimeout(() => {
					            rotatingWordElement.classList.remove('slide-up-in');
					        }, 500); // Match the animation duration
					    }, 500); // Wait for slide-out animation to complete
					}

					// Initial call to set the first word
					rotateWords();

					// Set the interval to change the word every second
					setInterval(rotateWords, 2000);
				</script>

				<h3 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;">eAdvisor Compliance Offering RIA Compliance Solutions</h3>
				<div class="uk-width-2-3@m">
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;">With 30+ years of helping investment advisors navigate the ins and outs of federal and state RIA regulations, we aim to be your go-to for any and all questions.</p>
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><a href="/demo/contact" class="uk-button uk-button-secondary">Contact Us</a></p>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<img src="images/home-hero-element03.svg" class="uk-visible@m" />
				<div class="uk-hidden@m uk-height-small"></div>
			</div>
		</div>

	</div>

	<img src="images/home-hero-element01.svg" style="position:absolute; bottom:10px; left:-150px; width:200px;" uk-parallax="y: -10,-300;" />
	<img src="images/home-hero-element01.svg" style="position:absolute; top:-125px; left:50%; width:200px;" uk-parallax="x: 0,-100;" />
</div>


<!-- Section - Secondary
================================================== -->
<div class="uk-section uk-section-secondary uk-preserve-color" id="intro">
	<div class="uk-container">

		<h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 500;">Details Can Cost You <u>Everything</u></h2>
		<p class="uk-text-center font12" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 750;">We’re here to help protect your business.</p>
		
		<br />
		
		<div class="uk-child-width-1-4@l uk-child-width-1-2@s" uk-grid uk-height-match="target: > div > .uk-card > .uk-card-body">
			<div>
				<div class="uk-card gradient" uk-parallax="target: #intro; y: 20,0; opacity: 0,1; start: 0%; end: 120%;">
					<div class="uk-card-body">
						<h3>Stay Informed</h3>
						<p>Our objective is to keep Investment Advisors informed on the ever-changing regulatory landscape encircling this industry.</p>
					</div>

					<div class="uk-card-footer uk-text-right">
						<img src="images/home-icon01.svg" style="height:100px;" />
					</div>
				</div>
			</div>

			<div>
				<div class="uk-card gradient" uk-parallax="target: #intro; y: 30,0; opacity: 0,1; start: 0%; end: 120%; easing:1">
					<div class="uk-card-body">
						<h3>Ask Questions</h3>
						<p>And get answers without always being charged.</p>
					</div>

					<div class="uk-card-footer uk-text-right">
						<img src="images/home-icon02.svg" style="height:100px;" />
					</div>
				</div>
			</div>

			<div>
				<div class="uk-card gradient" uk-parallax="target: #intro; y: 40,0; opacity: 0,1; start: 0%; end: 120%; easing:2">
					<div class="uk-card-body">
						<h3>Talk With a Real Person</h3>
						<p>When you call, you’ll speak directly with the person handling your account. No call centers, just personal service.</p>
					</div>

					<div class="uk-card-footer uk-text-right">
						<img src="images/home-icon03.svg" style="height:100px;" />
					</div>
				</div>
			</div>

			<div>
				<div class="uk-card gradient" uk-parallax="target: #intro; y: 50,0; opacity: 0,1; start: 0%; end: 120%; easing:3">
					<div class="uk-card-body">
						<h3>Do What You Do Best</h3>
						<p>With eAdvisor on your side, your time can be freed of compliance frustration, so that you’re able to provide for the financial needs of 
your clients.</p>
					</div>

					<div class="uk-card-footer uk-text-right">
						<img src="images/home-icon04.svg" style="height:100px;" />
					</div>
				</div>
			</div>
		</div>

	</div>
</div>


<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-large uk-section-default uk-text-primary" id="complex">
	<div class="uk-container">

		<div uk-grid>
			<div class="uk-width-1-2@m">
				<div class="font30 lh5">
					<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 500;">Turn</div>
					<img src="images/word-complexity.svg" width="400" style="margin-left:-5px;" uk-scrollspy="cls: uk-animation-fade; delay: 750;" />
					<div class="uk-display-inline-block uk-position-relative">
						<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;">into action.</div>
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="272.078" height="37.086" viewBox="0 0 272.078 37.086" style="position:absolute; bottom:-10px; right:0; width:60%;" uk-parallax="target: #complex; start: 0%; end: 100%; stroke: 100%;">
						  <defs>
						    <clipPath id="clip-path1">
						      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
						    </clipPath>
						  </defs>
						  <g id="Group_533" data-name="Group 533" transform="translate(-767.578 924.352) rotate(-90)">
						    <line id="Line_107" data-name="Line 107" y2="251.922" transform="translate(901.5 767.578)" fill="none" stroke="#004f52" stroke-width="4"/>
						    <g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 924.352, 1029.028)">
						      <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path1)" uk-parallax="target: #complex; opacity: 0,1; start: 80%; end: 100%;">
						        <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
						      </g>
						    </g>
						  </g>
						</svg>
					</div>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<p uk-scrollspy="cls: uk-animation-fade; delay: 500;"><strong>Need Consultation or Self-Governing Options?</strong></p>
				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;">We work directly with RIAs to help with regulatory necessities. We have tools that span from helping with year-round maintenance to one-on-one consulting through special situations. We’re here to serve you with what you need. No more, no less.</p>
				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;">Our custom quote can list out the services that would benefit you.</p>
				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><a href="/demo/contact" class="uk-button uk-button-primary">Custom Quote</a></p>
			</div>
		</div>

	</div>
</div>



<!-- Section - Dark
================================================== -->
<div class="uk-section uk-section-large uk-section-dark" id="services">
	<div class="uk-container">

		<div uk-grid>
			<div class="uk-width-1-2@m">

				<div class="uk-child-width-auto" uk-grid>
					<div><img src="images/home-icon05.svg" width="100" uk-parallax="rotate:180" /></div>
					<div><img src="images/home-icon06.svg" width="100" uk-parallax="rotate:180"  /></div>
				</div>

				<div class="uk-position-relative uk-margin">
					<h2 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;">Our Services</h2>

					<p class="uk-text-lead" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;">Scalable solutions for your advisory.</p>

					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="128.241" height="105.551" viewBox="0 0 128.241 105.551" style="position:absolute; top:30px; left:-100px; width:90px;" uk-parallax="target: #services; start: 0%; end: 100%; stroke: 100%;">
					  <defs>
					    <clipPath id="clip-path2">
					      <rect id="Rectangle_243" data-name="Rectangle 243" width="128.241" height="105.551" fill="none"/>
					    </clipPath>
					    <clipPath id="clip-path-2">
					      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#acf6e4"/>
					    </clipPath>
					  </defs>
					  <g id="Group_113" data-name="Group 113" transform="translate(0 0)">
					    <g id="Group_112" data-name="Group 112" transform="translate(0 0)" clip-path="url(#clip-path2)">
					      <path id="Path_142" data-name="Path 142" d="M119.1,1.5H29.633C4.827,1.5,1.5,20.1,1.5,43.038v5.629C1.5,71.607,14.1,90.2,29.633,90.2h82.649" transform="translate(0.65 0.17)" fill="none" stroke="#acf6e4" stroke-miterlimit="10" stroke-width="3"/>
					      <g id="Group_564" data-name="Group 564" transform="translate(-833.413 989.387) rotate(-90)" uk-parallax="target: #services; opacity: 0,1; start: 80%; end: 100%;">
					        <g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 922.352, 951.028)">
					          <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path-2)">
					            <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#acf6e4"/>
					          </g>
					        </g>
					      </g>
					    </g>
					  </g>
					</svg>
				</div>

				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;">We’ve designed our services to help RIAs at every step of their journey. We can meet you where you’re at — whether that means guiding your business through initial compliance needs, SEC registration, or even step-by-step consultation for how to deal with a penalty.</p>
			</div>

			<div class="uk-width-expand@m">
				<ul class="uk-text-secondary" uk-accordion>
				    <li class="uk-open">
				        <a class="uk-accordion-title" href>New Advisor Registration</a>
				        <div class="uk-accordion-content">
				            <p>Give your business the best possible start (or transition) by leveraging our solutions to handle the set-up of your advisory practice from beginning to end.</p>

				            <strong>Sample Services:</strong>
				            <ul class="uk-list uk-list-disc uk-list-collapse uk-margin-remove-top">
				            	<li>SEC and State RIA Registration</li>
								<li>Create Firm Brochures and Agreements</li>
								<li>Prepare Compliance Manuals</li>
				            </ul>

				            <p class="uk-text-right"><a href="/demo/services#service1" class="uk-button uk-button-secondary">See Full List</a></p>
				        </div>
				    </li>
				    <li>
				        <a class="uk-accordion-title" href>Reporting Services</a>
				        <div class="uk-accordion-content">
				            <p>There are ongoing needs to maintain registration for your existing Investment Advisory practice with the SEC or with your State Regulatory Agency. We’ll help you keep track of it all.</p>
							
							<strong>Sample Services:</strong>
							<ul class="uk-list uk-list-disc uk-list-collapse uk-margin-remove-top">
								<li>IARD Administration</li>
								<li>Annual Report Checklist</li>
								<li>Registration Renewals</li>
							</ul>
							
							<p class="uk-text-right"><a href="/demo/services#service2" class="uk-button uk-button-secondary">See Full List</a></p>
				        </div>
				    </li>
				    <li>
				        <a class="uk-accordion-title" href>Self-Governance Services</a>
				        <div class="uk-accordion-content">
				            <p>Advisors need to establish effective self-governance practices to defend and uphold your fiduciary duty. Our compliance tools are designed to help your operations meet the level of responsibility required by law.</p>
							
							<strong>Sample Services:</strong>
							<ul class="uk-list uk-list-disc uk-list-collapse uk-margin-remove-top">
								<li>Written Policies and Procedures</li>
								<li>CCO Compliance Calendar®</li>
								<li>CCO Support®</li>
							</ul>
							
							<p class="uk-text-right"><a href="/demo/services#service3" class="uk-button uk-button-secondary">See Full List</a></p>
				        </div>
				    </li>
				    <li>
				        <a class="uk-accordion-title" href>Unique Scenarios</a>
				        <div class="uk-accordion-content">
				            <p>Compliance with the SEC and State Regulatory Agencies may not always be definable and your need may be complicated. We can assist.</p>
							
							<strong>Sample Services:</strong>
							<ul class="uk-list uk-list-disc uk-list-collapse uk-margin-remove-top">
								<li>Advisors with Hedge Funds</li>
								<li>SEC Form 13F Securities Reports</li>
								<li>IAR Continuing Education Assistance</li>
							</ul>
							
							<p class="uk-text-right"><a href="/demo/services#service4" class="uk-button uk-button-secondary">See Full List</a></p>
				        </div>
				    </li>
				</ul>

				<div class="uk-margin-large-top" uk-grid>
					<div class="uk-width-3-5@m">
						<p>If you don’t know where to start, we can help with that too. Just give us a call.</p>
					</div>
					<div class="uk-width-expand@m uk-text-right">
						<a href="/demo/contact" class="uk-button uk-button-secondary">Custom Quote</a>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>


<!-- Section - Secondary
================================================== -->
<div class="uk-section uk-section-secondary uk-preserve-color uk-background-cover" id="steps" style="background-image:url('images/home-bg01.jpg'); padding-bottom:0;">
	<div class="uk-container">

		<div class="uk-child-width-1-3@m uk-grid-large uk-text-left@m uk-text-center" uk-grid>
			<div>
				<div class="uk-position-relative uk-display-inline-block">
					<img src="images/step1.svg" width="150" class="uk-margin-left" uk-parallax="target: #steps; x: 20,0; opacity: 0,1; start: 0%; end: 125%;" />
					<h3 class="uk-margin-small" uk-parallax="target: #steps; x: 20,0; opacity: 0,1; start: 10%; end: 125%;">Speak with eAdvisor</h3>
					<div class="uk-width-3-4@m" uk-parallax="target: #steps; x: 20,0; opacity: 0,1; start: 10%; end: 125%;">
						<p>Share what you’re looking for and the level of assistance needed through an initial consultation.</p>
					</div>

					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="797.011" height="584.667" viewBox="0 0 797.011 584.667" class="uk-position-absolute uk-visible@m" style="width:150%; max-width:unset; bottom:-30%; left:0px;" uk-parallax="target: #steps; start: 0%; end: 125%; stroke: 100%;">
					  <defs>
					    <clipPath id="clip-path3">
					      <rect id="Rectangle_173" data-name="Rectangle 173" width="621.011" height="584.667" fill="none"/>
					    </clipPath>
					    <clipPath id="clip-path-32">
					      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
					    </clipPath>
					  </defs>
					  <g id="Group_567" data-name="Group 567" transform="translate(-162.989 -3832.996)">
					    <line id="Line_18" data-name="Line 18" x2="369" transform="translate(162.989 4278.163)" fill="none" stroke="#004f52" stroke-width="3"/>
					    <g id="Group_50" data-name="Group 50" transform="translate(338.989 3832.996)" clip-path="url(#clip-path3)">
					      <path id="Path_33" data-name="Path 33" d="M1.5,446.832v98.654s.076,36.419,39.735,37.293,249.947,0,249.947,0,41.453-3.142,41.453-37.293V43.493S331.114,1.5,366.371,1.617c31.076.1,178.842,0,178.842,0s48.67-3.769,48.092,31.529c-.222,13.562-.3,23.933-.3,31.75" transform="translate(0.036)" fill="none" stroke="#004f52" stroke-width="3"/>
					      <g id="Group_565" data-name="Group 565" transform="translate(616.218 59.207) rotate(155)" uk-parallax="target: #steps; opacity: 0,1; start: 80%; end: 100%;">
					        <g id="Group_528" data-name="Group 528" transform="translate(7.185 -15.407)" clip-path="url(#clip-path-32)">
					          <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
					        </g>
					      </g>
					    </g>
					  </g>
					</svg>
				</div>
			</div>
			<div>
				<div class="uk-position-relative uk-display-inline-block">
					<div style="height:100px;" class="uk-visible@m"></div>
					<img src="images/step2.svg" width="150" class="uk-margin-left" uk-parallax="target: #steps; x: 25,0; opacity: 0,1; start: 33%; end: 125%;"  />
					<h3 class="uk-margin-small" uk-parallax="target: #steps; x: 25,0; opacity: 0,1; start: 43%; end: 125%;">Get a Custom Quote</h3>
					<div class="uk-width-3-4@m" uk-parallax="target: #steps; x: 25,0; opacity: 0,1; start: 43%; end: 125%;">
						<p>After we learn a little about your business, you’ll receive a list of applicable services and tools.</p>
					</div>

					
					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="764.317" height="274.348" viewBox="0 0 764.317 274.348" class="uk-position-absolute uk-visible@m" style="width:150%; max-width:unset; bottom:-30%; left:0px;" uk-parallax="target: #steps; start: 0%; end: 85%; stroke: 100%;">
					  <defs>
					    <clipPath id="clip-path4">
					      <rect id="Rectangle_174" data-name="Rectangle 174" width="579.817" height="274.348" fill="none"/>
					    </clipPath>
					    <clipPath id="clip-path-42">
					      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
					    </clipPath>
					  </defs>
					  <g id="Group_568" data-name="Group 568" transform="translate(-768.534 -4329.902)">
					    <line id="Line_19" data-name="Line 19" x2="369" transform="translate(768.534 4472.576)" fill="none" stroke="#004f52" stroke-width="3"/>
					    <g id="Group_52" data-name="Group 52" transform="translate(953.034 4329.902)" clip-path="url(#clip-path4)">
					      <path id="Path_35" data-name="Path 35" d="M1.5,141.585v93.582s.081,36.419,42.592,37.293,461.218,0,461.218,0,44.433-3.142,44.433-37.293V21.363" transform="translate(0.146)" fill="none" stroke="#004f52" stroke-width="3" uk-parallax="start: 100%; end: 100%; stroke: 100%;"/>
					      <g id="Group_566" data-name="Group 566" transform="translate(526.747 12.895) rotate(-25)" uk-parallax="target: #steps; opacity: 0,1; start: 90%; end: 100%;">
					        <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path-42)">
					          <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
					        </g>
					      </g>
					    </g>
					  </g>
					</svg>
				</div>
			</div>
			<div>
				<div style="height:25px;" class="uk-visible@m"></div>
				<img src="images/step3.svg" width="150" class="uk-margin-left" uk-parallax="target: #steps; x: 30,0; opacity: 0,1; start: 66%; end: 125%;"  />
				<h3 class="uk-margin-small" uk-parallax="target: #steps; x: 30,0; opacity: 0,1; start: 76%; end: 125%;">Simplify your Compliance</h3>
				<div class="uk-width-3-4@m" uk-parallax="target: #steps; x: 30,0; opacity: 0,1; start: 76%; end: 125%;">
					<p>As your compliance partner, our goal is to optimize your time so that you can focus on your clients.</p>
				</div>
			</div>
		</div>

		<div style="height:150px;"></div>

		<div class="uk-background-primary uk-width-1-2@m uk-align-center uk-position-relative" style="padding:25px; border-radius:15px; margin-bottom:-35px;">
			<div class="uk-flex-middle uk-flex-center uk-child-width-auto@m uk-text-center" uk-grid>
				<div>
					<h3 class="uk-text-contrast uk-margin-remove">Take the First Step</h3>
				</div>
				<div>
					<a href="/demo/contact" class="uk-button uk-button-secondary">Custom Quote</a>
				</div>
			</div>
		</div>

	</div>
</div>


<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-large uk-section-default uk-text-primary" id="simplify">
	<div class="uk-container">

		<div class="uk-child-width-1-2@m uk-flex-middle" uk-grid>
			<div>
				<h2>
					<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 500;">Simplify Compliance.</div>
					<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><em>Maximize Time For</em></div>
					<div class="uk-display-inline-block uk-position-relative">
						<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><em>Clients.</em></div>
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="272.078" height="37.086" viewBox="0 0 272.078 37.086" style="position:absolute; top:12px; left:calc(100% + 20px); max-width:250px;" uk-parallax="target: #simplify; start: 0%; end: 100%; stroke: 100%;">
						  <defs>
						    <clipPath id="clip-path5">
						      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
						    </clipPath>
						  </defs>
						  <g id="Group_533" data-name="Group 533" transform="translate(-767.578 924.352) rotate(-90)">
						    <line id="Line_107" data-name="Line 107" y2="251.922" transform="translate(901.5 767.578)" fill="none" stroke="#004f52" stroke-width="4"/>
						    <g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 924.352, 1029.028)" uk-parallax="target: #simplify; opacity: 0,1; start: 80%; end: 100%;">
						      <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path5)">
						        <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
						      </g>
						    </g>
						  </g>
						</svg>
					</div>
				</h2>
			</div>
			<div>
				<p class="uk-text-large" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 1500;">Leverage eAdvisor’s deep knowledge of legalities and why those rules are in place to help prevent preventable trouble.</p>
			</div>
		</div>

	</div>
</div>


<?php include('inc/faqs.php'); ?>


<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-large uk-section-default" id="testimonials">
	<div class="uk-container">

		<h2 class="uk-text-primary" uk-parallax="target: #testimonials; opacity:0, 1; end:100%;">Testimonials</h2>

		<div class="uk-background-secondary uk-text-primary testimonials" uk-parallax="target: #testimonials; scale: .97, 1; end:135%; easing:5">
			<div class="uk-position-relative" uk-slider>

			    <div class="uk-slider-container">
			        <div class="uk-slider-items uk-child-width-1-1" uk-height-match=".quote">
			            <div>
			                <blockquote>
								<img src="images/quote.svg" width="50" uk-svg />
								<div class="quote">
									<p>When I first started as an independent RIA, I had no idea what my business needed to file. eAdvisor helped me through every step over the years, even as we became SEC registered.</p>
								</div>

								<div class="uk-margin-large-top">
									<cite>
										<h3 class="uk-margin-remove">Bob</h3>
										<small>Client for 30+ years</small>
									</cite>
								</div>
							</blockquote>
			            </div>
			            <div>
			                <blockquote>
								<img src="images/quote.svg" width="50" uk-svg />
								<div class="quote">
									<p>I should’ve contacted eAdvisor sooner, I was waiting for six months for approval, but eAdvisor called and got it done in one day.</p>
								</div>

								<div class="uk-margin-large-top">
									<cite>
										<h3 class="uk-margin-remove">Susie</h3>
										<small>Client for 7+ years</small>
									</cite>
								</div>
							</blockquote>
			            </div>
			            <div>
			                <blockquote>
								<img src="images/quote.svg" width="50" uk-svg />
								<div class="quote">
									<p>As a lawyer, I find it very helpful to have eAdvisor advise on how to proceed with a case involving financial regulations, their knowledge was crucial to the success of my client’s case.</p>
								</div>

								<div class="uk-margin-large-top">
									<cite>
										<h3 class="uk-margin-remove">John</h3>
										<small>Lawyers and Lawyers Co.</small>
									</cite>
								</div>
							</blockquote>
			            </div>
			        </div>
			    </div>

			    <div class="uk-position-bottom-right uk-position-small">
			    	<a href uk-slider-item="previous"><span uk-icon="icon: arrow-left; ratio: 2"></span></a>
					<a href uk-slider-item="next"><span uk-icon="icon: arrow-right; ratio: 2"></span></a>
				</div>

			</div>
		</div>

	</div>
</div>


<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-large uk-section-default uk-background-cover uk-text-primary" style="background-image:url('images/home-bg02.jpg');">
	<div class="uk-container">

		<div class="uk-flex-middle uk-grid-large uk-text-left@m uk-text-center" uk-grid>
			<div class="uk-width-2-3@m">
				<p class="uk-text-large font-secondary" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 500;">If you’re ready to explore what it means to have eAdvisor work one-on-one with you on compliance, we’re only a phone call away.</p>
			</div>
			<div class="uk-width-expand@m" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 750;">
				<a href="/demo/contact" class="uk-button uk-button-primary">Contact Us</a>
			</div>
		</div>

	</div>
</div>


<?php include('inc/footer.php'); ?>

</body>
</html>
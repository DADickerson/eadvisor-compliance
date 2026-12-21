<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>
	
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-KVHP45BP');</script>
	<!-- End Google Tag Manager -->
	
	<!-- Basic Page Needs
  	================================================== -->
	<meta charset="utf-8">
	<title><?php wp_title(''); ?><?php if(wp_title('', false)) { echo ' '; } ?> <?php bloginfo('name'); ?></title>

	<!-- Mobile Specific Metas
  	================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Favicons
	================================================== -->
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">

	<!-- CSS & Scripts
  	================================================== -->
  	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.14.0/css/all.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/uikit.min.css" /> 
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout.css" />
	
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit.min.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit-icons.min.js"></script>
	

	<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
	
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KVHP45BP"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- Header
================================================== -->
<div class="header uk-section-dark" id="top">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>

			<div class="uk-width-expand">
				<a href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg" class="logo uk-preserve" uk-svg /></a>
			</div>

			<div class="uk-width-auto">
				<nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
					<div class="uk-navbar-center">
						<?php nav(); ?>
					</div>
				</nav>
			</div>

		</div>

	</div><!-- container -->
</div>
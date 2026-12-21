<!-- Hero
================================================== -->
<div class="uk-section uk-section-xlarge uk-position-relative uk-background-cover" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/bg-contact.jpg');">
	<div class="uk-position-absolute uk-position-top-right uk-width-1-2@m" style="height:100%; overflow:hidden;">
		<img src="<?php echo get_template_directory_uri(); ?>/images/contact-circle.svg" width="200" style="position:absolute; top:50px; left:25px;" uk-parallax="y: 0,-400;" />
		<img src="<?php echo get_template_directory_uri(); ?>/images/contact-arrow01.svg" style="position:absolute; right:-100px; top:100px;" uk-parallax="x: 0,-100;" />
		<img src="<?php echo get_template_directory_uri(); ?>/images/contact-circle.svg" style="position:absolute; top:150px; right:-200px;" uk-parallax="y: 0,-300;" />
		<img src="<?php echo get_template_directory_uri(); ?>/images/contact-arrow02.svg" style="position:absolute; left:-100px; bottom:50px;" uk-parallax="x: 0,100;" />
		<img src="<?php echo get_template_directory_uri(); ?>/images/contact-circle.svg" width="300" style="position:absolute; bottom:25px; left:50px;" uk-parallax="y: 0,-200;" />
	</div>
	
	<div class="uk-position-absolute uk-position-top-left uk-width-1-2@m uk-background-primary" style="height:100%"></div>
	<div class="uk-container">
		<div class="uk-grid-collapse uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m uk-position-relative">
				<h1 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('title'); ?></h1>

				<h3 class="uk-text-contrast" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php echo get_field('sub_title'); ?></h3>
				<div class="uk-width-2-3@m uk-text-contrast">
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php echo get_field('text'); ?></p>
				</div>
			</div>
		</div>

	</div>
</div>
<!-- Intro
================================================== -->
<div class="uk-section uk-section-default uk-background-cover uk-position-relative" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/about-bg01.jpg');">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-2-5@m uk-text-primary">
				<div class="uk-width-5-6@m">
					<h2 class="uk-h1" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('title'); ?></h2>

					<?php echo get_field('text'); ?>

					<h3 uk-scrollspy="cls: uk-animation-fade; delay: 1250;"><?php echo get_field('location'); ?></h3>

					<h3 uk-scrollspy="cls: uk-animation-fade; delay: 1500;">Phone</h3>
					<p class="font13 lh5" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><a href="tel:<?php echo get_field('phone'); ?>" class="uk-link-reset"><?php echo get_field('phone'); ?></a></p>
					
					<h3 uk-scrollspy="cls: uk-animation-fade; delay: 1500;">Email</h3>
					<p class="font13 lh5" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><a href="mailto:<?php echo get_field('email'); ?>" class="uk-link-reset"><?php echo get_field('email'); ?></a></p>
				</div>
			</div>

			<div class="uk-width-expand@m" id="form">
				<?php echo do_shortcode(get_field('form_shortcode')); ?>
			</div>
		</div>

	</div>
</div>
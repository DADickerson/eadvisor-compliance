<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-large uk-section-default uk-background-cover uk-text-primary" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/home-bg02.jpg');">
	<div class="uk-container">

		<div class="uk-flex-middle uk-grid-large uk-text-left@m uk-text-center" uk-grid>
			<div class="uk-width-2-3@m">
				<p class="uk-text-large font-secondary" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 500;"><?php echo get_field('text'); ?></p>
			</div>
			<div class="uk-width-expand@m" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 750;">
				<?php if(get_field('button')): ?><a href="<?php echo get_field('button')['url']; ?>" class="uk-button uk-button-primary"><?php echo get_field('button')['title']; ?></a><?php endif; ?>
			</div>
		</div>

	</div>
</div>
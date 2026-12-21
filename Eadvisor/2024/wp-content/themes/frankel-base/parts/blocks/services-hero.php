<!-- Hero
================================================== -->
<div class="uk-section uk-section-xlarge uk-section-primary uk-position-relative uk-preserve-color" style="padding-bottom:0;">
	<img src="<?php echo get_template_directory_uri(); ?>/images/services-bg01.png" uk-parallax="scale: 1,1.2" uk-cover />
	<div class="uk-container uk-position-relative">

		<h1 class="uk-text-secondary uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('title'); ?></h1>
		<h3 class="uk-text-contrast uk-margin-small-top uk-margin-large-bottom" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php echo get_field('sub_title'); ?></h3>

		<?php if(get_field('button')): ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><a href="<?php echo get_field('button')['url']; ?>" class="uk-button uk-button-secondary"><?php echo get_field('button')['title']; ?></a></p><?php endif; ?>

	</div>
	
	<div class="uk-margin-large-top" style="margin-bottom:-75px;" uk-slider>
		<?php if(have_rows('services')): ?>
			<div class="uk-text-center uk-flex-right uk-flex-middle uk-grid-small uk-child-width-auto" style="padding:0 5%;" uk-grid>
				<div><a href uk-slider-item="previous"><span style="color:var(--white);" uk-icon="icon: chevron-left; ratio:1.5"></span></a></div>
				<div><a href uk-slider-item="next"><span style="color:var(--white);"  uk-icon="icon: chevron-right; ratio:1.5"></span></a></div>
			</div>

			<div class="uk-slider-container uk-padding-small">
				<div class="uk-slider-items uk-child-width-1-4@l uk-child-width-1-3@m uk-child-width-1-2@s uk-grid-small uk-flex-right" uk-height-match="target: .details">
					<?php while(have_rows('services')): the_row(); ?>
					<div>
						<div class="uk-card uk-card-body secondary">
							<div class="details">
								<h3><?php echo get_sub_field('title'); ?></h3>
								<p class="font7 lh3"><?php echo get_sub_field('text'); ?></p>
							</div>
			
							<?php if(get_sub_field('button')): ?><p><a href="<?php echo get_sub_field('button')['url']; ?>" class="uk-button uk-button-primary" uk-scroll><?php echo get_sub_field('button')['title']; ?></a></p><?php endif; ?>
						</div>
					</div>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>

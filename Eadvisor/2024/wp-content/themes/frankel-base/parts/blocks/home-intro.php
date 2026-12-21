<!-- Home Intro
================================================== -->
<div class="uk-section uk-section-secondary uk-preserve-color" id="intro">
	<div class="uk-container">

		<h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('title'); ?></h2>
		<p class="uk-text-center font12" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 750;"><?php echo get_field('text'); ?></p>
		
		<br />
		
		<?php if(have_rows('cards')): ?>
		<div class="uk-child-width-1-4@l uk-child-width-1-2@s" uk-grid uk-height-match="target: > div > .uk-card > .uk-card-body">
			<?php while(have_rows('cards')): the_row(); ?>
			<div>
				<div class="uk-card gradient" uk-parallax="target: #intro; y: 20,0; opacity: 0,1; start: 0%; end: 120%;">
					<div class="uk-card-body">
						<h3><?php echo get_sub_field('title'); ?></h3>
						<p><?php echo get_sub_field('text'); ?></p>
					</div>

					<div class="uk-card-footer uk-text-right">
						<img src="<?php echo get_sub_field('icon')['url']; ?>" style="height:100px;" />
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		<?php endif; ?>

	</div>
</div>
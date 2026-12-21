<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-large uk-section-default" id="testimonials">
	<div class="uk-container">

		<h2 class="uk-text-primary" uk-parallax="target: #testimonials; opacity:0, 1; end:100%;"><?php echo get_field('title'); ?></h2>
		
		<?php if(have_rows('testimonials')): ?>
		<div class="uk-background-secondary uk-text-primary testimonials" uk-parallax="target: #testimonials; scale: .97, 1; end:135%; easing:5">
			<div class="uk-position-relative" uk-slider>

				<div class="uk-slider-container">
					<div class="uk-slider-items uk-child-width-1-1" uk-height-match=".quote">
						<?php while(have_rows('testimonials')): the_row(); ?>
						<div>
							<blockquote>
								<img src="<?php echo get_template_directory_uri(); ?>/images/quote.svg" width="50" uk-svg />
								<div class="quote">
									<p><?php echo get_sub_field('quote'); ?></p>
								</div>

								<div class="uk-margin-large-top">
									<cite>
										<h3 class="uk-margin-remove"><?php echo get_sub_field('name'); ?></h3>
										<small><?php echo get_sub_field('credit'); ?></small>
									</cite>
								</div>
							</blockquote>
						</div>
						<?php endwhile; ?>
					</div>
				</div>

				<div class="uk-position-bottom-right uk-position-small uk-visible@m">
					<a href uk-slider-item="previous"><span uk-icon="icon: arrow-left; ratio: 2"></span></a>
					<a href uk-slider-item="next"><span uk-icon="icon: arrow-right; ratio: 2"></span></a>
				</div>
				
				<div class="uk-hidden@m uk-text-center">
					<a href uk-slider-item="previous"><span uk-icon="icon: arrow-left; ratio: 2"></span></a>
					<a href uk-slider-item="next"><span uk-icon="icon: arrow-right; ratio: 2"></span></a>
				</div>

			</div>
		</div>
		<?php endif; ?>

	</div>
</div>
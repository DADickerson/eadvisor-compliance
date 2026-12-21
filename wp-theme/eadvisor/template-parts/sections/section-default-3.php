<?php
/**
 * Section: Section Default 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default" id="testimonials">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary" data-reveal="x:0;y:0;scale:1"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-background-secondary uk-text-primary testimonials" data-reveal="x:0;y:40;scale:1">
			<div class="uk-position-relative" uk-slider>

			    <div class="uk-slider-container">
			        <div class="uk-slider-items uk-child-width-1-1" uk-height-match=".quote">
			            <?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
			                <blockquote>
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="50" uk-svg alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
								<div class="quote">
									<?php the_sub_field( 'text' ); ?>
								</div>

								<div class="uk-margin-large-top">
									<cite>
										<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
										<small><?php dd_text( 'text_2' ); ?></small>
									</cite>
								</div>
							</blockquote>
			            </div>
			            <?php endwhile; ?>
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

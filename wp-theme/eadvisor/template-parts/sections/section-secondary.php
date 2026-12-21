<?php
/**
 * Section: Section Secondary
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-secondary uk-preserve-color" id="intro">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center font12" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 750;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		
		<br />
		
		<div class="uk-child-width-1-4@l uk-child-width-1-2@s" uk-grid uk-height-match="target: > div > .uk-card > .uk-card-body">
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
				<div class="uk-card gradient" data-reveal="<?php dd_attr( 'data_reveal' ); ?>">
					<div class="uk-card-body">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						<?php the_sub_field( 'text' ); ?>
					</div>

					<div class="uk-card-footer uk-text-right">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:100px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					</div>
				</div>
			</div>

			<?php endwhile; ?>

			<?php while ( have_rows( 'cards_2' ) ) : the_row(); ?>
<div>
				<div class="uk-card gradient" data-reveal="<?php dd_attr( 'data_reveal' ); ?>">
					<div class="uk-card-body">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						<?php the_sub_field( 'text' ); ?>
					</div>

					<div class="uk-card-footer uk-text-right">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:100px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					</div>
				</div>
			</div>

			<?php endwhile; ?>
		</div>

	</div>
</div>

<?php
/**
 * Section: Hero 4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-xlarge uk-position-relative uk-background-cover" style="background-image:url('<?php dd_image( 'background_image' ); ?>');">
	<div class="uk-position-absolute uk-position-top-right uk-width-1-2@m" style="height:100%; overflow:hidden;">
		<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="<?php dd_attr( 'style' ); ?>" uk-parallax="<?php dd_attr( 'uk_parallax' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
		<?php endwhile; ?>
		<?php while ( have_rows( 'images_2' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="<?php dd_attr( 'style' ); ?>" uk-parallax="<?php dd_attr( 'uk_parallax' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
		<?php endwhile; ?>
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="300" style="position:absolute; bottom:25px; left:50px;" uk-parallax="y: 0,-200;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
	</div>
	
	<div class="uk-position-absolute uk-position-top-left uk-width-1-2@m uk-background-primary" style="height:100%"></div>
	<div class="uk-container">
		<div class="uk-grid-collapse uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m uk-position-relative">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>

				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-contrast" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<div class="uk-width-2-3@m uk-text-contrast">
					<?php if ( get_sub_field( 'text' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
			</div>
		</div>

	</div>
</div>

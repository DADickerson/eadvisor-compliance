<?php
/**
 * Section: Hero 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="about-hero uk-section uk-section-xlarge uk-position-relative" style="padding-bottom:25px;">
	<div class="uk-container">

		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>

				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-contrast" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<div class="uk-width-2-3@m uk-text-contrast">
					<?php if ( get_sub_field( 'text' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="max-width:125%; position:relative; margin-bottom:-50px; opacity:.7" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			</div>
		</div>

	</div>

	<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="<?php dd_attr( 'style' ); ?>" uk-parallax="<?php dd_attr( 'uk_parallax' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
	<?php endwhile; ?>
</div>

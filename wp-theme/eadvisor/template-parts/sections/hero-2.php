<?php
/**
 * Section: Hero 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="about-hero uk-section uk-section-xlarge uk-position-relative">

	<div class="uk-container">
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>

			<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-contrast" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
			<div class="uk-width-2-3@m uk-text-contrast uk-align-center">
				<?php if ( get_sub_field( 'text' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
		</div>

	</div>
</div>

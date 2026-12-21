<?php
/**
 * Section: Section Default 4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default uk-background-cover uk-text-primary" style="background-image:url('<?php dd_image( 'background_image' ); ?>');">
	<div class="uk-container">

		<div class="uk-flex-middle uk-grid-large uk-text-left@m uk-text-center" uk-grid>
			<div class="uk-width-2-3@m">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large font-secondary" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 500;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<div class="uk-width-expand@m" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 750;">
				<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
			</div>
		</div>

	</div>
</div>

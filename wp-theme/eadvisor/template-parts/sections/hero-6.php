<?php
/**
 * Section: Hero 6
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-xlarge uk-section-primary uk-position-relative uk-preserve-color" style="padding-bottom:0;">
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-parallax="scale: 1,1.2" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
	<div class="uk-container uk-position-relative">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-secondary uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-contrast uk-margin-small-top uk-margin-large-bottom" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>

		<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>

	</div>

	<div class="uk-margin-large-top" style="margin-bottom:-75px;" uk-slider>

	    <div tabindex="-1" class="uk-flex-middle" uk-grid>
	    	<div class="uk-width-auto@m uk-width-auto uk-light uk-text-right">
				<div style="width:100px;">
	    			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><a href uk-slider-item="<?php dd_attr( 'uk_slider_item' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-svg alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a></div>
	        		<?php endwhile; ?>
				</div>
	    	</div>

	    	<div class="uk-width-expand">
	    		<div class="uk-slider-container uk-padding-small">
			        <div class="uk-slider-items uk-child-width-1-4@l uk-child-width-1-3@m uk-child-width-1-2@s uk-grid-small uk-flex-right" uk-height-match="target: .details">
			            <?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
			                <div class="uk-card uk-card-body secondary">
			                	<div class="details">
		                        	<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		                        	<?php if ( get_sub_field( 'text' ) ) : ?><p class="font7 lh3"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		                        </div>

		                        <p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			                </div>
			            </div>
			            <?php endwhile; ?>
			        </div>
			    </div>
		    </div>
	    </div>

	</div>
</div>

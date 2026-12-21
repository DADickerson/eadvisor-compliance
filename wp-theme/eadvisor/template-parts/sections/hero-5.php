<?php
/**
 * Section: Hero 5
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-sectin-default">

	<div class="uk-container">
		
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<?php the_sub_field( 'text' ); ?>

		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>

		<?php the_sub_field( 'text_2' ); ?>
		
		<?php if ( get_sub_field( 'heading_3' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_3' ); ?></h2><?php endif; ?>

		<?php the_sub_field( 'text_3' ); ?>

		<?php if ( get_sub_field( 'heading_4' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_4' ); ?></h2><?php endif; ?>

		<?php the_sub_field( 'text_4' ); ?>
		
		<?php if ( get_sub_field( 'heading_5' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_5' ); ?></h2><?php endif; ?>
		
		<?php the_sub_field( 'text_5' ); ?>
		
		<?php if ( get_sub_field( 'heading_6' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_6' ); ?></h2><?php endif; ?>
		
		<?php the_sub_field( 'text_6' ); ?>
		
		<?php if ( get_sub_field( 'heading_7' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_7' ); ?></h2><?php endif; ?>
				
		<?php the_sub_field( 'text_7' ); ?>
		
		<?php if ( get_sub_field( 'heading_8' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_8' ); ?></h2><?php endif; ?>
		
		<?php the_sub_field( 'text_8' ); ?>
		
		<?php if ( get_sub_field( 'heading_9' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading_9' ); ?></h2><?php endif; ?>
		
		<?php the_sub_field( 'text_9' ); ?>
		
	</div>
</div>

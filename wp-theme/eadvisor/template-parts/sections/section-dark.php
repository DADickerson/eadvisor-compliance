<?php
/**
 * Section: Section Dark
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-dark" id="services">
	<div class="uk-container">

		<div uk-grid>
			<div class="uk-width-1-2@m">

				<div class="uk-child-width-auto" uk-grid>
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="100" alt="<?php dd_alt( 'image' ); ?>" data-spin="<?php dd_attr( 'data_spin' ); ?>"><?php endif; ?></div>
					<?php endwhile; ?>
				</div>

				<div class="uk-position-relative uk-margin">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text' ); ?></p><?php endif; ?>

					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="128.241" height="105.551" viewBox="0 0 128.241 105.551" style="position:absolute; top:30px; left:-100px; width:90px;" data-draw>
					  <defs>
					    <clipPath id="clip-path2">
					      <rect id="Rectangle_243" data-name="Rectangle 243" width="128.241" height="105.551" fill="none"/>
					    </clipPath>
					    <clipPath id="clip-path-2">
					      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#acf6e4"/>
					    </clipPath>
					  </defs>
					  <g id="Group_113" data-name="Group 113" transform="translate(0 0)">
					    <g id="Group_112" data-name="Group 112" transform="translate(0 0)" clip-path="url(#clip-path2)">
					      <path id="Path_142" data-name="Path 142" d="M119.1,1.5H29.633C4.827,1.5,1.5,20.1,1.5,43.038v5.629C1.5,71.607,14.1,90.2,29.633,90.2h82.649" transform="translate(0.65 0.17)" fill="none" stroke="#acf6e4" stroke-miterlimit="10" stroke-width="3"/>
					      <g id="Group_564" data-name="Group 564" transform="translate(-833.413 989.387) rotate(-90)" data-draw-tip>
					        <g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 922.352, 951.028)">
					          <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path-2)">
					            <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#acf6e4"/>
					          </g>
					        </g>
					      </g>
					    </g>
					  </g>
					</svg>
				</div>

				<?php if ( get_sub_field( 'text_2' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
			</div>

			<div class="uk-width-expand@m">
				<ul class="uk-text-secondary" uk-accordion>
				    <?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li class="uk-open">
				        <a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
				        <div class="uk-accordion-content">
				            <?php the_sub_field( 'text_2' ); ?>

				            <strong><?php dd_text( 'text_3' ); ?></strong>
				            <ul class="uk-list uk-list-disc uk-list-collapse uk-margin-remove-top">
				            	<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
								<?php endwhile; ?>
				            </ul>

				            <p class="uk-text-right"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				        </div>
				    </li><?php endwhile; ?>
				    <?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<li>
				        <a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
				        <div class="uk-accordion-content">
				            <?php the_sub_field( 'text_2' ); ?>
							
							<strong><?php dd_text( 'text_3' ); ?></strong>
							<ul class="uk-list uk-list-disc uk-list-collapse uk-margin-remove-top">
								<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
								<?php endwhile; ?>
							</ul>
							
							<p class="uk-text-right"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				        </div>
				    </li>
				    <?php endwhile; ?>
				</ul>

				<div class="uk-margin-large-top" uk-grid>
					<div class="uk-width-3-5@m">
						<?php the_sub_field( 'text_3' ); ?>
					</div>
					<div class="uk-width-expand@m uk-text-right">
						<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

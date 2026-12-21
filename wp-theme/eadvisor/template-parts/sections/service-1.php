<?php
/**
 * Section: Service 1
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-dark" id="service1">
	<div class="uk-container">

		<div  uk-grid>
			<div class="uk-width-1-2@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h1 uk-text-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="331.382" height="183.165" viewBox="0 0 331.382 183.165" data-draw style="margin-left:10px; width:225px;">
				  <defs>
				    <clipPath id="clip-path8">
				      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#acf6e4"/>
				    </clipPath>
				  </defs>
				  <g id="Group_563" data-name="Group 563" transform="translate(-794.31 -5728)">
				    <g id="Group_318" data-name="Group 318" transform="translate(794.31 5728)">
				      <g id="Group_561" data-name="Group 561">
				        <path id="Path_140_reversed" data-name="Path 140 reversed" d="M1.5,0V20.013c0,8,5.115,14.493,11.424,14.493H318.457c6.31,0,11.425,6.488,11.425,14.493v4.696c0,8-5.115,14.493-11.425,14.493H12.924c-6.31,0-11.424,6.488-11.424,14.493,0,7.914,5,14.365,11.241,14.491l137.72,2.8c6.241,.126,11.241,6.577,11.241,14.491v46.459" fill="none" stroke="#acf6e4" stroke-miterlimit="10" stroke-width="3"/>
				      </g>
				    </g>
				    <g id="Group_562" data-name="Group 562" transform="translate(978.707 5900.122) rotate(155)">
				      <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path8)">
				        <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#acf6e4" data-draw-tip/>
				      </g>
				    </g>
				  </g>
				</svg>

				<ul class="uk-text-contrast uk-width-4-5@m" uk-accordion>
				    <?php while ( have_rows( 'items' ) ) : the_row(); ?><li class="uk-open">
				        <a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
				        <div class="uk-accordion-content">
				            <?php the_sub_field( 'text_2' ); ?>
				        </div>
				    </li><?php endwhile; ?>
				    <?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li>
				        <a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
				        <div class="uk-accordion-content">
							<ul>
								<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
								<?php endwhile; ?>
							</ul>
				        </div>
				    </li><?php endwhile; ?>
				</ul>
			</div>

			<div class="uk-width-expand@m">
				<ul class="uk-text-secondary" uk-accordion>
				    <?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li class="uk-open">
				        <a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
				        <div class="uk-accordion-content">
				            <?php the_sub_field( 'text_2' ); ?>
				        </div>
				    </li><?php endwhile; ?>
				    <?php while ( have_rows( 'items_4' ) ) : the_row(); ?><li>
				        <a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
				        <div class="uk-accordion-content">
							<ol>
				            	<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
								<?php endwhile; ?>
							</ol>
				        </div>
				    </li><?php endwhile; ?>
				    <?php while ( have_rows( 'items_5' ) ) : the_row(); ?>
<li>
				        <a class="uk-accordion-title" href><?php dd_text( 'text' ); ?></a>
				        <div class="uk-accordion-content">
				            <?php the_sub_field( 'text_2' ); ?>
				        </div>
				    </li>
				    <?php endwhile; ?>
				</ul>
			</div>
		</div>

	</div>
</div>

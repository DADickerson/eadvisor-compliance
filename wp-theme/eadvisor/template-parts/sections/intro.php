<?php
/**
 * Section: Intro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-background-cover uk-position-relative" style="background-image:url('<?php dd_image( 'background_image' ); ?>');" id="intro">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-width-5-6@m">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-primary lh5" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="553.078" height="37.086" viewBox="0 0 553.078 37.086" style="width:60%; margin:-15px 0 25px;" data-draw>
					  <defs>
					    <clipPath id="clip-path1">
					      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
					    </clipPath>
					  </defs>
					  <g id="Group_535" data-name="Group 535" transform="translate(-486.578 924.353) rotate(-90)">
					    <line id="Line_107" data-name="Line 107" y2="532.922" transform="translate(901.5 486.578)" fill="none" stroke="#004f52" stroke-width="4"/>
					    <g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 924.352, 1029.028)" data-draw-tip>
					      <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path1)">
					        <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
					      </g>
					    </g>
					  </g>
					</svg>

					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-primary font13 lh5" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div class="uk-margin">
					<div class="uk-card uk-card-body default" data-reveal="<?php dd_attr( 'data_reveal' ); ?>">
						<div uk-grid>
							<div class="uk-width-expand">
								<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
								<?php the_sub_field( 'text' ); ?>
							</div>
							<div class="<?php dd_attr( 'css_class' ); ?>">
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="<?php dd_attr( 'style' ); ?>" uk-svg alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
							</div>
						</div>
					</div>
				</div>

				<?php endwhile; ?>

				<div class="uk-margin">
					<div class="uk-card uk-card-body default" data-reveal="x:0;y:60;scale:1">
						<div uk-grid>
							<div class="uk-width-expand">
								<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
								<?php the_sub_field( 'text_2' ); ?>
							</div>
							<div class="uk-width-1-3 uk-text-center">
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:115px;" uk-svg alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<?php
/**
 * Section: Section Dark 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-dark" id="goal" style="padding-bottom:0;">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="331.382" height="183.165" viewBox="0 0 331.382 183.165" data-draw style="margin-left:10px;">
				  <defs>
				    <clipPath id="clip-path3">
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
				      <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path3)">
				        <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#acf6e4" data-draw-tip/>
				      </g>
				    </g>
				  </g>
				</svg>

				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead uk-width-2-3@m" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>

			<div class="uk-width-expand@m">
				<div uk-grid>
					<div class="uk-width-1-3@m uk-text-center">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" data-reveal="x:20;y:0;scale:1" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					</div>
					<div class="uk-width-expand uk-text-left@m uk-text-center">
						<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-secondary" data-reveal="x:0;y:20;scale:1"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
						<?php if ( get_sub_field( 'text_2' ) ) : ?><p data-reveal="x:0;y:25;scale:1"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
					</div>
				</div>

				<hr style="margin:50px 0; border-width:2px;" />

				<div uk-grid>
					<div class="uk-width-1-3@m uk-text-center">
						<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" data-reveal="x:20;y:0;scale:1" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
					</div>
					<div class="uk-width-expand uk-text-left@m uk-text-center">
						<?php if ( get_sub_field( 'heading_3' ) ) : ?><h3 class="uk-text-secondary" data-reveal="x:0;y:20;scale:1"><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?>
						<?php if ( get_sub_field( 'text_3' ) ) : ?><p data-reveal="x:0;y:25;scale:1"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					</div>
				</div>

				<hr style="margin:50px 0; border-width:2px;" />

				<div uk-grid>
					<div class="uk-width-1-3@m uk-text-center">
						<?php if ( get_sub_field( 'image_3' ) ) : ?><img src="<?php dd_image( 'image_3' ); ?>" data-reveal="x:20;y:0;scale:1" alt="<?php dd_alt( 'image_3' ); ?>"><?php endif; ?>
					</div>
					<div class="uk-width-expand uk-text-left@m uk-text-center">
						<?php if ( get_sub_field( 'heading_4' ) ) : ?><h3 class="uk-text-secondary" data-reveal="x:0;y:20;scale:1"><?php dd_text( 'heading_4' ); ?></h3><?php endif; ?>
						<?php if ( get_sub_field( 'text_4' ) ) : ?><p data-reveal="x:0;y:25;scale:1"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<br /><br />


		<div class="uk-background-secondary uk-width-4-5@m uk-align-center uk-position-relative" style="padding:25px; border-radius:15px; margin-bottom:-35px;">
			<div class="uk-flex-middle uk-flex-center uk-child-width-auto@m uk-text-center" uk-grid>
				<div>
					<?php if ( get_sub_field( 'heading_5' ) ) : ?><h3 class="uk-text-primary uk-margin-remove"><?php dd_text( 'heading_5' ); ?></h3><?php endif; ?>
				</div>
				<div>
					<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
				</div>
			</div>
		</div>

	</div>
</div>

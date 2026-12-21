<?php
/**
 * Section: Section Default
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default uk-text-primary" id="complex">
	<div class="uk-container">

		<div uk-grid>
			<div class="uk-width-1-2@m">
				<div class="font30 lh5">
					<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 500;"><?php dd_text( 'text' ); ?></div>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="400" style="margin-left:-5px;" uk-scrollspy="cls: uk-animation-fade; delay: 750;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					<div class="uk-display-inline-block uk-position-relative">
						<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php dd_text( 'text_2' ); ?></div>
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="272.078" height="37.086" viewBox="0 0 272.078 37.086" style="position:absolute; bottom:-10px; right:0; width:60%;" data-draw>
						  <defs>
						    <clipPath id="clip-path1">
						      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
						    </clipPath>
						  </defs>
						  <g id="Group_533" data-name="Group 533" transform="translate(-767.578 924.352) rotate(-90)">
						    <line id="Line_107" data-name="Line 107" y2="251.922" transform="translate(901.5 767.578)" fill="none" stroke="#004f52" stroke-width="4"/>
						    <g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 924.352, 1029.028)">
						      <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path1)" data-draw-tip>
						        <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
						      </g>
						    </g>
						  </g>
						</svg>
					</div>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'text_3' ) ) : ?><p uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'text_4' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'text_5' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text_5' ); ?></p><?php endif; ?>
				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
		</div>

	</div>
</div>

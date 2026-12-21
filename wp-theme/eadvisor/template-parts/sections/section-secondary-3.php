<?php
/**
 * Section: Section Secondary 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="lance" class="uk-section uk-section-secondary uk-text-primary uk-preserve-color" style="padding-bottom:0;">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h1" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>

				<div class="trimmed-text" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
					<?php the_sub_field( 'text' ); ?>
				</div>

				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1500;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				<script>
					// Wait for the DOM to load
					document.addEventListener("DOMContentLoaded", function() {
					    // Get the "Read More" button
					    const readMoreButton = document.querySelector('.uk-button-primary');

					    // Add a click event listener to the button
					    readMoreButton.addEventListener('click', function(event) {
					        event.preventDefault(); // Prevent the default action (e.g., if the button is a link)

					        // Get the div with class 'trimmed-text'
					        const trimmedTextDiv = document.querySelector('.trimmed-text');

					        // Remove the 'trimmed-text' class
					        if (trimmedTextDiv) {
					            trimmedTextDiv.classList.remove('trimmed-text');
					        }
					    });
					});
				</script>
			</div>
			<div class="uk-width-1-2@m uk-flex-first@m">
				<div class="uk-position-relative" style="padding-left:65px;">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>

					<div class="uk-position-absolute" style="top:20%; left:0;">
						<div class="lh3"><strong><?php dd_text( 'text_2' ); ?></strong><br /><small><?php dd_text( 'text_3' ); ?></small></div>

						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="313.461" height="132.658" viewBox="0 0 313.461 132.658" style="width:200px;" data-draw>
						  <defs>
						    <clipPath id="clip-path2">
						      <rect id="Rectangle_231" data-name="Rectangle 231" width="233.461" height="131.158" fill="none"/>
						    </clipPath>
						    <clipPath id="clip-path-22">
						      <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
						    </clipPath>
						  </defs>
						  <g id="Group_84" data-name="Group 84" transform="translate(80 1.5)">
						    <g id="Group_83" data-name="Group 83" transform="translate(0 0)" clip-path="url(#clip-path2)">
						      <path id="Path_113" data-name="Path 113" d="M222.78,115.151l-210.039-.89C6.5,114.112,1.5,106.527,1.5,97.222c0-9.411,5.114-17.04,11.424-17.04H172.457c6.309,0,11.424-7.63,11.424-17.041V57.615c0-9.411-5.115-17.041-11.424-17.041H12.924c-6.31,0-11.424-7.629-11.424-17.04V0" transform="translate(0 0)" fill="none" stroke="#004f52" stroke-miterlimit="10" stroke-width="3"/>
						      <g id="Group_573" data-name="Group 573" transform="translate(-731.078 1014.387) rotate(-90)">
						        <g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 922.352, 951.028)">
						          <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path-22)">
						            <path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
						          </g>
						        </g>
						      </g>
						    </g>
						    <line id="Line_108" data-name="Line 108" x2="166" transform="translate(-78.5)" fill="none" stroke="#004f52" stroke-linecap="round" stroke-width="3"/>
						  </g>
						</svg>

					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-section uk-section-dark uk-position-relative">
	<div class="uk-container">

		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-3-5@m">
				<style>
					#rotating-word { display: inline-block; position: relative; overflow: hidden; height: 1.3em; bottom:-.3em; }

					@keyframes slide-up-out {
					    0% { transform: translateY(0); opacity: 1; }
					    100% { transform: translateY(-100%); opacity: 0; }
					}

					@keyframes slide-up-in {
					    0% { transform: translateY(100%); opacity: 0; }
					    100% {  transform: translateY(0); opacity: 1; }
					}

					.slide-up-out {  animation: slide-up-out 0.5s forwards; }
					.slide-up-in { animation: slide-up-in 0.5s forwards; }
				</style>
				<h1 class="uk-h2 uk-text-secondary"><?php dd_text( 'text' ); ?> <em id="rotating-word" class="uk-text-lowercase uk-text-contrast"><?php dd_text( 'text_2' ); ?></em></h1>
				<script>
					// Array of words to rotate
					const words = ["Solutions", "Tools", "Resources", "Products", "Consultations", "Expertise", "Updates"];
					let currentWordIndex = 0;

					// Function to change the word
					function rotateWords() {
					    // Get the rotating word element
					    const rotatingWordElement = document.getElementById('rotating-word');

					    // Add the slide-out class
					    rotatingWordElement.classList.add('slide-up-out');

					    // Wait for the slide-out animation to complete
					    setTimeout(() => {
					        // Update the word after sliding out
					        rotatingWordElement.textContent = words[currentWordIndex];
					        
					        // Move to the next word or loop back to the start
					        currentWordIndex = (currentWordIndex + 1) % words.length;

					        // Remove the slide-out class and add the slide-in class
					        rotatingWordElement.classList.remove('slide-up-out');
					        rotatingWordElement.classList.add('slide-up-in');

					        // Remove the slide-in class after animation completes to reset
					        setTimeout(() => {
					            rotatingWordElement.classList.remove('slide-up-in');
					        }, 500); // Match the animation duration
					    }, 500); // Wait for slide-out animation to complete
					}

					// Initial call to set the first word
					rotateWords();

					// Set the interval to change the word every second
					setInterval(rotateWords, 2000);
				</script>

				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<div class="uk-width-2-3@m">
					<?php if ( get_sub_field( 'text_3' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-visible@m" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				<div class="uk-hidden@m uk-height-small"></div>
			</div>
		</div>

	</div>

	<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="<?php dd_attr( 'style' ); ?>" uk-parallax="<?php dd_attr( 'uk_parallax' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
	<?php endwhile; ?>
</div>

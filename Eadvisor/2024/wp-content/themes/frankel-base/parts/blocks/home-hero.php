<!-- Hero
================================================== -->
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
					
					@media only screen and (max-width: 959px) {
						#rotating-word { display:block; }	
					}
				</style>
				<h1 class="uk-h2 uk-text-secondary"><?php echo get_field('title'); ?> <em id="rotating-word" class="uk-text-lowercase uk-text-contrast">Solutions</em></h1>
				
				<?php if ( get_field('rotating_words') ): ?>
				<script>
					// Array of words to rotate
					<?php 
					$rotating_words = get_field('rotating_words');
					$length = count($rotating_words);
					$i = 0;
					?>
					const words = [
						<?php
						for ($i = 0; $i < count($rotating_words); $i++) {
							echo '"'.$rotating_words[$i]['text'].'"';
							if ($i < count($rotating_words) - 1) {
								echo ', ';
							}
						}
						?>
					];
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
				<?php endif; ?>

				<h3 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('sub_title'); ?></h3>
				<div class="uk-width-2-3@m">
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php echo get_field('text'); ?></p>
					<?php if(get_field('button')): ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><a href="<?php echo get_field('button')['url']; ?>" class="uk-button uk-button-secondary"><?php echo get_field('button')['title']; ?></a></p><?php endif; ?>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/home-hero-element03.svg" class="uk-visible@m" />
				<div class="uk-hidden@m uk-height-small"></div>
			</div>
		</div>

	</div>

	<img src="<?php echo get_template_directory_uri(); ?>/images/home-hero-element01.svg" style="position:absolute; bottom:10px; left:-150px; width:200px;" uk-parallax="y: -10,-300;" />
	<img src="<?php echo get_template_directory_uri(); ?>/images/home-hero-element01.svg" style="position:absolute; top:-125px; left:50%; width:200px;" uk-parallax="x: 0,-100;" />
</div>
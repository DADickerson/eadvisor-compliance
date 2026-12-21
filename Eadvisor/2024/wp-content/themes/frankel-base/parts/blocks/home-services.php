<!-- Section - Dark
================================================== -->
<div class="uk-section uk-section-large uk-section-dark" id="services">
	<div class="uk-container">

		<div uk-grid>
			<div class="uk-width-1-2@m">

				<div class="uk-child-width-auto" uk-grid>
					<div><img src="<?php echo get_template_directory_uri(); ?>/images/home-icon05.svg" width="100" uk-parallax="rotate:180" /></div>
					<div><img src="<?php echo get_template_directory_uri(); ?>/images/home-icon06.svg" width="100" uk-parallax="rotate:180"  /></div>
				</div>

				<div class="uk-position-relative uk-margin">
					<h2 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('title'); ?></h2>

					<p class="uk-text-lead" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php echo get_field('sub_title'); ?></p>

					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="128.241" height="105.551" viewBox="0 0 128.241 105.551" style="position:absolute; top:30px; left:-100px; width:90px;" class="uk-visible@m" uk-parallax="target: #services; start: 0%; end: 100%; stroke: 100%;">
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
						  <g id="Group_564" data-name="Group 564" transform="translate(-833.413 989.387) rotate(-90)" uk-parallax="target: #services; opacity: 0,1; start: 80%; end: 100%;">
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

				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php echo get_field('text'); ?></p>
			</div>

			<div class="uk-width-expand@m">
				<?php if(have_rows('services')): ?>
				<ul class="uk-text-secondary" uk-accordion>
					<?php $i=1; while(have_rows('services')): the_row(); ?>
					<li <?php if($i==1): ?>class="uk-open"<?php endif; ?>>
						<a class="uk-accordion-title" href><?php echo get_sub_field('title'); ?></a>
						<div class="uk-accordion-content">
							<?php echo get_sub_field('text'); ?>

							<?php if(get_sub_field('button')): ?><p class="uk-text-right"><a href="<?php echo get_sub_field('button')['url']; ?>" class="uk-button uk-button-secondary"><?php echo get_sub_field('button')['title']; ?></a></p><?php endif; ?>
						</div>
					</li>
					<?php $i++; endwhile; ?>
				</ul>
				<?php endif; ?>
				
				<div class="uk-margin-large-top" uk-grid>
					<div class="uk-width-3-5@m">
						<p><?php echo get_field('contact')['text']; ?></p>
					</div>
					<div class="uk-width-expand@m uk-text-right">
						<?php if(get_field('contact')['button']): ?><a href="<?php echo get_field('contact')['button']['url']; ?>" class="uk-button uk-button-secondary"><?php echo get_field('contact')['button']['title']; ?></a><?php endif; ?>
					</div>
				</div>

			</div>
		</div>

	</div>
</div>
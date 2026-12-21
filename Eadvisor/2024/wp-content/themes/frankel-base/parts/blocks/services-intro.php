<!-- Intro
================================================== -->
<div class="uk-section uk-section-default uk-background-cover uk-text-primary" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/about-bg01.jpg'); padding-top:150px;" id="intro">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-width-5-6@m">
					<h2 uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500;"><?php echo get_field('title'); ?></h2>

					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="553.078" height="37.086" viewBox="0 0 553.078 37.086" style="margin:-15px 0 25px; width:60%;" uk-parallax="target: #intro; start: 0%; end: 100%; stroke: 100%;">
					  <defs>
						<clipPath id="clip-path1">
						  <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
						</clipPath>
					  </defs>
					  <g id="Group_535" data-name="Group 535" transform="translate(-486.578 924.353) rotate(-90)">
						<line id="Line_107" data-name="Line 107" y2="532.922" transform="translate(901.5 486.578)" fill="none" stroke="#004f52" stroke-width="4"/>
						<g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 924.352, 1029.028)" uk-parallax="target: #intro; opacity: 0,1; start: 80%; end: 100%;">
						  <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path1)">
							<path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
						  </g>
						</g>
					  </g>
					</svg>

					<p class="font13" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php echo get_field('sub_title'); ?></p>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<?php echo get_field('text'); ?>
			</div>
		</div>

	</div>
</div>
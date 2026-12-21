<!-- Home Body 1
================================================== -->
<div class="uk-section uk-section-large uk-section-default uk-text-primary" id="complex">
	<div class="uk-container">

		<div uk-grid>
			<div class="uk-width-1-2@m">
				<div class="font30 lh5">
					<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 500;"><?php echo get_field('title')['line_1']; ?></div>
					<img src="<?php echo get_field('title')['line_2']['url']; ?>" width="400" style="margin-left:-5px;" uk-scrollspy="cls: uk-animation-fade; delay: 750;" />
					<div class="uk-display-inline-block uk-position-relative">
						<div uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php echo get_field('title')['line_3']; ?></div>
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="272.078" height="37.086" viewBox="0 0 272.078 37.086" style="position:absolute; bottom:-10px; right:0; width:60%;" uk-parallax="target: #complex; start: 0%; end: 100%; stroke: 100%;">
						  <defs>
							<clipPath id="clip-path1">
							  <rect id="Rectangle_581" data-name="Rectangle 581" width="26.129" height="32.493" fill="#004f52"/>
							</clipPath>
						  </defs>
						  <g id="Group_533" data-name="Group 533" transform="translate(-767.578 924.352) rotate(-90)">
							<line id="Line_107" data-name="Line 107" y2="251.922" transform="translate(901.5 767.578)" fill="none" stroke="#004f52" stroke-width="4"/>
							<g id="Group_531" data-name="Group 531" transform="matrix(-0.914, 0.407, -0.407, -0.914, 924.352, 1029.028)">
							  <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-path1)" uk-parallax="target: #complex; opacity: 0,1; start: 80%; end: 100%;">
								<path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#004f52"/>
							  </g>
							</g>
						  </g>
						</svg>
					</div>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<?php echo get_field('text'); ?>
				<?php if(get_field('button')): ?>
				<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><a href="<?php echo get_field('button')['url']; ?>" class="uk-button uk-button-primary"><?php echo get_field('button')['title']; ?></a></p>
				<?php endif; ?>
			</div>
		</div>

	</div>
</div>
<!-- Section - Dark
================================================== -->
<div class="uk-section uk-section-large uk-section-dark" id="goal" style="padding-bottom:0;">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<h2 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500;"><?php echo get_field('title'); ?></h2>

				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="331.382" height="183.165" viewBox="0 0 331.382 183.165" uk-parallax="target:#goal; start: 0%; end: 75%; stroke: 100%;" style="margin-left:10px;">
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
						<path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#acf6e4" uk-parallax="target: #goal; start:80%; end: 80%; opacity:0,1"/>
					  </g>
					</g>
				  </g>
				</svg>

				<p class="uk-text-lead uk-width-2-3@m" uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php echo get_field('text'); ?></p>
			</div>
			
			<div class="uk-width-expand@m">
				<?php $i=1; $k=125; if(have_rows('steps')): while(have_rows('steps')): the_row(); ?>
				<div uk-grid>
					<div class="uk-width-1-3@m uk-text-center">
						<img src="<?php echo get_template_directory_uri(); ?>/images/about-step0<?php echo $i; ?>.svg" uk-parallax="target: #goal; x: 20,0; opacity: 0,1; start: 0%; end: <?php echo $k; ?>%;" />
					</div>
					<div class="uk-width-expand uk-text-left@m uk-text-center">
						<h3 class="uk-text-secondary" uk-parallax="target: #goal; y: 20,0; opacity: 0,1; start: 0%; end: <?php echo $k-10; ?>%;"><?php echo get_sub_field('title'); ?></h3>
						<p uk-parallax="target: #goal; y: 25,0; opacity: 0,1; start: 0; end: <?php echo $k-20; ?>%;"><?php echo get_sub_field('text'); ?></p>
					</div>
				</div>

				<?php if($i<3): ?><hr style="margin:50px 0; border-width:2px;" /><?php endif; ?>
				<?php $i++; $k=$k-25; endwhile; endif; ?>
			</div>
		</div>

		<br /><br />


		<div class="uk-background-secondary uk-width-4-5@m uk-align-center uk-position-relative" style="padding:25px; border-radius:15px; margin-bottom:-35px;">
			<div class="uk-flex-middle uk-flex-center uk-child-width-auto@m uk-text-center" uk-grid>
				<div>
					<h3 class="uk-text-primary uk-margin-remove"><?php echo get_field('banner')['text']; ?></h3>
				</div>
				<div>
					<?php if(get_field('banner')['button']): ?><a href="<?php echo get_field('banner')['button']['url']; ?>" class="uk-button uk-button-primary"><?php echo get_field('banner')['button']['title']; ?></a><?php endif; ?>
				</div>
			</div>
		</div>

	</div>
</div>
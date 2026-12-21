<!-- FAQs
================================================== -->
<div class="uk-section uk-section-large uk-section-primary" id="faq">
	<div class="uk-container">

		<h2 class="uk-width-1-3@m uk-align-center" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500;">Frequently Asked <em>Questions</em></h2>

		<div class="uk-text-center">
			<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="331.382" height="183.165" viewBox="0 0 331.382 183.165" uk-parallax="target: #faq; start:0%; end: 100%; stroke: 100%;">
			  <defs>
				<clipPath id="clip-pathfaq">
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
				  <g id="Group_528" data-name="Group 528" transform="translate(0 0)" clip-path="url(#clip-pathfaq)" uk-parallax="target: #faq; start: 50%; end: 100%; opacity: 0,1;">
					<path id="Path_234" data-name="Path 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="#acf6e4" uk-parallax="target: #faq; start:80%; end: 100%; opacity:0,1" />
				  </g>
				</g>
			  </g>
			</svg>
		</div>
		
		<br />
		
		<?php if(have_rows('faqs')): ?>
		<div class="uk-child-width-1-2@m" uk-grid>
			
			<ul class="alt" uk-accordion>
				<?php $i=1; while(have_rows('faqs')): the_row(); ?>
				<li <?php if($i==1): ?>class="uk-open"<?php endif; ?>>
					<a class="uk-accordion-title" href><?php echo get_sub_field('question'); ?></a>
					<div class="uk-accordion-content">
						<?php echo get_sub_field('answer'); ?>
					</div>
				</li>
				<?php if($i==5): echo '</ul><ul class="alt" uk-accordion>'; endif; $i++; endwhile; ?>
			</ul>
		</div>
		<?php endif; ?>

	</div>
</div>
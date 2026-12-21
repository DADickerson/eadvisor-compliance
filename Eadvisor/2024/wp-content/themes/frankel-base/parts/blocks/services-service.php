<?php
$style = get_field('style'); 
$banner_option = get_field('banner_option'); 
$num = rand();
?>
<!-- Service 1
================================================== -->
<div class="uk-section uk-section-large <?php if($style=='Dark'): echo 'uk-section-dark'; else: echo 'uk-section-default'; endif; ?>" <?php if( !empty($block['anchor']) ) { echo 'id="'.$block['anchor'].'"'; } ?> <?php if($banner_option): echo 'style="padding-bottom:0;"'; endif; ?>>
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<h2 class="uk-h1 <?php if($style == 'Dark'): echo 'uk-text-secondary'; else: echo 'uk-text-primary'; endif; ?>" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 500;"><?php echo get_field('title'); ?></h2>

				<div class="uk-flex uk-flex-middle" style="margin-top: 10px;">
					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="331.382" height="183.165" viewBox="0 0 331.382 183.165" uk-parallax="target: #<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>; start: 0%; end: 100%; stroke: 100%;" style="margin-left:10px; width:225px;">
				  		<defs>
							<clipPath id="clip-path<?php echo $num; ?>">
					  		<rect id="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>_581" data-name="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?> 581" width="26.129" height="32.493" fill="#acf6e4"/>
							</clipPath>
				  		</defs>
				  		<g id="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>_563" data-name="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?> 563" transform="translate(-794.31 -5728)">
							<g id="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>_318" data-name="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?> 318" transform="translate(794.31 5728)">
					  		<g id="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>_561" data-name="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?> 561">
								<path id="Path_140_reversed" data-name="Path 140 reversed" d="M1.5,0V20.013c0,8,5.115,14.493,11.424,14.493H318.457c6.31,0,11.425,6.488,11.425,14.493v4.696c0,8-5.115,14.493-11.425,14.493H12.924c-6.31,0-11.424,6.488-11.424,14.493,0,7.914,5,14.365,11.241,14.491l137.72,2.8c6.241,.126,11.241,6.577,11.241,14.491v46.459" fill="none" stroke="<?php if($style == 'Dark'): echo '#acf6e4'; else: echo '#004F52'; endif; ?>" stroke-miterlimit="10" stroke-width="3"/>
					  		</g>
							</g>
							<g id="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>_562" data-name="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?> 562" transform="translate(978.707 5900.122) rotate(155)">
					  		<g id="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>_528" data-name="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?> 528" transform="translate(0 0)" clip-path="url(#clip-path<?php echo $num; ?>)" uk-parallax="target: #<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>; start:50%; end: 100%; opacity:0,1">
								<path id="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?>_234" data-name="<?php if( !empty($block['anchor']) ) { echo $block['anchor']; } ?> 234" d="M26.129,32.493,15.7,21.155,0,19.308C8.754,13.519,18.356,7.2,25.777,0c-.825,10.319-.268,22.174.352,32.493" transform="translate(0 0)" fill="<?php if($style == 'Dark'): echo '#acf6e4'; else: echo '#004F52'; endif; ?>"/>
					  		</g>
							</g>
				  		</g>
					</svg>
					
					<?php if(get_field('definition')): ?>
					<div class="<?php if($style == 'Dark'): echo 'uk-text-secondary'; else: echo 'uk-text-primary'; endif; ?>" style="margin-left:5.5%; width:30%;" uk-scrollspy="cls:uk-animation-fade; delay: 1500;">
						<?php echo get_field('definition'); ?>
					</div>
					<?php endif; ?>
				</div>

				<ul class="<?php if($style == 'Dark'): echo 'uk-text-contrast'; else: echo 'uk-text-primary'; endif; ?> uk-width-4-5@m" uk-accordion>
					<?php if(get_field('description')): ?>
					<li class="uk-open">
						<a class="uk-accordion-title" href>Description</a>
						<div class="uk-accordion-content">
							<?php echo get_field('description'); ?>
						</div>
					</li>
					<?php endif; ?>
					<?php if(get_field('questions_we_can_help_answer')): ?>
					<li>
						<a class="uk-accordion-title" href>Questions We Can Help Answer</a>
						<div class="uk-accordion-content">
							<?php echo get_field('questions_we_can_help_answer'); ?>
						</div>
					</li>
					<?php endif; ?>
				</ul>
			</div>
			
			<div class="uk-width-expand@m">
				<?php if(have_rows('items')): ?>
				<ul class="<?php if($style == 'Dark'): echo 'uk-text-secondary'; else: echo 'uk-text-primary'; endif; ?>" uk-accordion>
					<?php $i=1; while(have_rows('items')): the_row(); ?>
					<li <?php if($i==1): ?>class="uk-open"<?php endif; ?>>
						<a class="uk-accordion-title" href><?php echo get_sub_field('title'); ?></a>
						<div class="uk-accordion-content">
							<?php echo get_sub_field('text'); ?>
						</div>
					</li>
					<?php $i++; endwhile; ?>
				</ul>
				<?php endif; ?>
			</div>
		</div>
		
		<?php if($banner_option): ?>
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
		<?php endif; ?>

	</div>
</div>
<!-- Hero
================================================== -->
<div class="about-hero uk-section uk-section-xlarge uk-position-relative" style="padding-bottom:25px;">
	<div class="uk-container">

		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m">
				<h1 class="uk-text-secondary" uk-scrollspy="cls: uk-animation-fade;"><?php echo get_field('title'); ?></h1>

				<h3 class="uk-text-contrast" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('sub_title'); ?></h3>
				<div class="uk-width-2-3@m uk-text-contrast">
					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php echo get_field('text'); ?></p>
					<?php if(get_field('button')): ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><a href="<?php echo get_field('button')['url']; ?>" class="uk-button uk-button-secondary"><?php echo get_field('button')['title']; ?></a></p><?php endif; ?>
				</div>
			</div>

			<div class="uk-width-expand@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/about-hero-icon01.svg" style="max-width:125%; position:relative; margin-bottom:-50px; opacity:.7" />
			</div>
		</div>

	</div>

	<img src="<?php echo get_template_directory_uri(); ?>/images/about-hero-icon02.svg" style="position:absolute; bottom:100px; right:-150px; width:300px;" uk-parallax="y: 0,-400;" />
	<img src="<?php echo get_template_directory_uri(); ?>/images/about-hero-icon02.svg" style="position:absolute; bottom:-125px; left:60%; width:250px;" uk-parallax="y: 0,-300;" />
</div>
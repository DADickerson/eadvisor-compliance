<?php get_header(); ?>

<!-- Page Title
================================================== -->
<div class="page-title uk-section uk-section-small uk-section-primary">
	<div class="uk-container-alt">
		
		<?php if ( function_exists('yoast_breadcrumb') ) { yoast_breadcrumb('<p id="breadcrumbs">','</p>'); } ?>
		
		<h1 class="uk-margin-remove">Search Results</h1>

	</div><!-- container -->
</div>


<!-- Content
================================================== -->
<div class="uk-section">
	<div class="uk-container uk-container-small">

		<h1><?php echo sprintf( __( '%s Search Results for ', 'html5blank' ), $wp_query->found_posts ); echo get_search_query(); ?></h1>
		
		<?php get_template_part('loop'); ?>
		
		<?php get_template_part('pagination'); ?>

	</div><!-- container -->
</div>

<?php get_footer(); ?>

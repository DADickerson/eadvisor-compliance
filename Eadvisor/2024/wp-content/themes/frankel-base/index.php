<?php get_header(); ?>

<!-- Page Title
================================================== -->
<?php include(TEMPLATEPATH . '/parts/page-title.php'); ?>


<!-- Content
================================================== -->
<div class="uk-section">
	<div class="uk-container uk-container-small">

		<?php get_template_part('loop'); ?>
		
		<?php get_template_part('pagination'); ?>

	</div><!-- container -->
</div>


<?php get_footer(); ?>

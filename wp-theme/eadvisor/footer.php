<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<footer class="site-footer uk-section uk-section-dark">
	<div class="uk-container">

		<div class="site-footer__grid">

			<div class="site-footer__brand">
				<a href="<?php dd_url( 'link_url' ); ?>" aria-label="eAdvisor home"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="150" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
				<?php the_sub_field( 'text' ); ?>
				<a href="<?php dd_url( 'link_url_2' ); ?>" class="site-footer__social" target="_blank" rel="noopener" aria-label="eAdvisor on LinkedIn"><span uk-icon="icon: linkedin; ratio: 1.1"></span></a>
			</div>

			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<nav class="site-footer__col" aria-label="<?php dd_attr( 'aria_label' ); ?>">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<ul>
					<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</nav>

			<?php endwhile; ?>

			<div class="site-footer__col">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<ul class="site-footer__contact">
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li><span uk-icon="icon: location; ratio: .9"></span><span><?php dd_text( 'text' ); ?></span></li><?php endwhile; ?>
					<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<li><span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
				<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary site-footer__cta"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
			</div>

		</div>

		<div class="site-footer__bottom">
			<p>&copy; <span data-year><?php dd_text( 'text_2' ); ?></span> <?php dd_text( 'text_3' ); ?>&nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
			<?php the_sub_field( 'text_4' ); ?>
		</div>

	</div>
</footer>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>

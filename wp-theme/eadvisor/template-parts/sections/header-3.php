<?php
/**
 * Section: Header 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="header uk-section-dark" id="top">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>

			<div class="uk-width-expand">
				<a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			</div>

			<div class="uk-width-auto">
				<nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
					<div class="uk-navbar-center">
						<ul class="uk-navbar-nav">
							<?php while ( have_rows( 'items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
							<?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li class="active"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
							<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
						</ul>
					</div>
				</nav>
			</div>

		</div>

	</div></div>

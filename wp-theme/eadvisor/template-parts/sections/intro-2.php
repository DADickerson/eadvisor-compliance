<?php
/**
 * Section: Intro 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-background-cover uk-position-relative" style="background-image:url('<?php dd_image( 'background_image' ); ?>');">
	<div class="uk-container">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-2-5@m uk-text-primary">
				<div class="uk-width-5-6@m">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h1" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

					<p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 750;"><?php dd_text( 'text' ); ?> 

					<?php if ( get_sub_field( 'text_2' ) ) : ?><p uk-scrollspy="cls: uk-animation-slide-left-small; delay: 1000;"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>

					<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 uk-scrollspy="cls: uk-animation-fade; delay: 1250;"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>

					<?php if ( get_sub_field( 'heading_3' ) ) : ?><h3 uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?>
					<p class="font13 lh5" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
					
					<?php if ( get_sub_field( 'heading_4' ) ) : ?><h3 uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php dd_text( 'heading_4' ); ?></h3><?php endif; ?>
					<p class="font13 lh5" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
				</div>
			</div>

			<div class="uk-width-expand@m" id="form">
				<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" id="contact-form">
<?php dd_form_fields(); ?>
					<div class="uk-grid-small" uk-grid>
						<div class="uk-width-1-2">
							<input type="text" name="first_name" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="First Name" aria-label="First Name" />
						</div>
						<div class="uk-width-1-2">
							<input type="text" name="last_name" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Last Name" aria-label="Last Name" />
						</div>
						<div class="uk-width-1-1@m">
							<input type="text" name="company" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Company Name" aria-label="Company Name" />
						</div>
						<div class="uk-width-1-2@m">
							<input type="email" name="email" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Email Address" aria-label="Email Address" />
						</div>
						<div class="uk-width-1-2@m">
							<input type="tel" name="phone" class="uk-input uk-box-shadow-medium" style="border-color:var(--primary); border-radius:10px;" placeholder="Phone Number" aria-label="Phone Number" />
						</div>
					
						<div class="uk-width-1-1 uk-margin">
							<div class="uk-grid-small uk-child-width-auto" uk-grid>
								<label>Firm Brochure Design <input class="uk-checkbox" type="checkbox" name="services[]" value="Firm Brochure Design"></label>
								<label>Brochure Supplement Design <input class="uk-checkbox" type="checkbox" name="services[]" value="Brochure Supplement Design"></label>
								<label>Manuals <input class="uk-checkbox" type="checkbox" name="services[]" value="Manuals"></label>
								<label>Agreements <input class="uk-checkbox" type="checkbox" name="services[]" value="Agreements"></label>
								<label>New Registrations <input class="uk-checkbox" type="checkbox" name="services[]" value="New Registrations"></label>
								<label>Maintenance Services <input class="uk-checkbox" type="checkbox" name="services[]" value="Maintenance Services"></label>
								<label>Self-governance Services <input class="uk-checkbox" type="checkbox" name="services[]" value="Self-governance Services"></label>
							</div>
						</div>
					
						<div class="uk-width-1-1">
							<textarea name="message" aria-label="Message" class="uk-textarea uk-box-shadow-medium" rows="8" style="border-color:var(--primary); border-radius:10px;" placeholder="Type Message Here…"></textarea>
						</div>
						<div class="uk-width-1-1 uk-text-right">
							<button type="submit" class="uk-button uk-button-primary" id="submit">Submit</button>
						</div>
					</div>
				</form>

				
				
				
				<div class="uk-alert-success" id="message" uk-alert style="display:none;">
					<a href class="uk-alert-close" uk-close></a>
					<?php the_sub_field( 'text_3' ); ?>
				</div>
				
				
			</div>
		</div>

	</div>
</div>

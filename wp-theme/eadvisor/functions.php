<?php
/**
 * eAdvisor Compliance theme.
 */

defined( 'ABSPATH' ) || exit;

/** Stylesheets and scripts, in the order the design needs them. Local files live in assets/. */
function dd_theme_files() {
	return array(
		'styles' => array(
			'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap',
			'css/uikit.min.css',
			'css/layout.css',
		),
		'head_scripts' => array(
			'js/jquery.js',
			'js/uikit.min.js',
			'js/uikit-icons.min.js',
		),
		'footer_scripts' => array(
			'js/scripts.js',
		),
	);
}

/** Extra content types, all built from the same sections as pages. */
function dd_post_types() {
	return array();
}

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/fields.php';
require get_template_directory() . '/inc/acf.php';
require get_template_directory() . '/inc/forms.php';
require get_template_directory() . '/inc/import.php';
require get_template_directory() . '/inc/meta-description.php';

<?php
	
function my_block_enqueue_editor_assets() {
	
  // Enqueue CSS file for block editor
  wp_enqueue_style( 'my-block-editor-css', get_template_directory_uri() . '/css/uikit.min.css', array(), '1.0.0', 'all' );
  wp_enqueue_style( 'my-block-editor-css2', get_template_directory_uri() . '/css/layout.css', array(), '1.0.0', 'all' );

  // Enqueue JS file for block editor
  wp_enqueue_script( 'my-block-editor-js', get_template_directory_uri() . '/js/uikit.min.js', array( 'wp-blocks', 'wp-element' ), '1.0.0', true );
  
}
add_action( 'enqueue_block_editor_assets', 'my_block_enqueue_editor_assets' );	
	
	
function my_acf_blocks_init() {

    // Check function exists.
    if( function_exists('acf_register_block_type') ) {

      // Register a home hero block.
      acf_register_block_type(array(
          'name'              => 'home-hero',
          'title'             => __('Home Hero'),
          'description'       => __('A custom hero block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-hero.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'preformatted',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
        
      // Register a home intro block.
      acf_register_block_type(array(
          'name'              => 'home-intro',
          'title'             => __('Home Intro'),
          'description'       => __('A custom intro block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-intro.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'preformatted',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
        
      // Register a home body 1 block.
      acf_register_block_type(array(
          'name'              => 'home-body-1',
          'title'             => __('Home Body 1'),
          'description'       => __('A custom content block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-body-1.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a home body 2 block.
      acf_register_block_type(array(
          'name'              => 'home-body-2',
          'title'             => __('Home Body 2'),
          'description'       => __('A custom content block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-body-2.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a home services block.
      acf_register_block_type(array(
          'name'              => 'home-services',
          'title'             => __('Home Services'),
          'description'       => __('A custom services block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-services.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a home services block.
      acf_register_block_type(array(
          'name'              => 'home-steps',
          'title'             => __('Home Steps'),
          'description'       => __('A custom steps block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-steps.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a home testimonials block.
      acf_register_block_type(array(
          'name'              => 'home-testimonials',
          'title'             => __('Home Testimonials'),
          'description'       => __('A custom testimonial block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-testimonials.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a home cta block.
      acf_register_block_type(array(
          'name'              => 'home-cta',
          'title'             => __('Home CTA'),
          'description'       => __('A custom cta block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/home-cta.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a home cta block.
      acf_register_block_type(array(
          'name'              => 'faqs',
          'title'             => __('FAQs'),
          'description'       => __('A custom faqs block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/faqs.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a about hero block.
      acf_register_block_type(array(
          'name'              => 'about-hero',
          'title'             => __('About Hero'),
          'description'       => __('A custom hero block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/about-hero.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a about intro block.
      acf_register_block_type(array(
          'name'              => 'about-intro',
          'title'             => __('About Intro'),
          'description'       => __('A custom intro block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/about-intro.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a about intro block.
      acf_register_block_type(array(
          'name'              => 'about-body',
          'title'             => __('About Body'),
          'description'       => __('A custom content block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/about-body.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a about intro block.
      acf_register_block_type(array(
          'name'              => 'about-steps',
          'title'             => __('About Steps'),
          'description'       => __('A custom steps block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/about-steps.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a services hero block.
      acf_register_block_type(array(
          'name'              => 'services-hero',
          'title'             => __('Services Hero'),
          'description'       => __('A custom hero block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/services-hero.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a services intro block.
      acf_register_block_type(array(
          'name'              => 'services-intro',
          'title'             => __('Services Intro'),
          'description'       => __('A custom intro block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/services-intro.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a services solutions block.
      acf_register_block_type(array(
          'name'              => 'services-solutions',
          'title'             => __('Services Solutions'),
          'description'       => __('A custom intro block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/services-solutions.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a service block.
      acf_register_block_type(array(
          'name'              => 'services-service',
          'title'             => __('Service'),
          'description'       => __('A custom service block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/services-service.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a contact hero block.
      acf_register_block_type(array(
          'name'              => 'contact-hero',
          'title'             => __('Contact Hero'),
          'description'       => __('A custom hero block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/contact-hero.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
      
      // Register a contact body block.
      acf_register_block_type(array(
          'name'              => 'contact-body',
          'title'             => __('Contact Body'),
          'description'       => __('A custom content block.'),
          'render_template'   => get_template_directory() . '/parts/blocks/contact-body.php',
          'category'          => 'custom-blocks',
          'icon'				=> 'formatting',
          'supports' => array( 'align' => false, 'anchor' => true, 'customClassName' => true, 'jsx' => true, 'mode' => true, 'multiple' => true, 'reusable' => true ),
      ));
        
    }
    
}
add_action('acf/init', 'my_acf_blocks_init');
<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Simple. Efficient. Personal. Compliance' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Solutions' ),
			dd_f( 'text', 'heading', 'Heading', 'eAdvisor Compliance Offering RIA Compliance Solut…' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'With 30+ years of helping investment advisors nav…' ),
			dd_f( 'link', 'link', 'Link', 'Contact Us' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'position:absolute; bottom:10px; left:-150px; width:200px;' ),
				dd_f( 'attr', 'uk_parallax', 'Uk Parallax', 'y: -10,-300;' ),
			) ),
		) ),
		'section_secondary' => array( 'label' => 'Section Secondary', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Details Can Cost You Everything' ),
			dd_f( 'text', 'text', 'Text', 'We’re here to help protect your business.' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'attr', 'data_reveal', 'Data Reveal', 'x:0;y:20;scale:1' ),
				dd_f( 'text', 'heading', 'Heading', 'Stay Informed' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'repeater', 'cards_2', 'Cards 2', array(
				dd_f( 'attr', 'data_reveal', 'Data Reveal', 'x:0;y:40;scale:1' ),
				dd_f( 'text', 'heading', 'Heading', 'Talk With a Real Person' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
		) ),
		'section_default' => array( 'label' => 'Section Default', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Turn' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text_2', 'Text 2', 'into action.' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'Need Consultation or Self-Governing Options?' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'We work directly with RIAs to help with regulator…' ),
			dd_f( 'text', 'text_5', 'Text 5', 'Our custom quote can list out the services that w…' ),
			dd_f( 'link', 'link', 'Link', 'Custom Quote' ),
		) ),
		'section_dark' => array( 'label' => 'Section Dark', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'data_spin', 'Data Spin', '1' ),
			) ),
			dd_f( 'text', 'heading', 'Heading', 'Our Services' ),
			dd_f( 'text', 'text', 'Text', 'Scalable solutions for your advisory.' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'We’ve designed our services to help RIAs at every…' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'New Advisor Registration' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
				dd_f( 'text', 'text_3', 'Text 3', 'Sample Services:' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', 'SEC and State RIA Registration' ),
				) ),
				dd_f( 'link', 'link', 'Link', 'See Full List' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'text', 'Text', 'Reporting Services' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
				dd_f( 'text', 'text_3', 'Text 3', 'Sample Services:' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', 'IARD Administration' ),
				) ),
				dd_f( 'link', 'link', 'Link', 'See Full List' ),
			) ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'link', 'link', 'Link', 'Custom Quote' ),
		) ),
		'section_secondary_2' => array( 'label' => 'Section Secondary 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Speak with eAdvisor' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Get a Custom Quote' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'image', 'image_3', 'Image 3' ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Simplify your Compliance' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'Take the First Step' ),
			dd_f( 'link', 'link', 'Link', 'Custom Quote' ),
		) ),
		'section_default_2' => array( 'label' => 'Section Default 2', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Simplify Compliance.' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Maximize Time For' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Clients.' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'Leverage eAdvisor’s deep knowledge of legalities …' ),
		) ),
		'faqs' => array( 'label' => 'Faqs', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Frequently Asked Questions' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'How long does it take to set-up Maintenance Servi…' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'textarea', 'text', 'Text', 'Will it be difficult for me to breakaway from my …' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'textarea', 'text', 'Text', 'I heard that the regulatory environment for Regis…' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'wysiwyg', 'text', 'Text' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'textarea', 'text', 'Text', 'Can you assist Registered Investment Advisor’s (R…' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_5', 'Items 5', array(
				dd_f( 'textarea', 'text', 'Text', 'As I grow, do you have additional services or res…' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
		) ),
		'section_default_3' => array( 'label' => 'Section Default 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Testimonials' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'text', 'heading', 'Heading', 'Bob' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Client for 30+ years' ),
			) ),
		) ),
		'section_default_4' => array( 'label' => 'Section Default 4', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'text', 'Text', 'If you’re ready to explore what it means to have …' ),
			dd_f( 'link', 'link', 'Link', 'Contact Us' ),
		) ),
		'hero_2' => array( 'label' => 'Hero 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', '404' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Sorry, Page Not Found!' ),
			dd_f( 'text', 'text', 'Text', 'The page you were trying to view is not available.' ),
			dd_f( 'link', 'link', 'Link', 'Return Home' ),
		) ),
		'header' => array( 'label' => 'Header', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'About' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Services' ),
			) ),
		) ),
		'hero_3' => array( 'label' => 'Hero 3', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Your PersonalCompliance Expert' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'eAdvisor Compliance, Inc.' ),
			dd_f( 'textarea', 'text', 'Text', 'Over 30 years of guiding investment advisors thro…' ),
			dd_f( 'link', 'link', 'Link', 'Contact Us' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'position:absolute; bottom:100px; right:-150px; width:300px;' ),
				dd_f( 'attr', 'uk_parallax', 'Uk Parallax', 'y: 0,-400;' ),
			) ),
		) ),
		'intro' => array( 'label' => 'Intro', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'From SEC Registration to Regulatory Issues, eAdvi…' ),
			dd_f( 'textarea', 'text', 'Text', 'We work directly with RIAs at various levels to a…' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'attr', 'data_reveal', 'Data Reveal', 'x:0;y:20;scale:1' ),
				dd_f( 'text', 'heading', 'Heading', 'Turn-Key Solutions' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-auto' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'width:125px;' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Self-Governing Tools' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'section_secondary_3' => array( 'label' => 'Section Secondary 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Behind the paperwork is a real person—ready to he…' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Learn why Lance Started eAdvisor' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Read More +' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Lance MacKenzie' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Founder and CEO' ),
		) ),
		'section_dark_2' => array( 'label' => 'Section Dark 2', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Our Goal: Make YourLife Easier' ),
			dd_f( 'text', 'text', 'Text', 'At eAdvisor, these three guiding principles defin…' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Leverage Expertise' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'eAdvisor leads with expertise, consolidating over…' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Simplify The Process' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'Our goal is to provide turn-key solutions that ta…' ),
			dd_f( 'image', 'image_3', 'Image 3' ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'Empower Advisors' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'We want to equip advisors to be able to navigate …' ),
			dd_f( 'text', 'heading_5', 'Heading 5', 'Leverage eAdvisor’s expertise for your investment…' ),
			dd_f( 'link', 'link', 'Link', 'Custom Quote' ),
		) ),
		'header_2' => array( 'label' => 'Header 2', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'About' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Contact' ),
			) ),
		) ),
		'hero_4' => array( 'label' => 'Hero 4', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'position:absolute; top:50px; left:25px;' ),
				dd_f( 'attr', 'uk_parallax', 'Uk Parallax', 'y: 0,-400;' ),
			) ),
			dd_f( 'repeater', 'images_2', 'Images 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'position:absolute; top:150px; right:-200px;' ),
				dd_f( 'attr', 'uk_parallax', 'Uk Parallax', 'y: 0,-300;' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Get a Custom Quote' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'RIA Compliance Officer' ),
			dd_f( 'textarea', 'text', 'Text', 'Whether you know where to start or not, we can he…' ),
		) ),
		'intro_2' => array( 'label' => 'Intro 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Let\'s Talk' ),
			dd_f( 'textarea', 'text', 'Text', 'Please let us know what questions you have and we…' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Let eAdvisor simplify your compliance needs.' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Headquartered in Gainesville, FL' ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Phone' ),
			dd_f( 'link', 'link', 'Link', '352-331-1100' ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'Email' ),
			dd_f( 'link', 'link_2', 'Link 2', 'info@eadvisorcompliance.com' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
		) ),
		'hero_5' => array( 'label' => 'Hero 5', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Who we are' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Comments' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Media' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'Cookies' ),
			dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
			dd_f( 'text', 'heading_5', 'Heading 5', 'Embedded content from other websites' ),
			dd_f( 'wysiwyg', 'text_5', 'Text 5' ),
			dd_f( 'text', 'heading_6', 'Heading 6', 'Who we share your data with' ),
			dd_f( 'wysiwyg', 'text_6', 'Text 6' ),
			dd_f( 'text', 'heading_7', 'Heading 7', 'How long we retain your data' ),
			dd_f( 'wysiwyg', 'text_7', 'Text 7' ),
			dd_f( 'text', 'heading_8', 'Heading 8', 'What rights you have over your data' ),
			dd_f( 'wysiwyg', 'text_8', 'Text 8' ),
			dd_f( 'text', 'heading_9', 'Heading 9', 'Where your data is sent' ),
			dd_f( 'wysiwyg', 'text_9', 'Text 9' ),
		) ),
		'header_3' => array( 'label' => 'Header 3', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'About' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Services' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'link', 'link', 'Link', 'Contact' ),
			) ),
		) ),
		'hero_6' => array( 'label' => 'Hero 6', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Our Services' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'RIA Compliance Services' ),
			dd_f( 'link', 'link', 'Link', 'Contact Us' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'uk_slider_item', 'Uk Slider Item', 'previous' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'text', 'heading', 'Heading', 'New Advisor Registration' ),
				dd_f( 'textarea', 'text', 'Text', 'Give your business the best possible start (or tr…' ),
				dd_f( 'link', 'link', 'Link', 'Jump To Section' ),
			) ),
		) ),
		'intro_3' => array( 'label' => 'Intro 3', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'What We Do' ),
			dd_f( 'textarea', 'text', 'Text', 'We Aim To Save You Timeand Money' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'eAdvisor Compliance provides full-service complia…' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'Time is valuable, and time wasted wading through …' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'Our experience working with regulatory agencies g…' ),
		) ),
		'section_secondary_4' => array( 'label' => 'Section Secondary 4', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'text', 'Text', 'Less back and forth.' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-slide-bottom-small; delay: 500;' ),
				dd_f( 'textarea', 'text', 'Text', 'Simplifying the initial start up process by prepa…' ),
			) ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Developing and maintaining proper regulatory docu…' ),
		) ),
		'service_1' => array( 'label' => 'Service 1', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'New Advisor Registration' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Description' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Questions We Can Help Answer' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'textarea', 'item', 'Item', 'What are the exam qualifications to be an Investm…' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'text', 'Text', 'IARD Access' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'text', 'Text', 'Firm Registration and Brochure' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'textarea', 'item', 'Item', 'Prepare Form ADV Parts 1A and 1B (for State Inves…' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_5', 'Items 5', array(
				dd_f( 'text', 'text', 'Text', 'Create Client Relationship Summary (Form CRS)' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
		) ),
		'service_2' => array( 'label' => 'Service 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Maintenance Services' ),
			dd_f( 'textarea', 'text', 'Text', 'Maintenance the process of preserving something a…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Description' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Questions We Can Help Answer' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'text', 'item', 'Item', 'How often should the Form ADV be reviewed and upd…' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'text', 'Text', 'IARD Administration' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'text', 'Text', 'Compliance Assistance' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
		) ),
		'service_3' => array( 'label' => 'Service 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Self-Governance Services' ),
			dd_f( 'textarea', 'text', 'Text', 'Self-governance is the ability to control oneself…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Description' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Questions We Can Help Answer' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'textarea', 'item', 'Item', 'When does an RIA firm need to register in another…' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'text', 'Text', 'Written Policies and Procedures' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'text', 'Text', 'CCO Compliance Calendar®' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
		) ),
		'services_4' => array( 'label' => 'Services 4', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Unique Scenarios' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Description' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Questions We Can Help Answer' ),
				dd_f( 'repeater', 'sub_items', 'Sub Items', array(
					dd_f( 'textarea', 'item', 'Item', 'What records will the SEC or State Regulatory Age…' ),
				) ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'text', 'Text', 'Examination Findings' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'text', 'Text', 'Administrative Actions' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_5', 'Items 5', array(
				dd_f( 'text', 'text', 'Text', 'Advisors with Hedge Funds' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'repeater', 'items_6', 'Items 6', array(
				dd_f( 'text', 'text', 'Text', 'SEC Form 13F Securities Reports' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Leverage eAdvisor’s expertise for your investment…' ),
			dd_f( 'link', 'link', 'Link', 'Custom Quote' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'About' ),
		) ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'wysiwyg', 'text', 'Text' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'attr', 'aria_label', 'Aria Label', 'Company' ),
			dd_f( 'text', 'heading', 'Heading', 'Company' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'link', 'link', 'Link', 'Home' ),
			) ),
		) ),
		dd_f( 'text', 'heading', 'Heading', 'Get in Touch' ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'text', 'text', 'Text', 'Headquartered in Gainesville, FL' ),
		) ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: receiver; ratio: .9' ),
			dd_f( 'link', 'link', 'Link', '352-331-1100' ),
		) ),
		dd_f( 'link', 'link', 'Link', 'Get a Custom Quote' ),
		dd_f( 'text', 'text_2', 'Text 2', '2026' ),
		dd_f( 'text', 'text_3', 'Text 3', 'eAdvisor Compliance, Inc. All rights reserved. |' ),
		dd_f( 'link', 'link_2', 'Link 2', 'Privacy Policy' ),
		dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
	);
}

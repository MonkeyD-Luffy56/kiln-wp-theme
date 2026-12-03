<?php
/**
 * Kiln theme bootstrap.
 *
 * Each feature lives in its own file under /inc so it is easy to read and test.
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'KILN_VERSION', '1.0.0' );
define( 'KILN_DIR', get_template_directory() );
define( 'KILN_URI', get_template_directory_uri() );

require KILN_DIR . '/inc/setup.php';          // Theme supports, menus, widgets, assets.
require KILN_DIR . '/inc/post-types.php';     // "Project" + "Enquiry" post types, "Discipline" taxonomy.
require KILN_DIR . '/inc/meta-boxes.php';     // Client / year / live URL fields on projects.
require KILN_DIR . '/inc/customizer.php';     // Accent colour, hero text, contact details.
require KILN_DIR . '/inc/contact-form.php';   // Enquiry form handler (nonce, honeypot, wp_mail).
require KILN_DIR . '/inc/template-tags.php';  // Small helpers used by templates.
require KILN_DIR . '/inc/demo-content.php';   // Sample projects on first activation.

<?php
/**
 * Theme setup: supports, menus, widget areas and assets.
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme features.
 */
function kiln_setup() {
	load_theme_textdomain( 'kiln', KILN_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 88,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'kiln-card', 800, 600, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'kiln' ),
			'footer'  => __( 'Footer menu', 'kiln' ),
		)
	);
}
add_action( 'after_setup_theme', 'kiln_setup' );

/**
 * Content width for embeds.
 */
function kiln_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'kiln_content_width', 0 );

/**
 * Footer widget area.
 */
function kiln_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'kiln' ),
			'id'            => 'footer-1',
			'description'   => __( 'Widgets shown in the footer.', 'kiln' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'kiln_widgets_init' );

/**
 * Styles and scripts.
 */
function kiln_assets() {
	wp_enqueue_style(
		'kiln-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'kiln-style', get_stylesheet_uri(), array( 'kiln-fonts' ), KILN_VERSION );

	// Customizer accent colour, printed as a CSS variable.
	$accent = sanitize_hex_color( get_theme_mod( 'kiln_accent', '#ff7457' ) );
	if ( $accent ) {
		wp_add_inline_style( 'kiln-style', ':root{--kiln-accent:' . $accent . ';}' );
	}

	wp_enqueue_script( 'kiln-nav', KILN_URI . '/assets/js/nav.js', array(), KILN_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'kiln_assets' );

/**
 * Speed up Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function kiln_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'kiln_resource_hints', 10, 2 );

/**
 * Shorter excerpts with a clean ending.
 */
add_filter( 'excerpt_length', fn() => 22 );
add_filter( 'excerpt_more', fn() => '…' );

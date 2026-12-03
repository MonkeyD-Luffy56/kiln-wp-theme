<?php
/**
 * Small helpers used by the templates.
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site title or custom logo.
 */
function kiln_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$name = get_bloginfo( 'name' );
	printf(
		'<a class="site-title" href="%1$s" rel="home">%2$s<span>.</span></a>',
		esc_url( home_url( '/' ) ),
		esc_html( $name )
	);
}

/**
 * Fallback menu when none is assigned yet.
 */
function kiln_fallback_menu() {
	echo '<ul>';
	printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'kiln' ) );
	printf( '<li><a href="%s">%s</a></li>', esc_url( get_post_type_archive_link( 'kiln_project' ) ), esc_html__( 'Work', 'kiln' ) );
	printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/#contact' ) ), esc_html__( 'Contact', 'kiln' ) );
	echo '</ul>';
}

/**
 * Disciplines of a project as tag links.
 *
 * @param int|null $post_id Post ID.
 */
function kiln_discipline_tags( $post_id = null ) {
	$terms = get_the_terms( $post_id ? $post_id : get_the_ID(), 'kiln_discipline' );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return;
	}
	echo '<div class="tags">';
	foreach ( $terms as $term ) {
		printf( '<a class="tag" href="%1$s">%2$s</a>', esc_url( get_term_link( $term ) ), esc_html( $term->name ) );
	}
	echo '</div>';
}

/**
 * First letter of the title, used as a placeholder when there's no featured image.
 *
 * @return string
 */
function kiln_initial() {
	$title = get_the_title();
	return function_exists( 'mb_substr' ) ? mb_substr( $title, 0, 1 ) : substr( $title, 0, 1 );
}

/**
 * Discipline filter bar on the Work archive.
 */
function kiln_filter_bar() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'kiln_discipline',
			'hide_empty' => true,
		)
	);
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return;
	}
	$current = is_tax( 'kiln_discipline' ) ? get_queried_object_id() : 0;

	echo '<nav class="filters" aria-label="' . esc_attr__( 'Filter projects', 'kiln' ) . '">';
	printf(
		'<a href="%1$s" class="%2$s">%3$s</a>',
		esc_url( get_post_type_archive_link( 'kiln_project' ) ),
		$current ? '' : 'is-active',
		esc_html__( 'All', 'kiln' )
	);
	foreach ( $terms as $term ) {
		printf(
			'<a href="%1$s" class="%2$s">%3$s <small>(%4$d)</small></a>',
			esc_url( get_term_link( $term ) ),
			$current === $term->term_id ? 'is-active' : '',
			esc_html( $term->name ),
			(int) $term->count
		);
	}
	echo '</nav>';
}

/**
 * WhatsApp chat link, if a number is set.
 *
 * @return string
 */
function kiln_whatsapp_url() {
	$number = ltrim( (string) kiln_mod( 'kiln_whatsapp' ), '+' );
	return $number ? 'https://wa.me/' . rawurlencode( $number ) : '';
}

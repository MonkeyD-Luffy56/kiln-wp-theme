<?php
/**
 * Customizer: Appearance → Customize → Kiln options.
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defaults used both in the Customizer and in templates.
 *
 * @param string $key Setting key.
 * @return string
 */
function kiln_default( $key ) {
	$defaults = array(
		'kiln_accent'        => '#ff7457',
		'kiln_hero_title'    => 'Websites and visuals that <em>actually</em> get noticed.',
		'kiln_hero_text'     => 'I design and build fast, good-looking sites for small businesses, student clubs and creators.',
		'kiln_hero_stamp'    => 'Open for freelance work',
		'kiln_contact_email' => get_option( 'admin_email' ),
		'kiln_whatsapp'      => '',
		'kiln_services'      => "Websites | WordPress and custom-coded sites that load fast and are easy to update.\nBranding | Logos, colour palettes and posters with a clear point of view.\nVideo edits | Reels and event videos cut to music, captioned and ready to post.",
	);
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Get a theme mod with our default.
 *
 * @param string $key Setting key.
 * @return string
 */
function kiln_mod( $key ) {
	return get_theme_mod( $key, kiln_default( $key ) );
}

/**
 * Allow only a few inline tags in the hero title (for the italic accent word).
 *
 * @param string $value Raw input.
 * @return string
 */
function kiln_sanitize_title_html( $value ) {
	return wp_kses( $value, array( 'em' => array(), 'strong' => array(), 'br' => array() ) );
}

/**
 * Register settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function kiln_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'kiln_options',
		array(
			'title'    => __( 'Kiln options', 'kiln' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'kiln_accent',
		array(
			'default'           => kiln_default( 'kiln_accent' ),
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'kiln_accent',
			array(
				'label'   => __( 'Accent colour', 'kiln' ),
				'section' => 'kiln_options',
			)
		)
	);

	$text_settings = array(
		'kiln_hero_title'    => array( __( 'Hero heading (use <em> for the coloured word)', 'kiln' ), 'textarea', 'kiln_sanitize_title_html' ),
		'kiln_hero_text'     => array( __( 'Hero text', 'kiln' ), 'textarea', 'sanitize_textarea_field' ),
		'kiln_hero_stamp'    => array( __( 'Round badge text', 'kiln' ), 'text', 'sanitize_text_field' ),
		'kiln_services'      => array( __( 'Services, one per line: Title | Description', 'kiln' ), 'textarea', 'sanitize_textarea_field' ),
		'kiln_contact_email' => array( __( 'Email that receives enquiries', 'kiln' ), 'email', 'sanitize_email' ),
		'kiln_whatsapp'      => array( __( 'WhatsApp number with country code (optional)', 'kiln' ), 'text', 'kiln_sanitize_phone' ),
	);

	foreach ( $text_settings as $id => $args ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => kiln_default( $id ),
				'sanitize_callback' => $args[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $args[0],
				'type'    => $args[1],
				'section' => 'kiln_options',
			)
		);
	}
}
add_action( 'customize_register', 'kiln_customize_register' );

/**
 * Keep digits and a leading plus only.
 *
 * @param string $value Raw phone number.
 * @return string
 */
function kiln_sanitize_phone( $value ) {
	return preg_replace( '/[^0-9+]/', '', (string) $value );
}

/**
 * Parse the services textarea into an array of [title, text].
 *
 * @return array
 */
function kiln_services() {
	$lines    = preg_split( '/\r\n|\r|\n/', (string) kiln_mod( 'kiln_services' ) );
	$services = array();
	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' === $parts[0] ) {
			continue;
		}
		$services[] = array(
			'title' => $parts[0],
			'text'  => isset( $parts[1] ) ? $parts[1] : '',
		);
	}
	return $services;
}

<?php
/**
 * "Project details" meta box: client, year, role, live URL.
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fields shown in the box. key => [label, input type].
 *
 * @return array
 */
function kiln_project_fields() {
	return array(
		'_kiln_client' => array( __( 'Client', 'kiln' ), 'text' ),
		'_kiln_year'   => array( __( 'Year', 'kiln' ), 'number' ),
		'_kiln_role'   => array( __( 'My role', 'kiln' ), 'text' ),
		'_kiln_url'    => array( __( 'Live URL', 'kiln' ), 'url' ),
	);
}

/**
 * Register the meta box and expose the fields to the REST API.
 */
function kiln_add_project_box() {
	add_meta_box( 'kiln-project-details', __( 'Project details', 'kiln' ), 'kiln_render_project_box', 'kiln_project', 'side' );
}
add_action( 'add_meta_boxes', 'kiln_add_project_box' );

/**
 * Register meta so it is sanitised consistently and readable over REST.
 */
function kiln_register_project_meta() {
	foreach ( kiln_project_fields() as $key => $field ) {
		register_post_meta(
			'kiln_project',
			$key,
			array(
				'type'              => 'number' === $field[1] ? 'integer' : 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'url' === $field[1] ? 'esc_url_raw' : ( 'number' === $field[1] ? 'absint' : 'sanitize_text_field' ),
				'auth_callback'     => fn() => current_user_can( 'edit_posts' ),
			)
		);
	}
}
add_action( 'init', 'kiln_register_project_meta' );

/**
 * Box markup.
 *
 * @param WP_Post $post Current post.
 */
function kiln_render_project_box( $post ) {
	wp_nonce_field( 'kiln_save_project', 'kiln_project_nonce' );
	foreach ( kiln_project_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s"></p>',
			esc_attr( $key ),
			esc_html( $field[0] ),
			esc_attr( $field[1] ),
			esc_attr( $value )
		);
	}
}

/**
 * Save handler: checks nonce, autosave and capability before writing.
 *
 * @param int $post_id Post ID.
 */
function kiln_save_project_box( $post_id ) {
	if ( ! isset( $_POST['kiln_project_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kiln_project_nonce'] ), 'kiln_save_project' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( kiln_project_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised below.
		if ( 'url' === $field[1] ) {
			$clean = esc_url_raw( $raw );
		} elseif ( 'number' === $field[1] ) {
			$clean = $raw === '' ? '' : absint( $raw );
		} else {
			$clean = sanitize_text_field( $raw );
		}

		if ( '' === $clean ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $clean );
		}
	}
}
add_action( 'save_post_kiln_project', 'kiln_save_project_box' );

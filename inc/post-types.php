<?php
/**
 * Custom post types and taxonomy.
 *
 * - kiln_project: public portfolio items, archive at /work/
 * - kiln_discipline: taxonomy for filtering projects (Web, Branding, Video...)
 * - kiln_enquiry: private, stores contact form submissions in the dashboard
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types and taxonomy.
 */
function kiln_register_types() {
	register_post_type(
		'kiln_project',
		array(
			'labels'       => array(
				'name'          => __( 'Projects', 'kiln' ),
				'singular_name' => __( 'Project', 'kiln' ),
				'add_new_item'  => __( 'Add new project', 'kiln' ),
				'edit_item'     => __( 'Edit project', 'kiln' ),
				'all_items'     => __( 'All projects', 'kiln' ),
			),
			'public'       => true,
			'has_archive'  => 'work',
			'rewrite'      => array( 'slug' => 'work', 'with_front' => false ),
			'menu_icon'    => 'dashicons-portfolio',
			'menu_position'=> 5,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest' => true, // Enables the block editor and the REST API.
		)
	);

	register_taxonomy(
		'kiln_discipline',
		'kiln_project',
		array(
			'labels'            => array(
				'name'          => __( 'Disciplines', 'kiln' ),
				'singular_name' => __( 'Discipline', 'kiln' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'discipline' ),
		)
	);

	register_post_type(
		'kiln_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'kiln' ),
				'singular_name' => __( 'Enquiry', 'kiln' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ), // Only the form creates them.
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'kiln_register_types' );

/**
 * Flush rewrite rules once when the theme is switched on, so /work/ works straight away.
 */
function kiln_flush_rewrites() {
	kiln_register_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'kiln_flush_rewrites' );

/**
 * Extra columns on the Enquiries screen.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function kiln_enquiry_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Name', 'kiln' ),
		'kiln_email'   => __( 'Email', 'kiln' ),
		'kiln_service' => __( 'Service', 'kiln' ),
		'kiln_budget'  => __( 'Budget', 'kiln' ),
		'date'         => __( 'Received', 'kiln' ),
	);
}
add_filter( 'manage_kiln_enquiry_posts_columns', 'kiln_enquiry_columns' );

/**
 * Fill the extra Enquiry columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function kiln_enquiry_column_content( $column, $post_id ) {
	$map = array(
		'kiln_email'   => '_kiln_email',
		'kiln_service' => '_kiln_service',
		'kiln_budget'  => '_kiln_budget',
	);
	if ( ! isset( $map[ $column ] ) ) {
		return;
	}
	$value = get_post_meta( $post_id, $map[ $column ], true );
	if ( 'kiln_email' === $column && $value ) {
		printf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( $value ), esc_html( $value ) );
		return;
	}
	echo esc_html( $value ? $value : '—' );
}
add_action( 'manage_kiln_enquiry_posts_custom_column', 'kiln_enquiry_column_content', 10, 2 );

/**
 * Show 9 projects per archive page.
 *
 * @param WP_Query $query Main query.
 */
function kiln_project_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'kiln_project' ) || $query->is_tax( 'kiln_discipline' ) ) {
		$query->set( 'posts_per_page', 9 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'kiln_project_query' );

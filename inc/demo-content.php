<?php
/**
 * Sample content on first activation, so a fresh install doesn't look empty.
 * Runs once (guarded by an option) and only if there are no projects yet.
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create a few sample projects and disciplines.
 */
function kiln_create_demo_content() {
	if ( get_option( 'kiln_demo_done' ) ) {
		return;
	}
	update_option( 'kiln_demo_done', 1 );

	$existing = get_posts(
		array(
			'post_type'      => 'kiln_project',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);
	if ( $existing ) {
		return;
	}

	kiln_register_types(); // Make sure the type exists during activation.

	$samples = array(
		array(
			'title'  => 'StudyTrack',
			'excerpt'=> 'Exam planner with progress tracking and an admin panel.',
			'body'   => 'A MERN app that helps students plan exams, track syllabus progress and see what is due next. Includes JWT login and an admin dashboard.',
			'terms'  => array( 'Web' ),
			'meta'   => array( '_kiln_client' => 'Personal project', '_kiln_year' => 2026, '_kiln_role' => 'Design + full-stack build', '_kiln_url' => 'https://studytrack-eta-six.vercel.app' ),
		),
		array(
			'title'  => 'QuickPoll',
			'excerpt'=> 'Live polls with results that update in real time.',
			'body'   => 'Create a poll, share the link and watch votes arrive live over Socket.io. One vote per person, enforced on the server.',
			'terms'  => array( 'Web' ),
			'meta'   => array( '_kiln_client' => 'Personal project', '_kiln_year' => 2026, '_kiln_role' => 'Full-stack build', '_kiln_url' => 'https://quickpoll-liart.vercel.app' ),
		),
		array(
			'title'  => 'Pride Beneath the Waves',
			'excerpt'=> 'Event poster for a college cultural fest.',
			'body'   => 'Poster design for Blithchron, built around an underwater palette and hand-set type.',
			'terms'  => array( 'Branding' ),
			'meta'   => array( '_kiln_client' => 'Blithchron, IIT Gandhinagar', '_kiln_year' => 2026, '_kiln_role' => 'Poster design' ),
		),
		array(
			'title'  => 'Fest Aftermovie',
			'excerpt'=> 'A 60-second recap reel cut to music.',
			'body'   => 'Short-form recap edit with beat-synced cuts and captions, made for Instagram Reels.',
			'terms'  => array( 'Video' ),
			'meta'   => array( '_kiln_client' => 'Student club', '_kiln_year' => 2026, '_kiln_role' => 'Edit + colour' ),
		),
	);

	foreach ( $samples as $i => $sample ) {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'kiln_project',
				'post_status'  => 'publish',
				'post_title'   => $sample['title'],
				'post_excerpt' => $sample['excerpt'],
				'post_content' => $sample['body'],
				'menu_order'   => $i,
				'meta_input'   => $sample['meta'],
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			wp_set_object_terms( $post_id, $sample['terms'], 'kiln_discipline' );
		}
	}
}
add_action( 'after_switch_theme', 'kiln_create_demo_content', 20 );

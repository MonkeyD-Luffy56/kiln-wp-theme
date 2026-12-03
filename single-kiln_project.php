<?php
/**
 * Single project page.
 *
 * @package Kiln
 */

get_header();

while ( have_posts() ) :
	the_post();

	$kiln_facts = array(
		__( 'Client', 'kiln' )  => get_post_meta( get_the_ID(), '_kiln_client', true ),
		__( 'Year', 'kiln' )    => get_post_meta( get_the_ID(), '_kiln_year', true ),
		__( 'My role', 'kiln' ) => get_post_meta( get_the_ID(), '_kiln_role', true ),
	);
	$kiln_url   = get_post_meta( get_the_ID(), '_kiln_url', true );
	?>

	<article <?php post_class(); ?>>
		<header class="wrap project-hero">
			<a class="eyebrow" href="<?php echo esc_url( get_post_type_archive_link( 'kiln_project' ) ); ?>" style="text-decoration:none">← <?php esc_html_e( 'All work', 'kiln' ); ?></a>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>

			<dl class="project-facts">
				<?php foreach ( array_filter( $kiln_facts ) as $label => $value ) : ?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
				<?php if ( $kiln_url ) : ?>
					<div><dt><?php esc_html_e( 'Live', 'kiln' ); ?></dt><dd><a href="<?php echo esc_url( $kiln_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit site ↗', 'kiln' ); ?></a></dd></div>
				<?php endif; ?>
			</dl>
			<?php kiln_discipline_tags(); ?>
		</header>

		<div class="wrap">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="featured"><?php the_post_thumbnail( 'full' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>

			<nav class="pagination" aria-label="<?php esc_attr_e( 'More projects', 'kiln' ); ?>">
				<?php previous_post_link( '%link', '← %title' ); ?>
				<?php next_post_link( '%link', '%title →' ); ?>
			</nav>
		</div>
	</article>

	<?php
endwhile;

get_footer();

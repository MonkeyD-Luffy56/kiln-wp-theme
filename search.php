<?php
/**
 * Search results.
 *
 * @package Kiln
 */

get_header();
?>
<section class="section">
	<div class="wrap">
		<span class="eyebrow"><?php esc_html_e( 'Search', 'kiln' ); ?></span>
		<h1>
			<?php
			/* translators: %s: search term. */
			printf( esc_html__( 'Results for “%s”', 'kiln' ), esc_html( get_search_query() ) );
			?>
		</h1>
		<div style="max-width:520px;margin-bottom:40px"><?php get_search_form(); ?></div>

		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No matches. Try a different word.', 'kiln' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();

<?php
/**
 * Single blog post.
 *
 * @package Kiln
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'section' ); ?>>
		<div class="wrap">
			<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></span>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="featured"><?php the_post_thumbnail( 'full' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<p><?php the_tags( '<span class="tags">', '', '</span>' ); ?></p>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();

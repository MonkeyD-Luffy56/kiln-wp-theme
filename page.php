<?php
/**
 * Regular pages (About, Pricing...).
 *
 * @package Kiln
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'section' ); ?>>
		<div class="wrap">
			<h1><?php the_title(); ?></h1>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();

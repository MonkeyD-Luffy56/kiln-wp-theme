<?php
/**
 * Post summary in lists (blog, search).
 *
 * @package Kiln
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<span class="card__meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
	<h2 style="font-size:1.7rem"><a href="<?php the_permalink(); ?>" style="text-decoration:none"><?php the_title(); ?></a></h2>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'kiln' ); ?><span class="screen-reader-text"> <?php the_title(); ?></span> →</a>
</article>

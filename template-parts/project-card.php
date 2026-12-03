<?php
/**
 * Project card used on the home page and Work archive.
 *
 * @package Kiln
 */

$kiln_client = get_post_meta( get_the_ID(), '_kiln_client', true );
$kiln_year   = get_post_meta( get_the_ID(), '_kiln_year', true );
?>
<article <?php post_class( 'card' ); ?>>
	<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'kiln-card', array( 'loading' => 'lazy', 'alt' => '' ) );
		} else {
			echo esc_html( kiln_initial() );
		}
		?>
	</a>
	<div class="card__body">
		<?php if ( $kiln_client || $kiln_year ) : ?>
			<span class="card__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $kiln_client, $kiln_year ) ) ) ); ?></span>
		<?php endif; ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( has_excerpt() ) : ?>
			<p class="card__meta" style="font-size:.95rem"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<?php kiln_discipline_tags(); ?>
	</div>
</article>

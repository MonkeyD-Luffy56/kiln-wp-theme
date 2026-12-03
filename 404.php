<?php
/**
 * Not found.
 *
 * @package Kiln
 */

get_header();
?>
<section class="section">
	<div class="wrap" style="max-width:640px">
		<span class="eyebrow">404</span>
		<h1><?php esc_html_e( 'This page got lost in the kiln.', 'kiln' ); ?></h1>
		<p><?php esc_html_e( 'The link may be old or mistyped. Try a search, or head back home.', 'kiln' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top:24px"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">← <?php esc_html_e( 'Back home', 'kiln' ); ?></a></p>
	</div>
</section>
<?php
get_footer();

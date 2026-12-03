<?php
/**
 * Search form.
 *
 * @package Kiln
 */

$kiln_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $kiln_id ); ?>"><?php esc_html_e( 'Search for:', 'kiln' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $kiln_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'kiln' ); ?>">
	<button class="btn" type="submit"><?php esc_html_e( 'Search', 'kiln' ); ?></button>
</form>

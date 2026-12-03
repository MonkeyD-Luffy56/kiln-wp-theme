<?php
/**
 * Site footer.
 *
 * @package Kiln
 */

$kiln_email = kiln_mod( 'kiln_contact_email' );
$kiln_wa    = kiln_whatsapp_url();
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<p class="footer__big">
			<?php esc_html_e( 'Got a project?', 'kiln' ); ?><br>
			<?php if ( $kiln_email ) : ?>
				<a href="mailto:<?php echo esc_attr( antispambot( $kiln_email ) ); ?>"><?php echo esc_html( antispambot( $kiln_email ) ); ?></a>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Let’s talk', 'kiln' ); ?></a>
			<?php endif; ?>
		</p>

		<?php if ( $kiln_wa ) : ?>
			<p><a class="btn btn--ghost" style="color:inherit;border-color:currentColor" href="<?php echo esc_url( $kiln_wa ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat on WhatsApp', 'kiln' ); ?></a></p>
		<?php endif; ?>

		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="widget-area"><?php dynamic_sidebar( 'footer-1' ); ?></div>
		<?php endif; ?>

		<div class="footer__bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
					'menu_class'     => 'footer-menu',
				)
			);
			?>
			<span><?php esc_html_e( 'Built with the Kiln theme', 'kiln' ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

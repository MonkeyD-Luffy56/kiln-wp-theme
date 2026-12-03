<?php
/**
 * Site header.
 *
 * @package Kiln
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'kiln' ); ?></a>

<header class="site-header">
	<div class="wrap">
		<?php kiln_brand(); ?>

		<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false"><?php esc_html_e( 'Menu', 'kiln' ); ?></button>

		<nav id="site-nav" class="main-nav" aria-label="<?php esc_attr_e( 'Primary', 'kiln' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'kiln_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="main">

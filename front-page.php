<?php
/**
 * Home page: hero, services, latest projects, enquiry form.
 * Used automatically for the site's front page.
 *
 * @package Kiln
 */

get_header();

$kiln_projects = new WP_Query(
	array(
		'post_type'           => 'kiln_project',
		'posts_per_page'      => 6,
		'orderby'             => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	)
);
?>

<section class="hero">
	<div class="wrap hero__grid">
		<div>
			<span class="eyebrow"><?php bloginfo( 'description' ); ?></span>
			<h1><?php echo wp_kses( kiln_mod( 'kiln_hero_title' ), array( 'em' => array(), 'strong' => array(), 'br' => array() ) ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( kiln_mod( 'kiln_hero_text' ) ); ?></p>
			<div class="hero__actions">
				<a class="btn" href="#contact"><?php esc_html_e( 'Start a project', 'kiln' ); ?> →</a>
				<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'kiln_project' ) ); ?>"><?php esc_html_e( 'See my work', 'kiln' ); ?></a>
			</div>
		</div>
		<?php if ( kiln_mod( 'kiln_hero_stamp' ) ) : ?>
			<div class="hero__stamp" aria-hidden="true"><?php echo esc_html( kiln_mod( 'kiln_hero_stamp' ) ); ?></div>
		<?php endif; ?>
	</div>
</section>

<?php $kiln_services = kiln_services(); ?>
<?php if ( $kiln_services ) : ?>
<section class="section section--line" id="services">
	<div class="wrap">
		<span class="eyebrow"><?php esc_html_e( 'Services', 'kiln' ); ?></span>
		<h2><?php esc_html_e( 'What I can do for you', 'kiln' ); ?></h2>
		<div class="services">
			<?php foreach ( $kiln_services as $i => $service ) : ?>
				<div class="service">
					<span class="service__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<h3><?php echo esc_html( $service['title'] ); ?></h3>
					<p><?php echo esc_html( $service['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $kiln_projects->have_posts() ) : ?>
<section class="section section--line" id="work">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Selected work', 'kiln' ); ?></span>
				<h2><?php esc_html_e( 'Recent projects', 'kiln' ); ?></h2>
			</div>
			<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'kiln_project' ) ); ?>"><?php esc_html_e( 'All projects', 'kiln' ); ?></a>
		</div>
		<div class="grid">
			<?php
			while ( $kiln_projects->have_posts() ) :
				$kiln_projects->the_post();
				get_template_part( 'template-parts/project-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
// If the front page is a static page with its own content, show it here.
if ( 'page' === get_option( 'show_on_front' ) && have_posts() ) :
	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			?>
			<section class="section section--line"><div class="wrap entry-content"><?php the_content(); ?></div></section>
			<?php
		endif;
	endwhile;
endif;
?>

<section class="section section--line" id="contact">
	<div class="wrap contact">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Contact', 'kiln' ); ?></span>
			<h2><?php esc_html_e( 'Tell me what you’re building.', 'kiln' ); ?></h2>
			<p><?php esc_html_e( 'Share a few lines about the project and your budget. I’ll reply with a plan and a quote.', 'kiln' ); ?></p>
		</div>
		<div><?php echo kiln_contact_form(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></div>
	</div>
</section>

<?php
get_footer();

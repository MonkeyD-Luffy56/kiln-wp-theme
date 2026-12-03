<?php
/**
 * Work archive (/work/) and discipline pages (/discipline/web/).
 *
 * @package Kiln
 */

get_header();
?>

<section class="section">
	<div class="wrap">
		<span class="eyebrow"><?php esc_html_e( 'Portfolio', 'kiln' ); ?></span>
		<h1>
			<?php
			if ( is_tax( 'kiln_discipline' ) ) {
				single_term_title();
			} else {
				esc_html_e( 'Work', 'kiln' );
			}
			?>
		</h1>
		<?php if ( is_tax() && term_description() ) : ?>
			<div class="entry-content"><?php echo wp_kses_post( term_description() ); ?></div>
		<?php endif; ?>

		<?php kiln_filter_bar(); ?>

		<?php if ( have_posts() ) : ?>
			<div class="grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/project-card' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '←',
					'next_text' => '→',
				)
			);
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'No projects here yet. Add one from Projects → Add new project.', 'kiln' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * 404 Not Found template.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<section class="section-bento">
		<div class="container-narrow">
			<div class="card error-404-card">
				<div class="code" aria-hidden="true">404</div>
				<h1><?php echo esc_html( freshfolio_get_option( 'error_404_heading', null ) ); ?></h1>
				<p><?php echo wp_kses_post( freshfolio_get_option( 'error_404_body', null ) ); ?></p>

				<div class="cta-actions justify-center">
					<a class="btn-blue" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-left' ); ?>
						<?php echo esc_html( freshfolio_get_option( 'error_404_primary_label', null ) ); ?>
					</a>
					<a class="btn-back" href="<?php echo esc_url( freshfolio_get_projects_url() ); ?>">
						<?php echo esc_html( freshfolio_get_option( 'error_404_secondary_label', null ) ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();

<?php
/**
 * Template Name: Projects Index
 */

defined( 'ABSPATH' ) || exit;

get_header();

$projects_query = new WP_Query( [
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => FRESHFOLIO_PROJECTS_PER_PAGE,
	'paged'          => freshfolio_get_current_page(),
] );

update_post_thumbnail_cache( $projects_query );
?>

<main id="primary" class="site-main">
	<section class="contact-hero">
		<div class="container-bento">
			<?php
			$projects_eyebrow = (string) freshfolio_get_option( 'projects_eyebrow', null );
			$projects_lead    = (string) freshfolio_get_option( 'projects_lead', null );
			?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php if ( '' !== $projects_eyebrow ) : ?>
					<span class="section-label"><?php echo esc_html( $projects_eyebrow ); ?></span>
				<?php endif; ?>
				<h1 class="headline h-hero"><?php the_title(); ?></h1>
				<?php if ( '' !== $projects_lead ) : ?>
					<p class="lead text-left"><?php echo wp_kses_post( $projects_lead ); ?></p>
				<?php elseif ( get_the_content() ) : ?>
					<div class="lead text-left"><?php the_content(); ?></div>
				<?php endif; ?>
			<?php endwhile; ?>

			<?php
			get_template_part( 'template-parts/archive/projects-filter', null, [
				'context' => freshfolio_projects_filter_context(),
			] );
			?>
		</div>
	</section>

	<section class="section-tight">
		<div class="container-bento">
			<?php if ( $projects_query->have_posts() ) : ?>
				<div class="work-grid">
					<?php
					while ( $projects_query->have_posts() ) :
						$projects_query->the_post();
						get_template_part( 'template-parts/content' );
					endwhile;
					?>
				</div>

				<?php freshfolio_render_pagination( $projects_query ); ?>
				<?php freshfolio_render_results_meta( $projects_query, _n( 'project', 'projects', $projects_query->found_posts, FRESHFOLIO_TEXTDOMAIN ) ); ?>

			<?php else : ?>
				<?php
				get_template_part( 'template-parts/content', 'none', [
					'context' => freshfolio_content_none_context(),
				] );
				?>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>
</main>

<?php
get_footer();

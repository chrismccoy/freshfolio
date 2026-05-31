<?php
/**
 * Shared archive layout used by every archive entry template.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add the shared archive layout for the current query.
 */
function freshfolio_render_archive( $hero_part = '', $noun = '' ) {
	$hero_part    = '' !== $hero_part ? (string) $hero_part : 'template-parts/archive/hero';
	$hero_context = freshfolio_resolve_archive_hero_context( $hero_part );

	get_header();
	?>

	<main id="primary" class="site-main">
		<section class="archive-hero">
			<div class="container-bento">
				<?php freshfolio_render_breadcrumbs(); ?>
				<?php get_template_part( $hero_part, null, [ 'context' => $hero_context ] ); ?>
				<?php freshfolio_render_archive_filter(); ?>
			</div>
		</section>

		<section class="section-tight">
			<div class="container-bento">
				<?php if ( have_posts() ) : ?>
					<div class="work-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content' );
						endwhile;
						?>
					</div>

					<?php
					freshfolio_render_pagination();

					$found         = (int) $GLOBALS['wp_query']->found_posts;
					$noun_resolved = is_callable( $noun )
						? (string) call_user_func( $noun, $found )
						: (string) $noun;

					freshfolio_render_results_meta( null, $noun_resolved );
					?>

				<?php else : ?>
					<?php
					get_template_part( 'template-parts/content', 'none', [
						'context' => freshfolio_content_none_context(),
					] );
					?>
				<?php endif; ?>
			</div>
		</section>
	</main>

	<?php
	get_footer();
}

/**
 * Map a hero-part slug to the matching context builder.
 */
function freshfolio_resolve_archive_hero_context( $hero_part ) {
	switch ( $hero_part ) {
		case 'template-parts/archive/hero':
			return freshfolio_archive_hero_context();
		case 'template-parts/archive/hero-category':
			return freshfolio_archive_hero_category_context();
		case 'template-parts/archive/hero-tag':
			return freshfolio_archive_hero_tag_context();
		case 'template-parts/search-hero':
			return freshfolio_search_hero_context();
	}
	return null;
}

<?php
/**
 * Single project content partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_single_project_context();

$post_id        = (int) ( $context['post_id'] ?? get_the_ID() );
$live_url       = (string) ( $context['live_url'] ?? '' );
$github_url     = (string) ( $context['github_url'] ?? '' );
$overview       = (string) ( $context['overview'] ?? '' );
$back_label     = (string) ( $context['back_label'] ?? '' );
$eyebrow        = (string) ( $context['eyebrow'] ?? '' );
$live_label     = (string) ( $context['live_label'] ?? '' );
$github_label   = (string) ( $context['github_label'] ?? '' );
$overview_label = (string) ( $context['overview_label'] ?? '' );
$overview_title = (string) ( $context['overview_title'] ?? '' );
$show_meta_row  = ! empty( $context['show_meta_row'] );
$projects_url   = (string) ( $context['projects_url'] ?? home_url( '/' ) );
?>
<article id="post-<?php echo (int) $post_id; ?>" <?php post_class(); ?>>
	<section class="hero-project">
		<div class="container-bento">
			<a href="<?php echo esc_url( $projects_url ); ?>" class="btn-back mb-6">
				<?php freshfolio_render_icon( 'fa-solid fa-arrow-left' ); ?>
				<?php echo esc_html( $back_label ); ?>
			</a>

			<div class="mt-5">
				<?php if ( '' !== $eyebrow ) : ?>
					<span class="section-label"><?php echo esc_html( $eyebrow ); ?></span>
				<?php endif; ?>
				<h1 class="headline h-hero"><?php the_title(); ?></h1>
				<?php if ( $show_meta_row ) : ?>
					<?php freshfolio_render_post_meta_row( $post_id ); ?>
				<?php endif; ?>
				<?php if ( has_excerpt() ) : ?>
					<p class="body-muted hero-excerpt">
						<?php echo esc_html( get_the_excerpt() ); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php
			get_template_part( 'template-parts/single/meta-row', null, [
				'context' => freshfolio_single_meta_row_context(),
			] );
			?>

			<?php if ( '' !== $live_url || '' !== $github_url ) : ?>
				<div class="hero-actions">
					<?php if ( '' !== $live_url ) : ?>
						<a class="btn-blue" href="<?php echo esc_url( $live_url ); ?>" target="_blank" rel="noopener">
							<?php freshfolio_render_icon( 'fa-solid fa-arrow-up-right-from-square' ); ?>
							<?php echo esc_html( $live_label ); ?>
						</a>
					<?php endif; ?>
					<?php if ( '' !== $github_url ) : ?>
						<a class="btn-dark" href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener">
							<?php freshfolio_render_icon( 'fa-brands fa-github' ); ?>
							<?php echo esc_html( $github_label ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( has_post_thumbnail() ) : ?>
		<section class="section-tight">
			<div class="container-bento">
				<div class="card-media">
					<?php freshfolio_render_post_thumbnail( 'freshfolio-hero' ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( '' !== $overview || get_the_content() ) : ?>
		<section class="section-tight">
			<div class="container-bento">
				<div class="twocol">
					<div>
						<?php if ( '' !== $overview_label ) : ?>
							<span class="section-label"><?php echo esc_html( $overview_label ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $overview_title ) : ?>
							<h2 class="headline h-section">
								<?php echo esc_html( $overview_title ); ?>
							</h2>
						<?php endif; ?>
					</div>
					<div class="prose prose-readable">
						<?php
						if ( '' !== $overview ) {
							echo wp_kses_post( wpautop( $overview ) );
						} else {
							the_content();
						}
						?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	get_template_part( 'template-parts/single/project-details', null, [
		'context' => freshfolio_single_project_details_context(),
	] );

	get_template_part( 'template-parts/single/screenshots', null, [
		'context' => freshfolio_single_screenshots_context(),
	] );

	get_template_part( 'template-parts/single/key-features', null, [
		'context' => freshfolio_single_key_features_context(),
	] );

	get_template_part( 'template-parts/single/feature-blocks', null, [
		'context' => freshfolio_single_feature_blocks_context(),
	] );

	get_template_part( 'template-parts/related-posts', null, [
		'context' => freshfolio_related_posts_context(),
	] );

	get_template_part( 'template-parts/single/prev-next', null, [
		'context' => freshfolio_single_prev_next_context(),
	] );
	?>
</article>

<?php
/**
 * Home featured-work grid partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_home_work_grid_context();
}

if ( null === $context ) {
	return;
}

$label         = (string) ( $context['label'] ?? '' );
$title         = (string) ( $context['title'] ?? '' );
$see_all_label = (string) ( $context['see_all_label'] ?? '' );
$projects_url  = (string) ( $context['projects_url'] ?? '' );
$work_posts    = isset( $context['posts'] ) && is_array( $context['posts'] ) ? $context['posts'] : [];
?>
<section id="work" class="section-bento">
	<div class="container-bento">
		<?php if ( '' !== $label ) : ?>
			<span class="section-label"><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<h2 class="headline h-section max-w-[720px]">
				<?php echo esc_html( $title ); ?>
			</h2>
		<?php endif; ?>

		<div class="work-grid mt-10">
			<?php
			global $post;
			foreach ( $work_posts as $post ) :
				setup_postdata( $post );
				get_template_part( 'template-parts/content' );
			endforeach;
			wp_reset_postdata();
			?>
		</div>

		<div class="mt-10 text-center">
			<a class="btn-blue" href="<?php echo esc_url( $projects_url ); ?>">
				<?php echo esc_html( $see_all_label ); ?>
				<?php freshfolio_render_icon( 'fa-solid fa-arrow-right' ); ?>
			</a>
		</div>
	</div>
</section>

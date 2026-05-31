<?php
/**
 * Empty-state card partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_content_none_context();

$title        = (string) ( $context['title'] ?? '' );
$hint         = (string) ( $context['hint'] ?? '' );
$browse_label = (string) ( $context['browse_label'] ?? '' );
$projects_url = (string) ( $context['projects_url'] ?? home_url( '/' ) );
?>
<div class="card empty-state">
	<h2 class="h-card mb-2"><?php echo esc_html( $title ); ?></h2>
	<p class="body-muted max-w-[480px] mx-auto"><?php echo wp_kses_post( $hint ); ?></p>
	<div class="cta-actions justify-center mt-6">
		<a class="btn-blue" href="<?php echo esc_url( $projects_url ); ?>">
			<?php echo esc_html( $browse_label ); ?>
			<?php freshfolio_render_icon( 'fa-solid fa-arrow-right' ); ?>
		</a>
	</div>
</div>

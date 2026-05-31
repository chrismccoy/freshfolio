<?php
/**
 * Category archive hero partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_archive_hero_category_context();

$eyebrow = (string) ( $context['eyebrow'] ?? '' );
$name    = (string) ( $context['name'] ?? '' );
$desc    = (string) ( $context['desc'] ?? '' );
$total   = (int) ( $context['total'] ?? 0 );
?>
<div class="archive-card">
	<div class="archive-icon">
		<?php freshfolio_render_icon( 'fa-solid fa-folder-open' ); ?>
	</div>
	<div>
		<div class="archive-meta"><?php echo esc_html( $eyebrow ); ?></div>
		<h1 class="archive-title"><?php echo esc_html( $name ); ?></h1>
		<?php if ( '' !== $desc ) : ?>
			<div class="archive-desc"><?php echo wp_kses_post( $desc ); ?></div>
		<?php endif; ?>
	</div>
	<div class="archive-count">
		<div class="num"><?php echo esc_html( number_format_i18n( $total ) ); ?></div>
		<div class="lbl"><?php echo esc_html( _n( 'Project', 'Projects', $total, FRESHFOLIO_TEXTDOMAIN ) ); ?></div>
	</div>
</div>

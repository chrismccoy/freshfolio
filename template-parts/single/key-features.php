<?php
/**
 * Single project Key Features partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_single_key_features_context();
}

if ( null === $context ) {
	return;
}

$label = (string) ( $context['label'] ?? '' );
$title = (string) ( $context['title'] ?? '' );
$cards = isset( $context['cards'] ) && is_array( $context['cards'] ) ? $context['cards'] : [];
$count = isset( $context['count'] ) ? (int) $context['count'] : count( $cards );

$grid_modifier = 'kf-3';
if ( 1 === $count ) {
	$grid_modifier = 'kf-1';
} elseif ( 2 === $count ) {
	$grid_modifier = 'kf-2';
}
?>
<section class="section-tight">
	<div class="container-bento">
		<?php if ( '' !== $label ) : ?>
			<span class="section-label"><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<h2 class="headline h-section mb-7 max-w-[720px]">
				<?php echo esc_html( $title ); ?>
			</h2>
		<?php endif; ?>

		<div class="key-features-grid <?php echo esc_attr( $grid_modifier ); ?>">
			<?php foreach ( $cards as $card ) :
				$icon_class = $card['icon'];
				$color      = $card['color'];
				$box_class  = 'icon-box sm' . ( '' !== $color ? ' ' . $color : '' );
				?>
				<article class="card-static kf-card">
					<div class="<?php echo esc_attr( $box_class ); ?>">
						<?php freshfolio_render_icon( $icon_class ); ?>
					</div>
					<?php if ( '' !== $card['title'] ) : ?>
						<h3 class="kf-title"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( '' !== $card['description'] ) : ?>
						<p class="kf-desc"><?php echo esc_html( $card['description'] ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

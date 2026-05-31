<?php
/**
 * Single project feature blocks partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_single_feature_blocks_context();
}

if ( null === $context ) {
	return;
}

$label  = (string) ( $context['label'] ?? '' );
$title  = (string) ( $context['title'] ?? '' );
$blocks = isset( $context['blocks'] ) && is_array( $context['blocks'] ) ? $context['blocks'] : [];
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

		<div class="features-2x2">
			<?php foreach ( $blocks as $block ) :
				$icon_class = $block['icon'];
				$color      = $block['color'];
				$box_class  = 'icon-box' . ( '' !== $color ? ' ' . $color : '' );
				?>
				<article class="card">
					<div class="<?php echo esc_attr( $box_class ); ?>">
						<?php freshfolio_render_icon( $icon_class ); ?>
					</div>
					<?php if ( '' !== $block['title'] ) : ?>
						<h3 class="h-card"><?php echo esc_html( $block['title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $block['features'] ) ) : ?>
						<ul class="feature-list">
							<?php foreach ( $block['features'] as $feature ) : ?>
								<li>
									<?php freshfolio_render_icon( 'fa-solid fa-check', [ 'class' => 'check' ] ); ?>
									<?php echo esc_html( $feature ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

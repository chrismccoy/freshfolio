<?php
/**
 * Single-project screenshots gallery partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_single_screenshots_context();
}

if ( null === $context ) {
	return;
}

$label       = (string) ( $context['label'] ?? '' );
$title       = (string) ( $context['title'] ?? '' );
$lightbox    = ! empty( $context['use_lightbox'] );
$screenshots = isset( $context['screenshots'] ) && is_array( $context['screenshots'] ) ? $context['screenshots'] : [];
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

		<div class="gallery-thumbs" id="freshfolio-gallery">
			<?php
			foreach ( $screenshots as $index => $shot ) :
				$shot_id  = (int) $shot['id'];
				$full_src = (string) $shot['full'];
				$caption  = (string) wp_get_attachment_caption( $shot_id );
				$alt      = trim( (string) get_post_meta( $shot_id, '_wp_attachment_image_alt', true ) );
				if ( '' === $alt ) {
					$alt = '' !== $caption ? $caption : get_the_title( $shot_id );
				}

				$thumb_inner_html  = wp_get_attachment_image(
					$shot_id,
					'freshfolio-thumb',
					false,
					[ 'alt' => esc_attr( $alt ), 'loading' => 'lazy' ]
				);
				$thumb_inner_html .= '<span class="thumb-num">' . esc_html( (string) ( $index + 1 ) ) . '</span>';
				$thumb_inner_html .= '<span class="thumb-overlay" aria-hidden="true"><span class="zoom-circle">' . freshfolio_icon( 'fa-solid fa-magnifying-glass-plus' ) . '</span></span>';

				if ( $lightbox ) :
					?>
					<button
						type="button"
						class="gallery-thumb"
						data-index="<?php echo esc_attr( (string) $index ); ?>"
						data-src="<?php echo esc_url( $full_src ); ?>"
						data-caption="<?php echo esc_attr( $caption ); ?>"
						aria-label="<?php
							/* translators: %d: screenshot number */
							echo esc_attr( sprintf( __( 'Open screenshot %d', FRESHFOLIO_TEXTDOMAIN ), $index + 1 ) );
						?>"
					><?php echo $thumb_inner_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pre-escaped above. ?></button>
				<?php else : ?>
					<a
						href="<?php echo esc_url( $full_src ); ?>"
						class="gallery-thumb"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php
							/* translators: %d: screenshot number */
							echo esc_attr( sprintf( __( 'Open screenshot %d in a new tab', FRESHFOLIO_TEXTDOMAIN ), $index + 1 ) );
						?>"
					><?php echo $thumb_inner_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pre-escaped above. ?></a>
				<?php endif;
			endforeach;
			?>
		</div>
	</div>
</section>

<?php if ( $lightbox ) : ?>
<div id="lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Screenshot lightbox', FRESHFOLIO_TEXTDOMAIN ); ?>" hidden>
	<div id="lightbox-header">
		<div class="lb-meta">
			<span id="lb-counter">1 / 1</span>
			<span id="lb-title-text"></span>
		</div>
		<div class="lb-controls">
			<a id="lb-download" class="lb-action-btn" href="#" download>
				<?php freshfolio_render_icon( 'fa-solid fa-download' ); ?>
				<span><?php esc_html_e( 'Save', FRESHFOLIO_TEXTDOMAIN ); ?></span>
			</a>
			<button id="lb-close" class="lb-close-btn" type="button" aria-label="<?php esc_attr_e( 'Close lightbox', FRESHFOLIO_TEXTDOMAIN ); ?>">
				<?php freshfolio_render_icon( 'fa-solid fa-xmark' ); ?>
			</button>
		</div>
	</div>

	<div id="lightbox-main">
		<button class="lb-arrow" id="lb-prev" type="button" aria-label="<?php esc_attr_e( 'Previous image', FRESHFOLIO_TEXTDOMAIN ); ?>">
			<?php freshfolio_render_icon( 'fa-solid fa-chevron-left' ); ?>
		</button>
		<div id="lightbox-img-wrap">
			<img id="lightbox-img" src="" alt="" />
		</div>
		<button class="lb-arrow" id="lb-next" type="button" aria-label="<?php esc_attr_e( 'Next image', FRESHFOLIO_TEXTDOMAIN ); ?>">
			<?php freshfolio_render_icon( 'fa-solid fa-chevron-right' ); ?>
		</button>
	</div>

	<p id="lightbox-caption"></p>
	<p id="lb-hint"><?php esc_html_e( '<- -> to navigate | Esc to close', FRESHFOLIO_TEXTDOMAIN ); ?></p>
	<div id="lightbox-strip"></div>
</div>
<?php endif; ?>

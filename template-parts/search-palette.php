<?php
/**
 * Command-palette overlay partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_search_palette_context();

$title       = (string) ( $context['title'] ?? '' );
$placeholder = (string) ( $context['placeholder'] ?? '' );
$hint        = (string) ( $context['hint'] ?? '' );
?>
<div class="search-palette" id="freshfolio-palette" role="dialog" aria-modal="true" aria-labelledby="freshfolio-palette-label" hidden>
	<div class="search-palette-dialog" data-palette-dialog>
		<div class="search-palette-input-row">
			<?php freshfolio_render_icon( 'fa-solid fa-magnifying-glass' ); ?>
			<label id="freshfolio-palette-label" class="screen-reader-text" for="freshfolio-palette-input">
				<?php echo esc_html( $title ); ?>
			</label>
			<input
				type="search"
				id="freshfolio-palette-input"
				name="s"
				autocomplete="off"
				placeholder="<?php echo esc_attr( $placeholder ); ?>"
				aria-controls="freshfolio-palette-results"
				aria-autocomplete="list"
			/>
			<kbd class="esc" aria-hidden="true">ESC</kbd>
		</div>

		<div
			class="search-palette-results"
			id="freshfolio-palette-results"
			role="listbox"
			aria-label="<?php esc_attr_e( 'Search results', FRESHFOLIO_TEXTDOMAIN ); ?>"
		>
			<div class="search-palette-empty" data-palette-empty>
				<?php echo esc_html( $hint ); ?>
			</div>
		</div>
	</div>
</div>

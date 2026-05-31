<?php
/**
 * Search results hero partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_search_hero_context();

$eyebrow     = (string) ( $context['eyebrow'] ?? '' );
$body        = (string) ( $context['body'] ?? '' );
$placeholder = (string) ( $context['placeholder'] ?? '' );
$query       = (string) ( $context['query'] ?? '' );
$total       = (int) ( $context['total'] ?? 0 );
?>
<div class="archive-card">
	<div class="archive-icon purple">
		<?php freshfolio_render_icon( 'fa-solid fa-magnifying-glass' ); ?>
	</div>
	<div>
		<div class="archive-meta"><?php echo esc_html( $eyebrow ); ?></div>
		<h1 class="archive-title">
			<?php
			printf(
				/* translators: %s: search query string */
				esc_html__( 'Results for %s', FRESHFOLIO_TEXTDOMAIN ),
				'<span class="query">"' . esc_html( $query ) . '"</span>'
			);
			?>
		</h1>
		<p class="archive-desc">
			<?php echo wp_kses_post( $body ); ?>
		</p>
	</div>
	<div class="archive-count purple">
		<div class="num"><?php echo esc_html( number_format_i18n( $total ) ); ?></div>
		<div class="lbl"><?php echo esc_html( _n( 'Match', 'Matches', $total, FRESHFOLIO_TEXTDOMAIN ) ); ?></div>
	</div>
</div>

<form
	class="header-search header-search-inline"
	role="search"
	method="get"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	aria-label="<?php esc_attr_e( 'Refine search', FRESHFOLIO_TEXTDOMAIN ); ?>"
>
	<?php freshfolio_render_icon( 'fa-solid fa-magnifying-glass', [ 'class' => 'header-search-icon' ] ); ?>
	<input
		type="search"
		name="s"
		value="<?php echo esc_attr( $query ); ?>"
		placeholder="<?php echo esc_attr( $placeholder ); ?>"
		aria-label="<?php esc_attr_e( 'Search the site', FRESHFOLIO_TEXTDOMAIN ); ?>"
	/>
	<button type="submit" class="btn-blue btn-search">
		<?php esc_html_e( 'Search', FRESHFOLIO_TEXTDOMAIN ); ?>
		<?php freshfolio_render_icon( 'fa-solid fa-arrow-right', [ 'class' => 'btn-search-icon' ] ); ?>
	</button>
</form>

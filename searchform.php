<?php
/**
 * Default search form template.
 */

defined( 'ABSPATH' ) || exit;
?>
<form
	class="header-search"
	role="search"
	method="get"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	aria-label="<?php esc_attr_e( 'Site search', FRESHFOLIO_TEXTDOMAIN ); ?>"
	data-palette-trigger
>
	<?php freshfolio_render_icon( 'fa-solid fa-magnifying-glass', [ 'class' => 'header-search-icon' ] ); ?>
	<input
		type="search"
		name="s"
		placeholder="<?php echo esc_attr( freshfolio_get_option( 'search_placeholder', null ) ); ?>"
		aria-label="<?php esc_attr_e( 'Search the site', FRESHFOLIO_TEXTDOMAIN ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		autocomplete="off"
	/>
	<kbd class="header-search-kbd" aria-hidden="true">
		<span>Cmd+</span><span>K</span>
	</kbd>
</form>

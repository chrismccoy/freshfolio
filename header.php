<?php
/**
 * Site top header bar.
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php freshfolio_render_skip_link(); ?>

<header class="site-header">
	<div class="site-header-bar">
		<div class="header-left">
			<span class="header-brand-icon" aria-hidden="true">
				<?php freshfolio_render_icon( 'fa-solid fa-code' ); ?>
			</span>
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					echo esc_html( get_bloginfo( 'name' ) );
				}
				?>
			</a>
		</div>

		<button
			type="button"
			class="menu-toggle order-0"
			aria-expanded="false"
			aria-controls="primary-menu-panel"
			aria-label="<?php esc_attr_e( 'Toggle navigation', FRESHFOLIO_TEXTDOMAIN ); ?>"
			data-menu-toggle
		>
			<?php freshfolio_render_icon( 'fa-solid fa-bars' ); ?>
		</button>

		<form
			class="header-search order-3"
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

		<a
			href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"
			class="header-search-toggle order-3"
			aria-label="<?php esc_attr_e( 'Open search', FRESHFOLIO_TEXTDOMAIN ); ?>"
			data-palette-trigger
		>
			<?php freshfolio_render_icon( 'fa-solid fa-magnifying-glass' ); ?>
		</a>

		<?php
		wp_nav_menu( [
			'theme_location'  => 'primary',
			'container'       => 'nav',
			'container_class' => 'order-1 mx-auto',
			'menu_id'         => 'primary-menu',
			'menu_class'      => 'flex items-center gap-2',
			'depth'           => 1,
			'fallback_cb'     => 'freshfolio_render_primary_nav_fallback',
			'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
		] );
		?>

		<a
			href="<?php echo esc_url( freshfolio_get_contact_url() ); ?>"
			class="btn-blue btn-compact order-4"
		>
			<?php echo esc_html( freshfolio_get_option( 'header_cta_label', null ) ); ?>
			<?php freshfolio_render_icon( 'fa-solid fa-arrow-right', [ 'class' => 'btn-compact-icon' ] ); ?>
		</a>
	</div>

	<div class="mobile-nav-panel" id="primary-menu-panel">
		<?php
		wp_nav_menu( [
			'theme_location' => 'primary',
			'container'      => false,
			'menu_id'        => 'primary-menu-mobile',
			'menu_class'     => 'flex flex-col gap-2',
			'depth'          => 1,
			'fallback_cb'    => 'freshfolio_render_primary_nav_mobile_fallback',
			'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
		] );
		?>
	</div>
</header>

<?php
/**
 * Site footer.
 */

defined( 'ABSPATH' ) || exit;

$freshfolio_footer_brand    = trim( (string) freshfolio_get_option( 'footer_brand', null ) );
if ( '' === $freshfolio_footer_brand ) {
	$freshfolio_footer_brand = get_bloginfo( 'name' );
}
$freshfolio_footer_desc     = wp_kses_post( (string) freshfolio_get_option( 'footer_description', null ) );
$freshfolio_footer_copy     = (string) freshfolio_get_option( 'footer_copyright', null );
$freshfolio_social_links    = freshfolio_get_social_links();
$freshfolio_has_footer_menu = has_nav_menu( 'footer' );
?>

<footer class="site-footer">
	<div class="site-footer-grid">
		<div>
			<div class="brand footer-brand">
				<?php echo esc_html( $freshfolio_footer_brand ); ?>
			</div>
			<?php if ( '' !== $freshfolio_footer_desc ) : ?>
				<p class="footer-brand-desc">
					<?php echo $freshfolio_footer_desc; // Already wp_kses_post sanitized. ?>
				</p>
			<?php endif; ?>
		</div>

		<div>
			<h5><?php echo esc_html( freshfolio_get_option( 'footer_nav_label', null ) ); ?></h5>
			<?php if ( $freshfolio_has_footer_menu ) : ?>
				<?php
				wp_nav_menu( [
					'theme_location'  => 'footer',
					'container'       => 'div',
					'container_class' => 'footer-links',
					'menu_class'      => 'footer-menu',
					'depth'           => 1,
					'fallback_cb'     => false,
				] );
				?>
			<?php else : ?>
				<div class="footer-links">
					<a href="<?php echo esc_url( freshfolio_get_skills_url() ); ?>"><?php esc_html_e( 'Skills', FRESHFOLIO_TEXTDOMAIN ); ?></a>
					<a href="<?php echo esc_url( freshfolio_get_projects_url() ); ?>"><?php esc_html_e( 'Work', FRESHFOLIO_TEXTDOMAIN ); ?></a>
					<a href="<?php echo esc_url( freshfolio_get_contact_url() ); ?>"><?php esc_html_e( 'Contact', FRESHFOLIO_TEXTDOMAIN ); ?></a>
				</div>
			<?php endif; ?>
		</div>

		<div>
			<h5><?php echo esc_html( freshfolio_get_option( 'footer_elsewhere_label', null ) ); ?></h5>
			<?php if ( ! empty( $freshfolio_social_links ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Social', FRESHFOLIO_TEXTDOMAIN ); ?>" class="footer-social">
					<?php foreach ( $freshfolio_social_links as $link ) : ?>
						<a href="<?php echo esc_url( $link['url'] ); ?>" aria-label="<?php echo esc_attr( $link['label'] ); ?>" rel="me noopener" target="_blank">
							<?php freshfolio_render_icon( $link['icon'] ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</div>

	<div class="container-bento">
		<div class="footer-bar">
			<?php
			if ( '' !== $freshfolio_footer_copy ) {
				echo esc_html( $freshfolio_footer_copy );
			} else {
				printf(
					/* translators: 1: current year, 2: site name */
					esc_html__( '(c) %1$s %2$s. All rights reserved.', FRESHFOLIO_TEXTDOMAIN ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
			}
			?>
		</div>
	</div>
</footer>

<?php
get_template_part( 'template-parts/search-palette', null, [
	'context' => freshfolio_search_palette_context(),
] );

if ( '1' === (string) freshfolio_get_option( 'scroll_top_enabled', null ) ) :
	$freshfolio_scroll_top_label  = (string) freshfolio_get_option( 'scroll_top_label', null );
	$freshfolio_scroll_top_reveal = (int) freshfolio_get_option( 'scroll_top_reveal_at', null );
	?>
	<button
		type="button"
		class="scroll-top"
		data-reveal-at="<?php echo esc_attr( (string) max( 0, $freshfolio_scroll_top_reveal ) ); ?>"
		aria-label="<?php echo esc_attr( $freshfolio_scroll_top_label ); ?>"
		aria-hidden="true"
		tabindex="-1"
	>
		<?php freshfolio_render_icon( 'fa-solid fa-arrow-up' ); ?>
	</button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>

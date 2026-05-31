<?php
/**
 * Projects filter pill-row partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_projects_filter_context();
}

if ( null === $context ) {
	return;
}

$terms           = isset( $context['terms'] ) && is_array( $context['terms'] ) ? $context['terms'] : [];
$base_url        = (string) ( $context['base_url'] ?? home_url( '/' ) );
$current_term_id = (int) ( $context['current_term_id'] ?? 0 );
?>
<div class="filter-bar" role="tablist" aria-label="<?php esc_attr_e( 'Filter projects', FRESHFOLIO_TEXTDOMAIN ); ?>">
	<a
		href="<?php echo esc_url( $base_url ); ?>"
		class="filter-pill <?php echo 0 === $current_term_id ? 'is-active' : ''; ?>"
		<?php echo 0 === $current_term_id ? 'aria-current="page"' : ''; ?>
	>
		<?php esc_html_e( 'All', FRESHFOLIO_TEXTDOMAIN ); ?>
	</a>
	<?php foreach ( $terms as $term ) :
		$is_active = ( $term->term_id === $current_term_id );
		$term_url  = get_term_link( $term );
		if ( is_wp_error( $term_url ) ) {
			continue;
		}
		?>
		<a
			href="<?php echo esc_url( $term_url ); ?>"
			class="filter-pill <?php echo $is_active ? 'is-active' : ''; ?>"
			<?php echo $is_active ? 'aria-current="page"' : ''; ?>
		>
			<?php echo esc_html( $term->name ); ?>
		</a>
	<?php endforeach; ?>
</div>

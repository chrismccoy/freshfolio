<?php
/**
 * Tag archive hero partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_archive_hero_tag_context();

$eyebrow            = (string) ( $context['eyebrow'] ?? '' );
$related_tags_label = (string) ( $context['related_tags_label'] ?? '' );
$name               = (string) ( $context['name'] ?? '' );
$desc               = (string) ( $context['desc'] ?? '' );
$total              = (int) ( $context['total'] ?? 0 );
$related_tags       = isset( $context['related_tags'] ) && is_array( $context['related_tags'] ) ? $context['related_tags'] : [];
?>
<div class="archive-card">
	<div class="archive-icon green">
		<?php freshfolio_render_icon( 'fa-solid fa-hashtag' ); ?>
	</div>
	<div>
		<div class="archive-meta"><?php echo esc_html( $eyebrow ); ?></div>
		<h1 class="archive-title is-tag"><?php echo esc_html( $name ); ?></h1>
		<?php if ( '' !== $desc ) : ?>
			<div class="archive-desc"><?php echo wp_kses_post( $desc ); ?></div>
		<?php endif; ?>
	</div>
	<div class="archive-count green">
		<div class="num"><?php echo esc_html( number_format_i18n( $total ) ); ?></div>
		<div class="lbl"><?php echo esc_html( _n( 'Tagged', 'Tagged', $total, FRESHFOLIO_TEXTDOMAIN ) ); ?></div>
	</div>
</div>

<?php if ( ! empty( $related_tags ) ) : ?>
	<div class="related-tags">
		<span class="lbl"><?php echo esc_html( $related_tags_label ); ?></span>
		<?php foreach ( $related_tags as $i => $t ) :
			$class = $i < 3 ? 'pill-blue' : 'pill-gray';
			?>
			<a href="<?php echo esc_url( get_term_link( $t ) ); ?>" class="pill <?php echo esc_attr( $class ); ?>">
				<?php echo esc_html( $t->name ); ?>
			</a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php
/**
 * Default work-grid card markup.
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card-media' ); ?>>
	<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>" class="block">
		<?php freshfolio_render_post_thumbnail_or_placeholder(); ?>
	</a>
	<div class="work-body">
		<?php freshfolio_render_card_meta_pill( get_the_ID() ); ?>
		<h3 class="h-card mt-2.5">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<p class="body-muted"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), FRESHFOLIO_CARD_EXCERPT_WORDS, '...' ) ); ?></p>
		<?php freshfolio_render_tag_row( get_the_ID() ); ?>
		<?php freshfolio_render_view_link(); ?>
	</div>
</article>

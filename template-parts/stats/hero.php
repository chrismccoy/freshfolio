<?php
/**
 * Stats page hero partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_stats_hero_context();

$eyebrow  = (string) ( $context['eyebrow'] ?? '' );
$headline = (string) ( $context['headline'] ?? '' );
$lead     = (string) ( $context['lead'] ?? '' );
?>
<section class="stats-hero">
	<div class="container-bento">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( '' !== $eyebrow ) : ?>
				<span class="live-dot"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<h1 class="headline h-hero">
				<?php
				if ( '' !== $headline ) {
					echo esc_html( $headline );
				} else {
					the_title();
				}
				?>
			</h1>
			<?php if ( '' !== $lead ) : ?>
				<p class="lead"><?php echo wp_kses_post( $lead ); ?></p>
			<?php elseif ( get_the_content() ) : ?>
				<div class="lead"><?php the_content(); ?></div>
			<?php endif; ?>
		<?php endwhile; ?>
	</div>
</section>

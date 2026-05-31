<?php
/**
 * Services page hero partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_services_hero_context();

$eyebrow  = (string) ( $context['eyebrow'] ?? '' );
$headline = (string) ( $context['headline'] ?? '' );
$lead     = (string) ( $context['lead'] ?? '' );
?>
<section class="svc-hero">
	<div class="container-bento">
		<div class="svc-hero-inner">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php if ( '' !== $eyebrow ) : ?>
					<p class="section-label svc-hero-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $headline ) : ?>
					<h1 class="svc-hero-headline"><?php echo wp_kses_post( $headline ); ?></h1>
				<?php else : ?>
					<h1 class="svc-hero-headline"><?php the_title(); ?></h1>
				<?php endif; ?>

				<?php if ( '' !== $lead ) : ?>
					<p class="svc-hero-lead"><?php echo wp_kses_post( $lead ); ?></p>
				<?php elseif ( get_the_content() ) : ?>
					<div class="svc-hero-lead"><?php the_content(); ?></div>
				<?php endif; ?>
			<?php endwhile; ?>
		</div>
	</div>
</section>

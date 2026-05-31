<?php
/**
 * Home hero partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_home_hero_context();

$label    = (string) ( $context['label'] ?? '' );
$headline = (string) ( $context['headline'] ?? '' );
$lead     = (string) ( $context['lead'] ?? '' );
?>
<section class="hero">
	<div class="container-bento">
		<?php if ( '' !== $label ) : ?>
			<span class="section-label"><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $headline ) : ?>
			<h1 class="headline h-hero"><?php echo esc_html( $headline ); ?></h1>
		<?php endif; ?>
		<?php if ( '' !== $lead ) : ?>
			<p class="lead"><?php echo wp_kses_post( $lead ); ?></p>
		<?php endif; ?>
	</div>
</section>

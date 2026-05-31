<?php
/**
 * Template Name: Skills
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<section class="contact-hero">
		<div class="container-bento">
			<?php
			$skills_eyebrow = (string) freshfolio_get_option( 'skills_page_eyebrow', null );
			$skills_lead    = (string) freshfolio_get_option( 'skills_page_lead', null );
			?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php if ( '' !== $skills_eyebrow ) : ?>
					<span class="section-label"><?php echo esc_html( $skills_eyebrow ); ?></span>
				<?php endif; ?>
				<h1 class="headline h-hero"><?php the_title(); ?></h1>
				<?php if ( '' !== $skills_lead ) : ?>
					<p class="lead text-left"><?php echo wp_kses_post( $skills_lead ); ?></p>
				<?php elseif ( get_the_content() ) : ?>
					<div class="lead text-left"><?php the_content(); ?></div>
				<?php endif; ?>
			<?php endwhile; ?>
		</div>
	</section>

	<?php
	get_template_part( 'template-parts/home/skills', null, [
		'context' => freshfolio_skills_section_context(),
	] );

	get_template_part( 'template-parts/home/cta', null, [
		'context' => freshfolio_home_cta_context(),
	] );
	?>
</main>

<?php
get_footer();

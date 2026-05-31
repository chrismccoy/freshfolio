<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

$style = 'wizard' === (string) freshfolio_get_option( 'contact_form_style', null )
	? 'wizard'
	: 'classic';

get_header();
?>

<main id="primary" class="site-main">

<?php if ( 'wizard' === $style ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
	endwhile;

	get_template_part( 'template-parts/contact/wizard-hero', null, [
		'context' => freshfolio_contact_wizard_hero_context(),
	] );

	$wizard_layout = (string) freshfolio_get_option( 'contact_wizard_layout', null );
	$layout_class  = 'full' === $wizard_layout
		? 'contact-layout contact-layout--wizard contact-layout--wizard-full'
		: 'contact-layout contact-layout--wizard';
	?>
	<section class="contact-body">
		<div class="container-bento">
			<div class="<?php echo esc_attr( $layout_class ); ?>">
				<div class="wizard-main">
					<?php
					get_template_part( 'template-parts/contact/form-wizard', null, [
						'context' => freshfolio_contact_form_context(),
					] );
					?>
				</div>
				<?php if ( 'full' !== $wizard_layout ) : ?>
					<?php
					get_template_part( 'template-parts/contact/wizard-sidebar', null, [
						'context' => freshfolio_contact_wizard_sidebar_context(),
					] );
					?>
				<?php endif; ?>
			</div>
		</div>
	</section>

<?php else : ?>
	<section class="contact-hero">
		<div class="container-narrow">
			<?php
			$availability = (string) freshfolio_get_option( 'contact_availability', null );
			if ( '' !== $availability ) :
				?>
				<div class="availability">
					<span class="dot" aria-hidden="true"></span>
					<?php echo esc_html( $availability ); ?>
				</div>
			<?php endif; ?>

			<?php while ( have_posts() ) : the_post(); ?>
				<h1 class="headline h-hero"><?php the_title(); ?></h1>
				<?php if ( get_the_content() ) : ?>
					<div class="lead"><?php the_content(); ?></div>
				<?php endif; ?>
			<?php endwhile; ?>
		</div>
	</section>

	<?php
	$contact_layout = (string) freshfolio_get_option( 'contact_layout', null );
	$layout_class   = 'full' === $contact_layout ? 'contact-layout contact-layout--full' : 'contact-layout contact-layout--sidebar';
	?>
	<section class="contact-body">
		<div class="container-bento">
			<div class="<?php echo esc_attr( $layout_class ); ?>">
				<?php
				get_template_part( 'template-parts/contact/form', null, [
					'context' => freshfolio_contact_form_context(),
				] );
				?>
				<?php if ( 'sidebar' === $contact_layout ) : ?>
					<?php
					get_template_part( 'template-parts/contact/info-stack', null, [
						'context' => freshfolio_contact_info_stack_context(),
					] );
					?>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

	<?php if ( '1' === (string) freshfolio_get_option( 'faq_enabled', null ) ) : ?>
		<?php if ( 'wizard' === $style ) : ?>
			<div class="wizard-faq-wrap">
				<?php
				get_template_part( 'template-parts/contact/faq', null, [
					'context' => freshfolio_contact_faq_context(),
				] );
				?>
			</div>
		<?php else : ?>
			<?php
			get_template_part( 'template-parts/contact/faq', null, [
				'context' => freshfolio_contact_faq_context(),
			] );
			?>
		<?php endif; ?>
	<?php endif; ?>
</main>

<?php
get_footer();

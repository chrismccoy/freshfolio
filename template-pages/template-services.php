<?php
/**
 * Template Name: Services
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	get_template_part( 'template-parts/services/hero', null, [
		'context' => freshfolio_services_hero_context(),
	] );

	get_template_part( 'template-parts/services/cards', null, [
		'context' => freshfolio_services_cards_context(),
	] );

	get_template_part( 'template-parts/services/process', null, [
		'context' => freshfolio_services_process_context(),
	] );

	get_template_part( 'template-parts/home/cta', null, [
		'context' => freshfolio_home_cta_context(),
	] );
	?>
</main>

<?php
get_footer();

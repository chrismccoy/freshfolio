<?php
/**
 * Template Name: Stats
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	get_template_part( 'template-parts/stats/hero', null, [
		'context' => freshfolio_stats_hero_context(),
	] );

	get_template_part( 'template-parts/stats/bento', null, [
		'context' => freshfolio_stats_bento_context(),
	] );

	get_template_part( 'template-parts/home/cta', null, [
		'context' => freshfolio_home_cta_context(),
	] );
	?>
</main>

<?php
get_footer();

<?php
/**
 * Homepage template.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	get_template_part( 'template-parts/home/hero', null, [
		'context' => freshfolio_home_hero_context(),
	] );

	get_template_part( 'template-parts/home/skills', null, [
		'context' => freshfolio_skills_section_context(),
	] );

	get_template_part( 'template-parts/home/work-grid', null, [
		'context' => freshfolio_home_work_grid_context(),
	] );

	get_template_part( 'template-parts/home/cta', null, [
		'context' => freshfolio_home_cta_context(),
	] );
	?>
</main>

<?php
get_footer();

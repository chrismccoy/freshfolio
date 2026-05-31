<?php
/**
 * Single project / post template.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content', 'single', [
			'context' => freshfolio_single_project_context(),
		] );
	endwhile;
	?>
</main>

<?php
get_footer();

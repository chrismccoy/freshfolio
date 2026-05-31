<?php
/**
 * Standard page template.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<section class="section-bento">
		<div class="container-narrow">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'page' );
			endwhile;
			?>
		</div>
	</section>
</main>

<?php
get_footer();

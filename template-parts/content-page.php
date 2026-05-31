<?php
/**
 * Default page content partial.
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<header class="mb-6">
		<h1 class="headline page-headline"><?php the_title(); ?></h1>
	</header>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages( [
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', FRESHFOLIO_TEXTDOMAIN ),
			'after'  => '</div>',
		] );
		?>
	</div>
</article>

<?php
/**
 * Generic page template (Privacy Policy, legal pages, etc.).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'section' ); ?>>
		<div class="container container--narrow">
			<header class="page-header">
				<?php the_title( '<h1 class="page-header__title">', '</h1>' ); ?>
			</header>

			<div class="entry-content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'devstudio' ) . '">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();

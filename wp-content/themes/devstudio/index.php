<?php
/**
 * Final fallback template (required by WordPress).
 *
 * Used only when no more specific template matches.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section" aria-labelledby="index-title">
	<div class="container">
		<header class="section-heading">
			<h1 id="index-title" class="section-heading__title">
				<?php
				if ( is_search() ) {
					/* translators: %s: search query. */
					printf( esc_html__( 'Search results for “%s”', 'devstudio' ), esc_html( get_search_query() ) );
				} else {
					esc_html_e( 'Latest content', 'devstudio' );
				}
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/blog-card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'devstudio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

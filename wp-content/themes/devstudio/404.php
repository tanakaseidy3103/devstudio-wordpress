<?php
/**
 * 404 — page not found.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section error-404" aria-labelledby="error-title">
	<div class="container container--narrow">
		<p class="section-heading__eyebrow">404</p>
		<h1 id="error-title" class="section-heading__title"><?php esc_html_e( 'This page could not be found.', 'devstudio' ); ?></h1>
		<p class="section-heading__lead"><?php esc_html_e( 'The link may be broken or the page may have been moved. Try searching or go back to the homepage.', 'devstudio' ); ?></p>

		<?php get_search_form(); ?>

		<p>
			<a class="button button--primary button--large" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to home', 'devstudio' ); ?>
			</a>
		</p>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * 404 — page not found: message, site search and links to the main pages.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_links = array(
	home_url( '/' )                 => __( 'Home', 'devstudio' ),
	devstudio_get_portfolio_url()   => __( 'Portfolio', 'devstudio' ),
	home_url( '/services/' )        => __( 'Services', 'devstudio' ),
	home_url( '/blog/' )            => __( 'Blog', 'devstudio' ),
	home_url( '/contact/' )         => __( 'Contact', 'devstudio' ),
);
?>

<section class="section error-404" aria-labelledby="error-title">
	<div class="container error-404__inner">
		<p class="error-404__code text-gradient" aria-hidden="true">404</p>
		<h1 id="error-title" class="error-404__title"><?php esc_html_e( 'This page could not be found.', 'devstudio' ); ?></h1>
		<p class="error-404__text"><?php esc_html_e( 'The link may be broken or the page may have been moved. Try searching or go back to the homepage.', 'devstudio' ); ?></p>

		<form class="search-box" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="error-search"><?php esc_html_e( 'Search this site', 'devstudio' ); ?></label>
			<input id="error-search" class="search-box__input" type="search" name="s" placeholder="<?php esc_attr_e( 'Search articles and projects', 'devstudio' ); ?>">
			<button class="button button--secondary button--medium" type="submit"><?php esc_html_e( 'Search', 'devstudio' ); ?></button>
		</form>

		<nav class="error-404__links" aria-label="<?php esc_attr_e( 'Main pages', 'devstudio' ); ?>">
			<ul>
				<?php foreach ( $devstudio_links as $devstudio_url => $devstudio_label ) : ?>
					<li><a class="text-link" href="<?php echo esc_url( $devstudio_url ); ?>"><?php echo esc_html( $devstudio_label ); ?><?php devstudio_the_icon( 'arrow-right' ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<a class="button button--primary button--large" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'Back to home', 'devstudio' ); ?>
		</a>
	</div>
</section>

<?php
get_footer();

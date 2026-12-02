<?php
/**
 * Site footer: brand, site map, services, links and legal line.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

// Public contact address, never the private admin e-mail (see page-contact.php).
$devstudio_email = sanitize_email( apply_filters( 'devstudio_contact_email', '' ) );
?>
</main><!-- #main -->

<footer class="site-footer">
	<div class="container site-footer__inner">

		<div class="site-footer__brand site-branding">
			<?php get_template_part( 'template-parts/components/site-logo' ); ?>
			<p class="site-footer__description">
				<?php esc_html_e( 'A digital studio crafting websites, WordPress platforms and AI-powered solutions for ambitious teams.', 'devstudio' ); ?>
			</p>
			<?php if ( $devstudio_email ) : ?>
				<a class="site-footer__email" href="<?php echo esc_url( 'mailto:' . antispambot( $devstudio_email ) ); ?>">
					<?php devstudio_the_icon( 'mail' ); ?>
					<?php echo esc_html( antispambot( $devstudio_email ) ); ?>
				</a>
			<?php endif; ?>
		</div>

		<nav class="site-footer__column" aria-labelledby="footer-sitemap-title">
			<h2 id="footer-sitemap-title" class="site-footer__title"><?php esc_html_e( 'Site map', 'devstudio' ); ?></h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'site-footer__list',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				devstudio_primary_menu_fallback();
			}
			?>
		</nav>

		<nav class="site-footer__column" aria-labelledby="footer-services-title">
			<h2 id="footer-services-title" class="site-footer__title"><?php esc_html_e( 'Services', 'devstudio' ); ?></h2>
			<ul class="site-footer__list">
				<?php foreach ( devstudio_get_services() as $devstudio_service ) : ?>
					<li><a href="<?php echo esc_url( devstudio_get_service_url( $devstudio_service['slug'] ) ); ?>"><?php echo esc_html( $devstudio_service['title'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="site-footer__column">
			<h2 class="site-footer__title"><?php esc_html_e( 'About this site', 'devstudio' ); ?></h2>
			<ul class="site-footer__list">
				<li>
					<a href="https://github.com/tanakaseidy3103/devstudio-wordpress" target="_blank" rel="noopener noreferrer">
						<?php devstudio_the_icon( 'github' ); ?>
						<?php esc_html_e( 'Source code on GitHub', 'devstudio' ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'devstudio' ); ?></span>
					</a>
				</li>
				<?php if ( get_privacy_policy_url() ) : ?>
					<li><?php the_privacy_policy_link(); ?></li>
				<?php endif; ?>
			</ul>
		</div>

	</div>

	<div class="container site-footer__bottom">
		<p>
			<?php
			printf(
				/* translators: 1: year, 2: site name. */
				esc_html__( '© %1$s %2$s. Portfolio project — clients, projects and testimonials are fictional.', 'devstudio' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

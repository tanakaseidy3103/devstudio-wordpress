<?php
/**
 * Site footer.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;
?>
</main><!-- #main -->

<footer class="site-footer">
	<div class="container site-footer__inner">

		<div class="site-footer__brand">
			<p class="site-footer__name"><?php bloginfo( 'name' ); ?></p>
			<p class="site-footer__description">
				<?php esc_html_e( 'A digital studio crafting websites, WordPress platforms and AI-powered solutions for ambitious teams.', 'devstudio' ); ?>
			</p>
		</div>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'devstudio' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'site-footer__list',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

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
		<?php if ( get_privacy_policy_url() ) : ?>
			<?php the_privacy_policy_link(); ?>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

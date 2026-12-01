<?php
/**
 * Section: Home introduction (first screen of the front page).
 *
 * Placeholder structure — final visual comes from the approved Figma design.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section home-introduction" aria-labelledby="home-introduction-title">
	<div class="container home-introduction__inner">
		<div class="home-introduction__content">
			<p class="badge badge--accent"><?php esc_html_e( 'Web · AI · Digital', 'devstudio' ); ?></p>

			<h1 id="home-introduction-title" class="home-introduction__title">
				<?php esc_html_e( 'Building Digital Experiences That', 'devstudio' ); ?>
				<span class="text-gradient"><?php esc_html_e( 'Move Businesses Forward.', 'devstudio' ); ?></span>
			</h1>

			<p class="home-introduction__lead">
				<?php esc_html_e( 'We combine web development, intelligent technology and creative thinking to build digital solutions that make a difference.', 'devstudio' ); ?>
			</p>

			<div class="home-introduction__actions">
				<a class="button button--primary button--large" href="<?php echo esc_url( home_url( '/projects/' ) ); ?>">
					<?php esc_html_e( 'Explore Our Work', 'devstudio' ); ?>
					<?php devstudio_the_icon( 'arrow-right' ); ?>
				</a>
				<a class="button button--secondary button--large" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php esc_html_e( 'Let’s Talk', 'devstudio' ); ?>
				</a>
			</div>
		</div>

		<div class="home-introduction__visual" aria-hidden="true">
			<span class="media-placeholder media-placeholder--wide"></span>
		</div>
	</div>
</section>

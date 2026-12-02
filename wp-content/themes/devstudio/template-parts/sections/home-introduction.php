<?php
/**
 * Section: Home introduction (first screen of the front page).
 *
 * The title is a single translatable string; translators place the
 * highlighted phrase with <em>, because word order differs by language.
 * The visual is decorative HTML/CSS (no image request, hidden from AT).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_stack = array(
	__( 'Custom WordPress theme', 'devstudio' ),
	__( 'PHP 8.3 / MariaDB', 'devstudio' ),
	__( 'Automated tests with Playwright', 'devstudio' ),
);
?>
<section class="home-introduction" aria-labelledby="home-introduction-title">
	<div class="home-introduction__glow" aria-hidden="true"></div>

	<div class="container home-introduction__inner">
		<div class="home-introduction__content">
			<p class="badge badge--accent"><?php esc_html_e( 'Web · WordPress · AI', 'devstudio' ); ?></p>

			<h1 id="home-introduction-title" class="home-introduction__title">
				<?php echo wp_kses( __( 'Websites and systems that <em>move business forward</em>.', 'devstudio' ), array( 'em' => array() ) ); ?>
			</h1>

			<p class="home-introduction__lead">
				<?php esc_html_e( 'DevStudio designs and builds websites, WordPress platforms and business tools — from planning and design to development, testing and operation.', 'devstudio' ); ?>
			</p>

			<div class="home-introduction__actions">
				<a class="button button--primary button--large" href="<?php echo esc_url( devstudio_get_portfolio_url() ); ?>">
					<?php esc_html_e( 'Explore Our Work', 'devstudio' ); ?>
					<?php devstudio_the_icon( 'arrow-right' ); ?>
				</a>
				<a class="button button--secondary button--large" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php esc_html_e( 'Let’s Talk', 'devstudio' ); ?>
				</a>
			</div>

			<div class="home-introduction__stack">
				<p class="home-introduction__stack-label"><?php esc_html_e( 'This site is built with', 'devstudio' ); ?></p>
				<ul>
					<?php foreach ( $devstudio_stack as $devstudio_item ) : ?>
						<li><?php devstudio_the_icon( 'check' ); ?><?php echo esc_html( $devstudio_item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<div class="home-introduction__visual" aria-hidden="true">
			<div class="ui-mockup">
				<div class="ui-mockup__bar"><span></span><span></span><span></span></div>
				<div class="ui-mockup__body">
					<div class="ui-mockup__sidebar">
						<i></i><i></i><i></i><i></i>
					</div>
					<div class="ui-mockup__main">
						<div class="ui-mockup__cards"><i></i><i></i><i></i></div>
						<div class="ui-mockup__chart">
							<i style="--h: 38%"></i><i style="--h: 62%"></i><i style="--h: 48%"></i><i style="--h: 74%"></i><i style="--h: 58%"></i><i style="--h: 88%"></i><i style="--h: 70%"></i>
						</div>
						<div class="ui-mockup__rows"><i></i><i></i><i></i></div>
					</div>
				</div>
			</div>
			<div class="ui-chip ui-chip--assistant"><?php devstudio_the_icon( 'sparkles' ); ?><?php esc_html_e( 'AI assistant', 'devstudio' ); ?></div>
			<div class="ui-chip ui-chip--status"><?php devstudio_the_icon( 'check' ); ?><?php esc_html_e( 'All tests passed', 'devstudio' ); ?></div>
		</div>
	</div>
</section>

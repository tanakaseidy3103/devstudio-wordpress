<?php
/**
 * Site header: <head>, skip link, branding and primary navigation.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'devstudio' ); ?></a>

<header class="site-header" data-site-header>
	<div class="container site-header__inner">

		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-branding__name" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="site-branding__mark" aria-hidden="true"><?php devstudio_the_icon( 'code' ); ?></span>
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<button class="site-nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" data-nav-toggle>
			<span class="site-nav-toggle__open"><?php devstudio_the_icon( 'menu' ); ?></span>
			<span class="site-nav-toggle__close"><?php devstudio_the_icon( 'close' ); ?></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'devstudio' ); ?></span>
		</button>

		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'devstudio' ); ?>" data-site-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'site-nav__list',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'devstudio_primary_menu_fallback',
				)
			);
			?>
			<a class="button button--primary button--medium site-nav__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
				<?php esc_html_e( 'Contact', 'devstudio' ); ?>
			</a>
		</nav>

	</div>
</header>

<main id="main" class="site-main" tabindex="-1">

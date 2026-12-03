<?php
/**
 * Component: site logo (custom logo, or gradient mark + site name).
 *
 * Shared by the header and the footer.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

if ( has_custom_logo() ) {
	the_custom_logo();
	return;
}
?>
<a class="site-branding__name" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<span class="site-branding__mark" aria-hidden="true"><?php devstudio_the_icon( 'code' ); ?></span>
	<?php bloginfo( 'name' ); ?>
</a>

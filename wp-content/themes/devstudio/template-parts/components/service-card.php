<?php
/**
 * Component: service card.
 *
 * Usage: get_template_part( 'template-parts/components/service-card', null, $service );
 *
 * @package DevStudio
 *
 * @var array $args {
 *     @type string $icon        Icon name (see devstudio_icon()).
 *     @type string $title       Service title.
 *     @type string $description Short description.
 *     @type string $url         Optional link.
 * }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_service = wp_parse_args(
	$args,
	array(
		'icon'        => 'code',
		'title'       => '',
		'description' => '',
		'url'         => '',
	)
);

// Each card links to its own section on the Services page.
if ( ! $devstudio_service['url'] ) {
	$devstudio_service['url'] = ! empty( $devstudio_service['slug'] ) ? devstudio_get_service_url( $devstudio_service['slug'] ) : home_url( '/services/' );
}
?>
<article class="card service-card">
	<span class="service-card__icon"><?php devstudio_the_icon( $devstudio_service['icon'] ); ?></span>

	<h3 class="card__title"><?php echo esc_html( $devstudio_service['title'] ); ?></h3>

	<p class="card__text"><?php echo esc_html( $devstudio_service['description'] ); ?></p>

	<a class="text-link" href="<?php echo esc_url( $devstudio_service['url'] ); ?>">
		<?php esc_html_e( 'Learn more', 'devstudio' ); ?>
		<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: service name. */ __( 'about %s', 'devstudio' ), $devstudio_service['title'] ) ); ?></span>
		<?php devstudio_the_icon( 'arrow-right' ); ?>
	</a>
</article>

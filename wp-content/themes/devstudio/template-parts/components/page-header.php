<?php
/**
 * Component: page header (eyebrow, h1 title, lead) for inner pages.
 *
 * @package DevStudio
 *
 * @var array $args {
 *     @type string $eyebrow Small label above the title.
 *     @type string $title   Page title (required).
 *     @type string $lead    Optional introduction.
 *     @type string $id      Title id (default "page-title").
 * }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_header = wp_parse_args(
	$args,
	array(
		'eyebrow' => '',
		'title'   => '',
		'lead'    => '',
		'id'      => 'page-title',
	)
);
?>
<header class="page-header-block">
	<div class="container">
		<?php if ( $devstudio_header['eyebrow'] ) : ?>
			<p class="section-heading__eyebrow"><?php echo esc_html( $devstudio_header['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 id="<?php echo esc_attr( $devstudio_header['id'] ); ?>" class="page-header-block__title"><?php echo esc_html( $devstudio_header['title'] ); ?></h1>
		<?php if ( $devstudio_header['lead'] ) : ?>
			<p class="page-header-block__lead"><?php echo esc_html( $devstudio_header['lead'] ); ?></p>
		<?php endif; ?>
	</div>
</header>

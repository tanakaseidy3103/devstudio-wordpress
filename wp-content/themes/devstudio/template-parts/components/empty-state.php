<?php
/**
 * Component: empty state.
 *
 * @package DevStudio
 *
 * @var array $args {
 *     @type string $title        Short message (required).
 *     @type string $text         Optional explanation.
 *     @type string $action_url   Optional link URL.
 *     @type string $action_label Optional link label.
 * }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_empty = wp_parse_args(
	$args,
	array(
		'title'        => '',
		'text'         => '',
		'action_url'   => '',
		'action_label' => '',
	)
);
?>
<div class="empty-state">
	<p class="empty-state__title"><?php echo esc_html( $devstudio_empty['title'] ); ?></p>

	<?php if ( $devstudio_empty['text'] ) : ?>
		<p class="empty-state__text"><?php echo esc_html( $devstudio_empty['text'] ); ?></p>
	<?php endif; ?>

	<?php if ( $devstudio_empty['action_url'] && $devstudio_empty['action_label'] ) : ?>
		<a class="button button--secondary button--medium" href="<?php echo esc_url( $devstudio_empty['action_url'] ); ?>">
			<?php echo esc_html( $devstudio_empty['action_label'] ); ?>
		</a>
	<?php endif; ?>
</div>

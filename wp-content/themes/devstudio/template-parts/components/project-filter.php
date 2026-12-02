<?php
/**
 * Component: project category filter.
 *
 * Plain links to the category archives, so filtering works without
 * JavaScript. assets/js/modules/portfolio-filter.js upgrades the links
 * to in-place loading.
 *
 * @package DevStudio
 *
 * @var array $args { @type int $current_term Term ID of the active category, 0 for "All". }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_current = absint( $args['current_term'] ?? 0 );
$devstudio_terms   = get_terms(
	array(
		'taxonomy'   => 'ds_project_category',
		'hide_empty' => true,
	)
);

if ( ! $devstudio_terms || is_wp_error( $devstudio_terms ) ) {
	return;
}

$devstudio_links = array(
	array(
		'url'     => devstudio_get_portfolio_url(),
		'label'   => __( 'All', 'devstudio' ),
		'current' => 0 === $devstudio_current,
	),
);

foreach ( $devstudio_terms as $devstudio_term ) {
	$devstudio_links[] = array(
		'url'     => get_term_link( $devstudio_term ),
		'label'   => $devstudio_term->name,
		'count'   => $devstudio_term->count,
		'current' => $devstudio_term->term_id === $devstudio_current,
	);
}
?>
<nav class="project-filter" aria-label="<?php esc_attr_e( 'Filter projects by category', 'devstudio' ); ?>" data-portfolio-filter>
	<ul class="project-filter__list">
		<?php foreach ( $devstudio_links as $devstudio_link ) : ?>
			<li>
				<a class="project-filter__link" href="<?php echo esc_url( $devstudio_link['url'] ); ?>"<?php echo $devstudio_link['current'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $devstudio_link['label'] ); ?>
					<?php if ( isset( $devstudio_link['count'] ) ) : ?>
						<span class="project-filter__count" aria-hidden="true"><?php echo esc_html( number_format_i18n( $devstudio_link['count'] ) ); ?></span>
						<span class="screen-reader-text">
							<?php
							/* translators: %s: number of projects. */
							echo esc_html( sprintf( _n( '(%s project)', '(%s projects)', $devstudio_link['count'], 'devstudio' ), number_format_i18n( $devstudio_link['count'] ) ) );
							?>
						</span>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>

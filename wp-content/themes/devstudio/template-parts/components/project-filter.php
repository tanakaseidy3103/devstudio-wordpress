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
 *
 * The <nav> is a swap region of the JavaScript filter (data-portfolio-region).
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
	// The filter belongs to the demo section, so it counts demo projects only
	// and hides categories that contain only personal projects.
	$devstudio_count = devstudio_get_projects_query(
		array(
			'project_type'   => 'demo',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'ds_project_category',
					'terms'    => $devstudio_term->term_id,
				),
			),
		)
	)->found_posts;

	if ( ! $devstudio_count && $devstudio_term->term_id !== $devstudio_current ) {
		continue;
	}

	$devstudio_links[] = array(
		'url'     => get_term_link( $devstudio_term ),
		'label'   => $devstudio_term->name,
		'count'   => $devstudio_count,
		'current' => $devstudio_term->term_id === $devstudio_current,
	);
}
?>
<nav class="project-filter" aria-label="<?php esc_attr_e( 'Filter projects by category', 'devstudio' ); ?>" data-portfolio-filter data-portfolio-region="filter">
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

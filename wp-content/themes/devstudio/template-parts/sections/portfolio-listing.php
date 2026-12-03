<?php
/**
 * Section: portfolio page body — page header, personal projects, then the
 * demo case studies with category filter, grid and pagination.
 *
 * Shared by the Portfolio page, the /projects/ archive and the category
 * archives, so the three URLs render identical regions; the JavaScript
 * filter swaps every [data-portfolio-region] from the fetched page.
 *
 * @package DevStudio
 *
 * @var array $args {
 *     @type WP_Query $query        Demo projects to display (required).
 *     @type string   $title        Page title (h1).
 *     @type string   $lead         Optional intro text.
 *     @type int      $current_term Active category term ID, 0 for all.
 * }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_listing = wp_parse_args(
	$args,
	array(
		'query'        => null,
		'title'        => __( 'Portfolio', 'devstudio' ),
		'lead'         => '',
		'current_term' => 0,
	)
);

/** @var WP_Query $devstudio_query */
$devstudio_query = $devstudio_listing['query'];

if ( ! $devstudio_query instanceof WP_Query ) {
	return;
}

$devstudio_found = (int) $devstudio_query->found_posts;
$devstudio_term  = $devstudio_listing['current_term'] ? get_term( $devstudio_listing['current_term'], 'ds_project_category' ) : null;

// Announced to screen readers after an in-place filter change.
$devstudio_status = sprintf(
	/* translators: %s: number of projects. */
	_n( '%s project', '%s projects', $devstudio_found, 'devstudio' ),
	number_format_i18n( $devstudio_found )
);
if ( $devstudio_term instanceof WP_Term ) {
	$devstudio_status .= ' — ' . $devstudio_term->name;
}
?>
<div data-portfolio-region="header">
	<?php
	get_template_part(
		'template-parts/components/page-header',
		null,
		array(
			'eyebrow' => __( 'Portfolio', 'devstudio' ),
			'title'   => $devstudio_listing['title'],
			'lead'    => $devstudio_listing['lead'],
			'id'      => 'portfolio-title',
		)
	);
	?>
</div>

<?php get_template_part( 'template-parts/sections/portfolio-personal', null, array( 'term' => $devstudio_listing['current_term'] ) ); ?>

<section class="section portfolio-section portfolio-section--demo" aria-labelledby="portfolio-demo-title">
	<div class="container">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Agency demo', 'devstudio' ),
				'title'   => __( 'Demo case studies', 'devstudio' ),
				'lead'    => __( 'Fictional client projects created to show how DevStudio would present agency work. Clients, results and figures are not real.', 'devstudio' ),
				'id'      => 'portfolio-demo-title',
			)
		);

		get_template_part( 'template-parts/components/project-filter', null, array( 'current_term' => $devstudio_listing['current_term'] ) );
		?>

		<p class="screen-reader-text" role="status" data-portfolio-status></p>

		<div class="portfolio-listing__results" data-portfolio-region="results" data-portfolio-results data-status="<?php echo esc_attr( $devstudio_status ); ?>">
			<?php if ( $devstudio_query->have_posts() ) : ?>
				<div class="grid grid--3 portfolio-listing__grid">
					<?php
					while ( $devstudio_query->have_posts() ) :
						$devstudio_query->the_post();
						get_template_part( 'template-parts/components/project-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php
				$devstudio_pages = paginate_links(
					array(
						'total'     => $devstudio_query->max_num_pages,
						'current'   => max( 1, absint( get_query_var( 'paged' ) ) ),
						'type'      => 'list',
						'prev_text' => __( 'Previous', 'devstudio' ),
						'next_text' => __( 'Next', 'devstudio' ),
					)
				);

				if ( $devstudio_pages ) {
					echo '<nav class="pagination" aria-label="' . esc_attr__( 'Projects pagination', 'devstudio' ) . '">' . wp_kses_post( $devstudio_pages ) . '</nav>';
				}
				?>
			<?php elseif ( $devstudio_listing['current_term'] ) : ?>
				<?php
				get_template_part(
					'template-parts/components/empty-state',
					null,
					array(
						'title'        => __( 'No projects in this category yet.', 'devstudio' ),
						'text'         => __( 'Browse the full portfolio in the meantime.', 'devstudio' ),
						'action_url'   => devstudio_get_portfolio_url(),
						'action_label' => __( 'View all projects', 'devstudio' ),
					)
				);
				?>
			<?php else : ?>
				<?php
				$devstudio_can_add = current_user_can( 'edit_posts' );

				get_template_part(
					'template-parts/components/empty-state',
					null,
					array(
						'title'        => __( 'Projects will be published soon.', 'devstudio' ),
						'text'         => $devstudio_can_add ? __( 'Add a project in Portfolio → Add Project; it will appear here once published.', 'devstudio' ) : '',
						'action_url'   => $devstudio_can_add ? admin_url( 'post-new.php?post_type=ds_project' ) : '',
						'action_label' => $devstudio_can_add ? __( 'Add the first project', 'devstudio' ) : '',
					)
				);
				?>
			<?php endif; ?>
		</div>
	</div>
</section>

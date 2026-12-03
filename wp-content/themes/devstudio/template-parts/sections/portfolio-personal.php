<?php
/**
 * Section: personal projects (real work), listed before and apart from
 * the fictional demo case studies.
 *
 * The wrapper is always printed (also when empty) so the JavaScript
 * filter can swap it when the category changes.
 *
 * @package DevStudio
 *
 * @var array $args { @type int $term Category term ID to restrict to, 0 for all. }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_term_id = absint( $args['term'] ?? 0 );
$devstudio_query   = array(
	'project_type'   => 'personal',
	'posts_per_page' => 12,
	'no_found_rows'  => true,
);

if ( $devstudio_term_id ) {
	$devstudio_query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		array(
			'taxonomy' => 'ds_project_category',
			'terms'    => $devstudio_term_id,
		),
	);
}

$devstudio_personal = devstudio_get_projects_query( $devstudio_query );
?>
<div data-portfolio-region="personal">
	<?php if ( $devstudio_personal->have_posts() ) : ?>
		<section class="section portfolio-section portfolio-section--personal" aria-labelledby="portfolio-personal-title">
			<div class="container">
				<?php
				devstudio_section_heading(
					array(
						'eyebrow' => __( 'Personal projects', 'devstudio' ),
						'title'   => __( 'Real projects I designed and built', 'devstudio' ),
						'lead'    => __( 'Open-source work from my GitHub, with the source code, the stack and what I was responsible for.', 'devstudio' ),
						'id'      => 'portfolio-personal-title',
					)
				);
				?>
				<div class="grid grid--3">
					<?php
					while ( $devstudio_personal->have_posts() ) :
						$devstudio_personal->the_post();
						get_template_part( 'template-parts/components/project-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>

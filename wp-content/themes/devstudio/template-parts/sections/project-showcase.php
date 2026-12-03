<?php
/**
 * Section: project showcase on the Home page.
 *
 * Shows real personal projects (featured first). Demo case studies are
 * used only when no personal project is published, and are labelled.
 *
 * @package DevStudio
 *
 * @var array $args { @type int $count Number of projects. Default 3. }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_count    = isset( $args['count'] ) ? absint( $args['count'] ) : 3;
$devstudio_projects = devstudio_get_projects_query(
	array(
		'project_type'   => 'personal',
		'posts_per_page' => $devstudio_count,
		'no_found_rows'  => true,
	)
);
$devstudio_personal = $devstudio_projects->have_posts();

if ( ! $devstudio_personal ) {
	$devstudio_projects = devstudio_get_projects_query(
		array(
			'project_type'   => 'demo',
			'posts_per_page' => $devstudio_count,
			'no_found_rows'  => true,
		)
	);
}
?>
<section class="section project-showcase" aria-labelledby="project-showcase-title">
	<div class="container">
		<div class="section-heading-row">
			<?php
			devstudio_section_heading(
				array(
					'eyebrow' => __( 'Portfolio', 'devstudio' ),
					'title'   => $devstudio_personal ? __( 'Personal projects', 'devstudio' ) : __( 'Selected projects', 'devstudio' ),
					'lead'    => $devstudio_personal ? __( 'Real projects from my GitHub, including the source of this website.', 'devstudio' ) : '',
					'id'      => 'project-showcase-title',
				)
			);
			?>
			<a class="button button--secondary button--medium" href="<?php echo esc_url( devstudio_get_portfolio_url() ); ?>">
				<?php esc_html_e( 'View all projects', 'devstudio' ); ?>
				<?php devstudio_the_icon( 'arrow-right' ); ?>
			</a>
		</div>

		<?php if ( $devstudio_projects->have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( $devstudio_projects->have_posts() ) :
					$devstudio_projects->the_post();
					get_template_part( 'template-parts/components/project-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/components/empty-state', null, array( 'title' => __( 'Projects will be published soon.', 'devstudio' ) ) ); ?>
		<?php endif; ?>
	</div>
</section>

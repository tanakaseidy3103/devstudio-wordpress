<?php
/**
 * Section: Featured projects (latest ds_project posts).
 *
 * @package DevStudio
 *
 * @var array $args { @type int $count Number of projects. Default 3. }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_projects = new WP_Query(
	array(
		'post_type'           => 'ds_project',
		'posts_per_page'      => isset( $args['count'] ) ? absint( $args['count'] ) : 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<section class="section project-showcase" aria-labelledby="project-showcase-title">
	<div class="container">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Portfolio', 'devstudio' ),
				'title'   => __( 'Selected projects', 'devstudio' ),
				'id'      => 'project-showcase-title',
			)
		);
		?>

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

			<p class="section__more">
				<a class="button button--ghost button--medium" href="<?php echo esc_url( get_post_type_archive_link( 'ds_project' ) ); ?>">
					<?php esc_html_e( 'View all projects', 'devstudio' ); ?>
					<?php devstudio_the_icon( 'arrow-right' ); ?>
				</a>
			</p>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Projects will be published soon.', 'devstudio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
/**
 * Template Name: Portfolio
 *
 * Project grid with category filter links. Uses a custom WP_Query
 * because a static page's main query is the page itself.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_paged    = max( 1, absint( get_query_var( 'paged' ) ) );
$devstudio_projects = new WP_Query(
	array(
		'post_type'      => 'ds_project',
		'posts_per_page' => 9,
		'paged'          => $devstudio_paged,
	)
);
$devstudio_terms    = get_terms(
	array(
		'taxonomy'   => 'ds_project_category',
		'hide_empty' => true,
	)
);
?>

<section class="section" aria-labelledby="page-title">
	<div class="container">
		<header class="section-heading">
			<?php the_title( '<h1 id="page-title" class="section-heading__title">', '</h1>' ); ?>
			<?php if ( has_excerpt() ) : ?>
				<p class="section-heading__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( $devstudio_terms && ! is_wp_error( $devstudio_terms ) ) : ?>
			<nav class="category-filter" aria-label="<?php esc_attr_e( 'Project categories', 'devstudio' ); ?>" data-portfolio-filter>
				<ul class="category-filter__list">
					<li><button type="button" class="badge badge--accent" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'devstudio' ); ?></button></li>
					<?php foreach ( $devstudio_terms as $devstudio_term ) : ?>
						<li>
							<button type="button" class="badge badge--neutral" data-filter="<?php echo esc_attr( 'ds_project_category-' . $devstudio_term->slug ); ?>" aria-pressed="false">
								<?php echo esc_html( $devstudio_term->name ); ?>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( $devstudio_projects->have_posts() ) : ?>
			<div class="grid grid--3" data-portfolio-grid>
				<?php
				while ( $devstudio_projects->have_posts() ) :
					$devstudio_projects->the_post();
					get_template_part( 'template-parts/components/project-card' );
				endwhile;
				?>
			</div>

			<?php
			$devstudio_links = paginate_links(
				array(
					'total'   => $devstudio_projects->max_num_pages,
					'current' => $devstudio_paged,
					'type'    => 'list',
				)
			);
			wp_reset_postdata();

			if ( $devstudio_links ) {
				echo '<nav class="pagination" aria-label="' . esc_attr__( 'Projects pagination', 'devstudio' ) . '">' . wp_kses_post( $devstudio_links ) . '</nav>';
			}
			?>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Projects will be published soon.', 'devstudio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * Archives: blog categories/tags/dates and the Projects archive (/projects/).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_is_projects = is_post_type_archive( 'ds_project' ) || is_tax( 'ds_project_category' );
$devstudio_card        = $devstudio_is_projects ? 'project-card' : 'blog-card';
?>

<section class="section" aria-labelledby="archive-title">
	<div class="container">
		<header class="section-heading">
			<?php the_archive_title( '<h1 id="archive-title" class="section-heading__title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="section-heading__lead">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/' . $devstudio_card );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing published here yet.', 'devstudio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

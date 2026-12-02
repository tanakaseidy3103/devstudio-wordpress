<?php
/**
 * Blog archives: categories, tags, authors and dates.
 * Projects use archive-ds_project.php and taxonomy-ds_project_category.php.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();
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
					get_template_part( 'template-parts/components/blog-card' );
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

<?php
/**
 * Blog listing (the "Posts page" set in Settings → Reading).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section" aria-labelledby="blog-title">
	<div class="container">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Blog', 'devstudio' ),
				'title'   => is_home() && ! is_front_page() ? single_post_title( '', false ) : __( 'Insights & articles', 'devstudio' ),
				'lead'    => __( 'Notes on web development, design and AI.', 'devstudio' ),
				'id'      => 'blog-title',
				'tag'     => 'h1',
			)
		);

		$devstudio_categories = get_categories( array( 'hide_empty' => true ) );
		?>

		<?php if ( $devstudio_categories ) : ?>
			<nav class="category-filter" aria-label="<?php esc_attr_e( 'Blog categories', 'devstudio' ); ?>">
				<ul class="category-filter__list">
					<?php foreach ( $devstudio_categories as $devstudio_category ) : ?>
						<li>
							<a class="badge badge--neutral" href="<?php echo esc_url( get_category_link( $devstudio_category ) ); ?>">
								<?php echo esc_html( $devstudio_category->name ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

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
			<p><?php esc_html_e( 'No articles published yet.', 'devstudio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

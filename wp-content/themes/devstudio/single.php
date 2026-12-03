<?php
/**
 * Single blog post with related articles.
 * Projects use single-ds_project.php.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'section single' ); ?>>
		<div class="container container--narrow">

			<header class="single__header">
				<div class="single__meta">
					<?php the_category( ' ' ); ?>
					<span class="single__date"><?php devstudio_post_meta(); ?></span>
				</div>

				<?php the_title( '<h1 class="single__title">', '</h1>' ); ?>

				<?php if ( has_excerpt() ) : ?>
					<p class="single__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single__media">
					<?php the_post_thumbnail( 'devstudio-wide', array( 'loading' => 'eager' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<?php if ( comments_open() || get_comments_number() ) : ?>
				<?php comments_template(); ?>
			<?php endif; ?>
		</div>
	</article>

	<?php
	$devstudio_related = devstudio_get_related_posts( get_the_ID(), 3 );

	if ( $devstudio_related->have_posts() ) :
		?>
		<section class="section related-posts" aria-labelledby="related-title">
			<div class="container">
				<?php
				devstudio_section_heading(
					array(
						'title' => __( 'Related articles', 'devstudio' ),
						'id'    => 'related-title',
					)
				);
				?>
				<div class="grid grid--3">
					<?php
					while ( $devstudio_related->have_posts() ) :
						$devstudio_related->the_post();
						get_template_part( 'template-parts/components/blog-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();

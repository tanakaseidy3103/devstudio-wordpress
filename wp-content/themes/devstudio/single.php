<?php
/**
 * Single blog post with related articles.
 *
 * Also used as the fallback for single projects (ds_project), which
 * show their "Project details" and the Demo badge when applicable.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$devstudio_is_project = 'ds_project' === get_post_type();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'section single' ); ?>>
		<div class="container container--narrow">

			<header class="single__header">
				<div class="single__meta">
					<?php if ( $devstudio_is_project ) : ?>
						<?php the_terms( get_the_ID(), 'ds_project_category', '', ' ', '' ); ?>
						<?php
						if ( devstudio_is_demo() ) {
							devstudio_demo_badge( __( 'Demo project', 'devstudio' ) );
						}
						?>
					<?php else : ?>
						<?php the_category( ' ' ); ?>
						<span class="single__date"><?php devstudio_post_meta(); ?></span>
					<?php endif; ?>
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

			<?php if ( $devstudio_is_project ) : ?>
				<?php
				$devstudio_details = array(
					__( 'Client', 'devstudio' ) => get_post_meta( get_the_ID(), '_ds_client', true ),
					__( 'Year', 'devstudio' )   => get_post_meta( get_the_ID(), '_ds_year', true ),
				);
				$devstudio_url     = get_post_meta( get_the_ID(), '_ds_project_url', true );
				?>
				<dl class="project-details">
					<?php foreach ( $devstudio_details as $devstudio_label => $devstudio_value ) : ?>
						<?php if ( $devstudio_value ) : ?>
							<div class="project-details__item">
								<dt><?php echo esc_html( $devstudio_label ); ?></dt>
								<dd><?php echo esc_html( $devstudio_value ); ?></dd>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
					<?php if ( $devstudio_url ) : ?>
						<div class="project-details__item">
							<dt><?php esc_html_e( 'Website', 'devstudio' ); ?></dt>
							<dd><a href="<?php echo esc_url( $devstudio_url ); ?>" rel="noopener" target="_blank"><?php echo esc_html( wp_parse_url( $devstudio_url, PHP_URL_HOST ) ); ?></a></dd>
						</div>
					<?php endif; ?>
				</dl>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<?php if ( ! $devstudio_is_project && ( comments_open() || get_comments_number() ) ) : ?>
				<?php comments_template(); ?>
			<?php endif; ?>
		</div>
	</article>

	<?php
	if ( ! $devstudio_is_project ) :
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
	endif;
endwhile;

get_footer();

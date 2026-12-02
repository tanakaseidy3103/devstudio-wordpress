<?php
/**
 * Single portfolio project (/projects/{slug}/).
 *
 * Every optional field is rendered only when it has a value, so a project
 * with just a title and description still produces a clean page.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$devstudio_project = devstudio_get_project();
	$devstudio_new_tab = '<span class="screen-reader-text">' . esc_html__( '(opens in a new tab)', 'devstudio' ) . '</span>';

	$devstudio_types   = devstudio_project_types();
	$devstudio_has_start = (bool) get_post_meta( get_the_ID(), '_ds_period_start', true );
	$devstudio_details = array_filter(
		array(
			__( 'Type', 'devstudio' )      => $devstudio_types[ $devstudio_project['type'] ] ?? '',
			__( 'Client', 'devstudio' )    => $devstudio_project['client'],
			__( 'Role', 'devstudio' )      => $devstudio_project['role'],
			__( 'Status', 'devstudio' )    => $devstudio_project['status_label'],
			// A start date turns the completion month into a full period.
			( $devstudio_has_start ? __( 'Period', 'devstudio' ) : _x( 'Completed', 'completion date label', 'devstudio' ) ) => $devstudio_has_start ? $devstudio_project['period_label'] : $devstudio_project['completed_label'],
		)
	);
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'project-single' ); ?>>

		<header class="section project-single__header">
			<div class="container">
				<a class="text-link project-single__back" href="<?php echo esc_url( devstudio_get_portfolio_url() ); ?>">
					<?php devstudio_the_icon( 'arrow-right', 'icon--flip' ); ?>
					<?php esc_html_e( 'All projects', 'devstudio' ); ?>
				</a>

				<div class="project-single__badges">
					<?php if ( $devstudio_project['demo'] ) : ?>
						<?php devstudio_demo_badge( __( 'Demo project', 'devstudio' ) ); ?>
					<?php else : ?>
						<span class="badge badge--personal"><?php esc_html_e( 'Personal project', 'devstudio' ); ?></span>
					<?php endif; ?>
					<?php foreach ( $devstudio_project['categories'] as $devstudio_category ) : ?>
						<a class="badge badge--neutral" href="<?php echo esc_url( get_term_link( $devstudio_category ) ); ?>"><?php echo esc_html( $devstudio_category->name ); ?></a>
					<?php endforeach; ?>
					<?php if ( $devstudio_project['featured'] ) : ?>
						<span class="badge badge--accent"><?php esc_html_e( 'Featured', 'devstudio' ); ?></span>
					<?php endif; ?>
				</div>

				<?php the_title( '<h1 class="project-single__title">', '</h1>' ); ?>

				<?php if ( has_excerpt() ) : ?>
					<p class="project-single__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<?php if ( $devstudio_project['demo_url'] || $devstudio_project['github_url'] ) : ?>
					<div class="project-single__actions">
						<?php if ( $devstudio_project['demo_url'] ) : ?>
							<a class="button button--primary button--large" href="<?php echo esc_url( $devstudio_project['demo_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'View live demo', 'devstudio' ); ?>
								<?php echo wp_kses_post( $devstudio_new_tab ); ?>
								<?php devstudio_the_icon( 'arrow-up-right' ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $devstudio_project['github_url'] ) : ?>
							<a class="button button--secondary button--large" href="<?php echo esc_url( $devstudio_project['github_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php devstudio_the_icon( 'github' ); ?>
								<?php esc_html_e( 'Source on GitHub', 'devstudio' ); ?>
								<?php echo wp_kses_post( $devstudio_new_tab ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container">
				<figure class="project-single__cover">
					<?php
					the_post_thumbnail(
						'devstudio-wide',
						array(
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'sizes'         => '(min-width: 1440px) 1280px, 100vw',
						)
					);
					?>
				</figure>
			</div>
		<?php endif; ?>

		<div class="section project-single__body">
			<div class="container project-single__layout">
				<div class="entry-content project-single__content">
					<?php if ( $devstudio_project['demo'] ) : ?>
						<p class="notice-box"><?php esc_html_e( 'This is a fictional demo project created for this portfolio site. The client, figures and results are not real.', 'devstudio' ); ?></p>
					<?php endif; ?>

					<?php the_content(); ?>

					<?php foreach ( $devstudio_project['case_study'] as $devstudio_heading => $devstudio_text ) : ?>
						<section class="case-study-section">
							<h2><?php echo esc_html( $devstudio_heading ); ?></h2>
							<?php echo wp_kses_post( wpautop( esc_html( $devstudio_text ) ) ); ?>
						</section>
					<?php endforeach; ?>
				</div>

				<?php if ( $devstudio_details || $devstudio_project['technologies'] ) : ?>
					<aside class="project-facts" aria-labelledby="project-facts-title">
						<h2 id="project-facts-title" class="project-facts__title"><?php esc_html_e( 'Project details', 'devstudio' ); ?></h2>

						<?php if ( $devstudio_details ) : ?>
							<dl class="project-facts__list">
								<?php foreach ( $devstudio_details as $devstudio_label => $devstudio_value ) : ?>
									<div class="project-facts__item">
										<dt><?php echo esc_html( $devstudio_label ); ?></dt>
										<dd><?php echo esc_html( $devstudio_value ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>

						<?php if ( $devstudio_project['technologies'] ) : ?>
							<h3 class="project-facts__subtitle"><?php esc_html_e( 'Technologies', 'devstudio' ); ?></h3>
							<ul class="tech-list">
								<?php foreach ( $devstudio_project['technologies'] as $devstudio_term ) : ?>
									<li class="tech-list__item"><?php echo esc_html( $devstudio_term->name ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</aside>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $devstudio_project['gallery'] ) : ?>
			<section class="section project-gallery" aria-labelledby="project-gallery-title">
				<div class="container">
					<h2 id="project-gallery-title" class="project-gallery__title"><?php esc_html_e( 'Screenshots', 'devstudio' ); ?></h2>
					<ul class="project-gallery__grid">
						<?php foreach ( $devstudio_project['gallery'] as $devstudio_image_id ) : ?>
							<?php $devstudio_caption = wp_get_attachment_caption( $devstudio_image_id ); ?>
							<li>
								<figure class="project-gallery__item">
									<a href="<?php echo esc_url( (string) wp_get_attachment_image_url( $devstudio_image_id, 'full' ) ); ?>">
										<?php
										echo wp_get_attachment_image(
											$devstudio_image_id,
											'devstudio-card',
											false,
											array(
												'loading' => 'lazy',
												'sizes'   => '(min-width: 1024px) 620px, 100vw',
											)
										);
										?>
										<span class="screen-reader-text"><?php esc_html_e( 'View full-size image', 'devstudio' ); ?></span>
									</a>
									<?php if ( $devstudio_caption ) : ?>
										<figcaption><?php echo esc_html( $devstudio_caption ); ?></figcaption>
									<?php endif; ?>
								</figure>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>
	</article>

	<?php
	$devstudio_related = devstudio_get_related_projects( get_the_ID(), 3 );

	if ( $devstudio_related->have_posts() ) :
		?>
		<section class="section related-projects" aria-labelledby="related-projects-title">
			<div class="container">
				<?php
				devstudio_section_heading(
					array(
						'title' => __( 'More projects', 'devstudio' ),
						'id'    => 'related-projects-title',
					)
				);
				?>
				<div class="grid grid--3">
					<?php
					while ( $devstudio_related->have_posts() ) :
						$devstudio_related->the_post();
						get_template_part( 'template-parts/components/project-card' );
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

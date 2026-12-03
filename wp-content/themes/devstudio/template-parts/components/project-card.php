<?php
/**
 * Component: portfolio project card.
 *
 * Must be called inside a loop of ds_project posts. Optional fields
 * (image, excerpt, category, technologies, links) are omitted when empty.
 * Every card states its type: personal project (real) or demo (fictional).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_project = devstudio_get_project();
$devstudio_tech    = array_slice( $devstudio_project['technologies'], 0, 4 );
$devstudio_more    = count( $devstudio_project['technologies'] ) - count( $devstudio_tech );
$devstudio_title   = get_the_title();
?>
<article <?php post_class( 'card project-card project-card--' . $devstudio_project['type'] . ( $devstudio_project['featured'] ? ' project-card--featured' : '' ) ); ?>>
	<a class="project-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php
			the_post_thumbnail(
				'devstudio-card',
				array(
					'loading' => 'lazy',
					'sizes'   => '(min-width: 1024px) 410px, (min-width: 768px) 50vw, 100vw',
					'alt'     => '',
				)
			);
			?>
		<?php else : ?>
			<span class="media-placeholder"></span>
		<?php endif; ?>
	</a>

	<div class="card__body">
		<div class="project-card__tags">
			<?php if ( $devstudio_project['demo'] ) : ?>
				<?php devstudio_demo_badge( __( 'Demo project', 'devstudio' ) ); ?>
			<?php else : ?>
				<span class="badge badge--personal"><?php esc_html_e( 'Personal project', 'devstudio' ); ?></span>
			<?php endif; ?>
			<?php if ( $devstudio_project['categories'] ) : ?>
				<span class="badge badge--neutral"><?php echo esc_html( $devstudio_project['categories'][0]->name ); ?></span>
			<?php endif; ?>
			<?php if ( $devstudio_project['featured'] ) : ?>
				<span class="badge badge--accent"><?php esc_html_e( 'Featured', 'devstudio' ); ?></span>
			<?php endif; ?>
		</div>

		<h3 class="card__title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $devstudio_title ); ?></a>
		</h3>

		<?php if ( has_excerpt() ) : ?>
			<p class="card__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<?php if ( $devstudio_tech ) : ?>
			<ul class="tech-list" aria-label="<?php esc_attr_e( 'Technologies', 'devstudio' ); ?>">
				<?php foreach ( $devstudio_tech as $devstudio_term ) : ?>
					<li class="tech-list__item"><?php echo esc_html( $devstudio_term->name ); ?></li>
				<?php endforeach; ?>
				<?php if ( $devstudio_more > 0 ) : ?>
					<li class="tech-list__item tech-list__item--more">
						<?php
						/* translators: %d: number of additional technologies. */
						echo esc_html( sprintf( __( '+%d more', 'devstudio' ), $devstudio_more ) );
						?>
					</li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $devstudio_project['github_url'] || $devstudio_project['demo_url'] ) : ?>
			<div class="project-card__links">
				<?php if ( $devstudio_project['github_url'] ) : ?>
					<a class="text-link" href="<?php echo esc_url( $devstudio_project['github_url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<?php devstudio_the_icon( 'github' ); ?>
						<?php esc_html_e( 'GitHub', 'devstudio' ); ?>
						<span class="screen-reader-text">
							<?php
							/* translators: %s: project title. */
							echo esc_html( sprintf( __( 'repository of %s (opens in a new tab)', 'devstudio' ), $devstudio_title ) );
							?>
						</span>
					</a>
				<?php endif; ?>
				<?php if ( $devstudio_project['demo_url'] ) : ?>
					<a class="text-link" href="<?php echo esc_url( $devstudio_project['demo_url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<?php devstudio_the_icon( 'arrow-up-right' ); ?>
						<?php esc_html_e( 'Live demo', 'devstudio' ); ?>
						<span class="screen-reader-text">
							<?php
							/* translators: %s: project title. */
							echo esc_html( sprintf( __( 'of %s (opens in a new tab)', 'devstudio' ), $devstudio_title ) );
							?>
						</span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</article>

<?php
/**
 * Component: portfolio project card.
 *
 * Must be called inside a loop of ds_project posts.
 * Fictional projects always show the "Demo project" badge.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_terms = get_the_terms( get_the_ID(), 'ds_project_category' );
?>
<article <?php post_class( 'card project-card' ); ?>>
	<a class="project-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'devstudio-card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="media-placeholder" aria-hidden="true"></span>
		<?php endif; ?>
	</a>

	<div class="card__body">
		<div class="project-card__tags">
			<?php if ( $devstudio_terms && ! is_wp_error( $devstudio_terms ) ) : ?>
				<span class="badge badge--neutral"><?php echo esc_html( $devstudio_terms[0]->name ); ?></span>
			<?php endif; ?>
			<?php
			if ( devstudio_is_demo() ) {
				devstudio_demo_badge( __( 'Demo project', 'devstudio' ) );
			}
			?>
		</div>

		<h3 class="card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<?php if ( has_excerpt() ) : ?>
			<p class="card__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</article>

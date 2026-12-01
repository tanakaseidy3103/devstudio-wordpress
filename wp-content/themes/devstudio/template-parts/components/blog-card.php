<?php
/**
 * Component: blog article card.
 *
 * Must be called inside The Loop (uses the current post).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_category = get_the_category();
?>
<article <?php post_class( 'card blog-card' ); ?>>
	<a class="blog-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'devstudio-card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="media-placeholder" aria-hidden="true"></span>
		<?php endif; ?>
	</a>

	<div class="card__body">
		<div class="blog-card__meta">
			<?php if ( $devstudio_category ) : ?>
				<span class="badge badge--accent"><?php echo esc_html( $devstudio_category[0]->name ); ?></span>
			<?php endif; ?>
			<span class="blog-card__date"><?php devstudio_post_meta(); ?></span>
		</div>

		<h3 class="card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
	</div>
</article>

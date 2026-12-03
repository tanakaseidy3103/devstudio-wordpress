<?php
/**
 * Component: testimonial card.
 *
 * Must be called inside a loop of ds_testimonial posts.
 * Title = author name, content = quote. Fictional testimonials
 * always show the "Demo testimonial" badge.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_role = get_post_meta( get_the_ID(), '_ds_role', true );
?>
<figure class="card testimonial-card">
	<blockquote class="testimonial-card__quote">
		<?php echo wp_kses_post( wpautop( get_the_content() ) ); ?>
	</blockquote>

	<figcaption class="testimonial-card__author">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'testimonial-card__avatar', 'alt' => '' ) ); ?>
		<?php endif; ?>
		<span>
			<strong class="testimonial-card__name"><?php the_title(); ?></strong>
			<?php if ( $devstudio_role ) : ?>
				<span class="testimonial-card__role"><?php echo esc_html( $devstudio_role ); ?></span>
			<?php endif; ?>
		</span>
	</figcaption>

	<?php
	if ( devstudio_is_demo() ) {
		devstudio_demo_badge( __( 'Demo testimonial', 'devstudio' ) );
	}
	?>
</figure>

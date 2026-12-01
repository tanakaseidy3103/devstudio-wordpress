<?php
/**
 * Section: Testimonials (ds_testimonial posts).
 *
 * The whole section is hidden when no testimonial exists, so the site
 * never shows invented quotes.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_testimonials = new WP_Query(
	array(
		'post_type'      => 'ds_testimonial',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
	)
);

if ( ! $devstudio_testimonials->have_posts() ) {
	return;
}
?>
<section class="section section--testimonials" aria-labelledby="testimonials-title">
	<div class="container">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Testimonials', 'devstudio' ),
				'title'   => __( 'What working with us feels like', 'devstudio' ),
				'id'      => 'testimonials-title',
			)
		);
		?>

		<div class="grid grid--3">
			<?php
			while ( $devstudio_testimonials->have_posts() ) :
				$devstudio_testimonials->the_post();
				get_template_part( 'template-parts/components/testimonial-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>

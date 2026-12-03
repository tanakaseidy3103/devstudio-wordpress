<?php
/**
 * Template Name: Contact
 *
 * Contact details + the page content. The form will be a Contact Form 7
 * shortcode placed in the page content once the plugin is installed;
 * until then a neutral notice is shown.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="section contact" aria-labelledby="page-title">
		<div class="container contact__inner">

			<div class="contact__info">
				<?php the_title( '<h1 id="page-title" class="section-heading__title">', '</h1>' ); ?>
				<p class="section-heading__lead"><?php esc_html_e( 'Tell us about your project. We usually reply within two business days.', 'devstudio' ); ?></p>

				<?php
				/*
				 * Public contact e-mail. Deliberately NOT the WordPress admin e-mail,
				 * which is private. Set it with:
				 * add_filter( 'devstudio_contact_email', fn() => 'hello@example.com' );
				 */
				$devstudio_email = sanitize_email( apply_filters( 'devstudio_contact_email', '' ) );
				?>
				<?php if ( $devstudio_email ) : ?>
					<ul class="contact__details">
						<li>
							<?php devstudio_the_icon( 'mail' ); ?>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $devstudio_email ) ); ?>"><?php echo esc_html( antispambot( $devstudio_email ) ); ?></a>
						</li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="contact__form">
				<?php
				// Optional intro text written in the page editor.
				if ( trim( get_the_content() ) ) {
					echo '<div class="entry-content">';
					the_content();
					echo '</div>';
				}

				$devstudio_form = devstudio_get_contact_form_shortcode();

				if ( $devstudio_form ) {
					// CF7 output is generated and escaped by the plugin itself.
					echo do_shortcode( $devstudio_form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo '<p class="empty-state">' . esc_html__( 'The contact form will be available soon.', 'devstudio' ) . '</p>';
				}
				?>
			</div>

		</div>
	</section>
	<?php
endwhile;

get_footer();

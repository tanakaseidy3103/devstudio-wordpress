<?php
/**
 * Template Name: Contact
 *
 * Page header, guidance on what to include, and the Contact Form 7 form
 * (located by title, see inc/contact-form.php). Validation and spam checks
 * run on the server; the plugin announces results in a live region.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_tips = array(
	__( 'The goal of the project and what you want to improve', 'devstudio' ),
	__( 'Your preferred schedule or launch date', 'devstudio' ),
	__( 'Existing website or system, if any', 'devstudio' ),
);

/*
 * Public contact e-mail. Deliberately NOT the WordPress admin e-mail,
 * which is private. Set it with:
 * add_filter( 'devstudio_contact_email', fn() => 'hello@example.com' );
 */
$devstudio_email = sanitize_email( apply_filters( 'devstudio_contact_email', '' ) );

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/components/page-header',
		null,
		array(
			'eyebrow' => __( 'Contact', 'devstudio' ),
			'title'   => get_the_title(),
			'lead'    => has_excerpt() ? get_the_excerpt() : __( 'Tell us about your project. We usually reply within two business days.', 'devstudio' ),
		)
	);
	?>
	<section class="section section--compact contact" aria-label="<?php esc_attr_e( 'Contact form', 'devstudio' ); ?>">
		<div class="container contact__inner">

			<aside class="contact__info">
				<h2 class="contact__title"><?php esc_html_e( 'Helpful details to include', 'devstudio' ); ?></h2>
				<ul class="contact__tips">
					<?php foreach ( $devstudio_tips as $devstudio_tip ) : ?>
						<li><?php devstudio_the_icon( 'check' ); ?><?php echo esc_html( $devstudio_tip ); ?></li>
					<?php endforeach; ?>
				</ul>

				<p class="contact__reply"><?php esc_html_e( 'We usually reply within two business days.', 'devstudio' ); ?></p>

				<p class="notice-box"><?php esc_html_e( 'This website is a portfolio. Messages sent with this form are delivered to its developer, who will reply in person.', 'devstudio' ); ?></p>

				<?php if ( $devstudio_email ) : ?>
					<p class="contact__email">
						<?php devstudio_the_icon( 'mail' ); ?>
						<a href="<?php echo esc_url( 'mailto:' . antispambot( $devstudio_email ) ); ?>"><?php echo esc_html( antispambot( $devstudio_email ) ); ?></a>
					</p>
				<?php endif; ?>
			</aside>

			<div class="contact__form">
				<?php
				// Optional text written in the page editor.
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
					get_template_part( 'template-parts/components/empty-state', null, array( 'title' => __( 'The contact form will be available soon.', 'devstudio' ) ) );
				}
				?>
			</div>

		</div>
	</section>
	<?php
endwhile;

get_footer();

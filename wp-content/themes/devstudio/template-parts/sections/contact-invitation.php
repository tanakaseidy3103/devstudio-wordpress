<?php
/**
 * Section: Contact invitation.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section contact-invitation" aria-labelledby="contact-invitation-title">
	<div class="container">
		<div class="contact-invitation__panel">
			<h2 id="contact-invitation-title" class="contact-invitation__title"><?php esc_html_e( 'Have a Project in Mind?', 'devstudio' ); ?></h2>
			<p class="contact-invitation__text"><?php esc_html_e( 'Let’s turn your ideas into meaningful digital experiences.', 'devstudio' ); ?></p>
			<a class="button button--primary button--large" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
				<?php esc_html_e( 'Start a Project', 'devstudio' ); ?>
				<?php devstudio_the_icon( 'arrow-right' ); ?>
			</a>
		</div>
	</div>
</section>

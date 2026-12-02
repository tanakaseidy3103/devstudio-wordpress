<?php
/**
 * Section: Services overview.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section service-overview" aria-labelledby="service-overview-title">
	<div class="container">
		<div class="section-heading-row">
			<?php
			devstudio_section_heading(
				array(
					'eyebrow' => __( 'Services', 'devstudio' ),
					'title'   => __( 'What we do', 'devstudio' ),
					'lead'    => __( 'From the first idea to launch and beyond.', 'devstudio' ),
					'id'      => 'service-overview-title',
				)
			);
			?>
			<a class="button button--secondary button--medium" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">
				<?php esc_html_e( 'All services', 'devstudio' ); ?>
				<?php devstudio_the_icon( 'arrow-right' ); ?>
			</a>
		</div>

		<div class="grid grid--4">
			<?php
			foreach ( devstudio_get_services() as $devstudio_service ) {
				get_template_part( 'template-parts/components/service-card', null, $devstudio_service );
			}
			?>
		</div>
	</div>
</section>

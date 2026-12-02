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

		<div class="grid grid--4">
			<?php
			foreach ( devstudio_get_services() as $devstudio_service ) {
				get_template_part( 'template-parts/components/service-card', null, $devstudio_service );
			}
			?>
		</div>
	</div>
</section>

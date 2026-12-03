<?php
/**
 * Section: Work process.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section workflow-steps" aria-labelledby="workflow-steps-title">
	<div class="container">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'How we work', 'devstudio' ),
				'title'   => __( 'A clear process from idea to launch', 'devstudio' ),
				'id'      => 'workflow-steps-title',
			)
		);
		?>

		<ol class="workflow-steps__list grid grid--4">
			<?php foreach ( devstudio_get_process_steps() as $devstudio_index => $devstudio_step ) : ?>
				<li class="workflow-steps__item">
					<span class="workflow-steps__number text-gradient" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $devstudio_index + 1 ) ); ?></span>
					<h3 class="workflow-steps__title"><?php echo esc_html( $devstudio_step['title'] ); ?></h3>
					<p class="workflow-steps__text"><?php echo esc_html( $devstudio_step['description'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

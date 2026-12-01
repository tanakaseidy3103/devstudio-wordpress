<?php
/**
 * Section: Introduction — who DevStudio is.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_pillars = array(
	array( 'code', __( 'Web development', 'devstudio' ) ),
	array( 'layers', __( 'Digital solutions', 'devstudio' ) ),
	array( 'sparkles', __( 'Artificial intelligence', 'devstudio' ) ),
	array( 'compass', __( 'Technology & innovation', 'devstudio' ) ),
);
?>
<section class="section section--introduction introduction" aria-labelledby="introduction-title">
	<div class="container introduction__inner">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Who we are', 'devstudio' ),
				'title'   => __( 'A digital studio for the AI era', 'devstudio' ),
				'lead'    => __( 'DevStudio designs and builds websites, platforms and intelligent tools that help teams work better and reach more people.', 'devstudio' ),
				'id'      => 'introduction-title',
			)
		);
		?>

		<ul class="introduction__pillars">
			<?php foreach ( $devstudio_pillars as $devstudio_pillar ) : ?>
				<li class="introduction__pillar">
					<?php devstudio_the_icon( $devstudio_pillar[0] ); ?>
					<span><?php echo esc_html( $devstudio_pillar[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
/**
 * Section: Studio profile — who DevStudio is and its focus areas.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

$devstudio_focus_areas = array(
	array( 'code', __( 'Web development', 'devstudio' ) ),
	array( 'layers', __( 'Digital solutions', 'devstudio' ) ),
	array( 'sparkles', __( 'Artificial intelligence', 'devstudio' ) ),
	array( 'compass', __( 'Technology & innovation', 'devstudio' ) ),
);
?>
<section class="section studio-profile" aria-labelledby="studio-profile-title">
	<div class="container studio-profile__inner">
		<div class="studio-profile__intro">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Who we are', 'devstudio' ),
				'title'   => __( 'A digital studio for the AI era', 'devstudio' ),
				'lead'    => __( 'DevStudio designs and builds websites, platforms and intelligent tools that help teams work better and reach more people.', 'devstudio' ),
				'id'      => 'studio-profile-title',
			)
		);
		?>
		<p class="studio-profile__more">
			<a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">
				<?php esc_html_e( 'More about DevStudio', 'devstudio' ); ?>
				<?php devstudio_the_icon( 'arrow-right' ); ?>
			</a>
		</p>
		</div>

		<ul class="studio-profile__focus-list">
			<?php foreach ( $devstudio_focus_areas as $devstudio_focus_area ) : ?>
				<li class="studio-profile__focus-item">
					<?php devstudio_the_icon( $devstudio_focus_area[0] ); ?>
					<span><?php echo esc_html( $devstudio_focus_area[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

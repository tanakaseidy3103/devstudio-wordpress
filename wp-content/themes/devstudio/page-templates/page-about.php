<?php
/**
 * Template Name: About
 *
 * Company introduction, mission, vision and values.
 * The page content (editor) is shown first, then structured sections.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_values = array(
	array( __( 'Mission', 'devstudio' ), __( 'Help businesses grow with digital products that are useful, fast and accessible.', 'devstudio' ) ),
	array( __( 'Vision', 'devstudio' ), __( 'Be a trusted partner for teams adopting modern web and AI technologies.', 'devstudio' ) ),
	array( __( 'Values', 'devstudio' ), __( 'Clarity, craftsmanship, honesty and continuous learning.', 'devstudio' ) ),
);

while ( have_posts() ) :
	the_post();
	?>
	<section class="section page-intro" aria-labelledby="page-title">
		<div class="container container--narrow">
			<?php the_title( '<h1 id="page-title" class="page-header__title">', '</h1>' ); ?>
			<div class="entry-content"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
?>

<section class="section studio-values" aria-labelledby="values-title">
	<div class="container">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Our foundation', 'devstudio' ),
				'title'   => __( 'Mission, vision and values', 'devstudio' ),
				'id'      => 'values-title',
			)
		);
		?>
		<div class="grid grid--3">
			<?php foreach ( $devstudio_values as $devstudio_value ) : ?>
				<article class="card">
					<h3 class="card__title"><?php echo esc_html( $devstudio_value[0] ); ?></h3>
					<p class="card__text"><?php echo esc_html( $devstudio_value[1] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/sections/workflow-steps' );
get_template_part( 'template-parts/sections/contact-invitation' );

get_footer();

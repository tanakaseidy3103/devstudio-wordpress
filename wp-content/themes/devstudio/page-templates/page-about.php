<?php
/**
 * Template Name: About
 *
 * Studio introduction (page content), mission / vision / values, working
 * principles, technology stack, process and contact invitation.
 * The stack lists only technologies used in the published projects.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

$devstudio_values = array(
	array( 'compass', __( 'Mission', 'devstudio' ), __( 'Help businesses grow with digital products that are useful, fast and accessible.', 'devstudio' ) ),
	array( 'sparkles', __( 'Vision', 'devstudio' ), __( 'Be a trusted partner for teams adopting modern web and AI technologies.', 'devstudio' ) ),
	array( 'layers', __( 'Values', 'devstudio' ), __( 'Clarity, craftsmanship, honesty and continuous learning.', 'devstudio' ) ),
);

$devstudio_principles = array(
	array( __( 'Quality with evidence', 'devstudio' ), __( 'Features are covered by automated tests, and "done" means verified — not just written.', 'devstudio' ) ),
	array( __( 'Accessible by default', 'devstudio' ), __( 'Semantic HTML, keyboard navigation and readable Japanese typography from the first version.', 'devstudio' ) ),
	array( __( 'Easy to maintain', 'devstudio' ), __( 'Content is edited in the CMS, code follows WordPress standards, and decisions are documented.', 'devstudio' ) ),
	array( __( 'Honest communication', 'devstudio' ), __( 'Clear about what is finished, what is not, and what is fictional on this site.', 'devstudio' ) ),
);

$devstudio_stack = array(
	__( 'Front end', 'devstudio' )      => array( 'HTML', 'SCSS', 'JavaScript', 'TypeScript', 'React', 'Next.js' ),
	__( 'Back end', 'devstudio' )       => array( 'PHP', 'WordPress', 'Laravel', 'Python', 'FastAPI' ),
	__( 'Data & infrastructure', 'devstudio' ) => array( 'MySQL / MariaDB', 'PostgreSQL', 'Docker', 'AWS', 'Terraform' ),
	__( 'Testing & tools', 'devstudio' ) => array( 'Playwright', 'pytest', 'Vitest', 'Git / GitHub', 'Figma' ),
);

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/components/page-header',
		null,
		array(
			'eyebrow' => __( 'About', 'devstudio' ),
			'title'   => get_the_title(),
			'lead'    => has_excerpt() ? get_the_excerpt() : '',
		)
	);
	?>
	<section class="section section--compact about-story" aria-label="<?php esc_attr_e( 'Studio introduction', 'devstudio' ); ?>">
		<div class="container entry-content about-story__body">
			<?php the_content(); ?>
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
				<article class="card studio-values__card">
					<span class="service-card__icon"><?php devstudio_the_icon( $devstudio_value[0] ); ?></span>
					<h3 class="card__title"><?php echo esc_html( $devstudio_value[1] ); ?></h3>
					<p class="card__text"><?php echo esc_html( $devstudio_value[2] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section about-principles" aria-labelledby="principles-title">
	<div class="container about-principles__inner">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'How we work', 'devstudio' ),
				'title'   => __( 'What we care about', 'devstudio' ),
				'id'      => 'principles-title',
			)
		);
		?>
		<dl class="about-principles__list">
			<?php foreach ( $devstudio_principles as $devstudio_principle ) : ?>
				<div class="about-principles__item">
					<dt><?php devstudio_the_icon( 'check' ); ?><?php echo esc_html( $devstudio_principle[0] ); ?></dt>
					<dd><?php echo esc_html( $devstudio_principle[1] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section class="section about-stack" aria-labelledby="stack-title">
	<div class="container">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'Technology', 'devstudio' ),
				'title'   => __( 'Technologies used in the projects', 'devstudio' ),
				'lead'    => __( 'Every technology listed here is used in at least one of the projects on this site.', 'devstudio' ),
				'id'      => 'stack-title',
			)
		);
		?>
		<div class="about-stack__grid">
			<?php foreach ( $devstudio_stack as $devstudio_group => $devstudio_items ) : ?>
				<div class="about-stack__group">
					<h3 class="about-stack__title"><?php echo esc_html( $devstudio_group ); ?></h3>
					<ul class="tech-list">
						<?php foreach ( $devstudio_items as $devstudio_item ) : ?>
							<li class="tech-list__item"><?php echo esc_html( $devstudio_item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/sections/workflow-steps' );
get_template_part( 'template-parts/sections/contact-invitation' );

get_footer();

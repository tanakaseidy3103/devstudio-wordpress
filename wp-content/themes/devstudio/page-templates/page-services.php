<?php
/**
 * Template Name: Services
 *
 * One section per service (anchor #service-{slug}, linked from the Home
 * page and the footer) with what is included and typical technologies,
 * then the process, an FAQ (native <details>, no JavaScript) and the
 * contact invitation.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Details per service slug (see devstudio_get_services()).
$devstudio_details = array(
	'web-development'        => array(
		'includes' => array(
			__( 'Corporate and service websites', 'devstudio' ),
			__( 'Custom WordPress themes without page builders', 'devstudio' ),
			__( 'Web applications and admin screens', 'devstudio' ),
			__( 'Performance and accessibility improvements', 'devstudio' ),
		),
		'stack'    => array( 'WordPress', 'PHP', 'Laravel', 'JavaScript', 'TypeScript', 'React' ),
	),
	'ui-ux-design'           => array(
		'includes' => array(
			__( 'Information architecture and wireframes', 'devstudio' ),
			__( 'Design systems in Figma', 'devstudio' ),
			__( 'Responsive layouts for desktop, tablet and mobile', 'devstudio' ),
			__( 'Readable Japanese typography', 'devstudio' ),
		),
		'stack'    => array( 'Figma', 'HTML', 'SCSS' ),
	),
	'ai-solutions'           => array(
		'includes' => array(
			__( 'Prototypes of AI assistants and agents', 'devstudio' ),
			__( 'Local language models (no data sent to external APIs)', 'devstudio' ),
			__( 'Validation of model output before it is used', 'devstudio' ),
		),
		'stack'    => array( 'Python', 'FastAPI', 'Ollama', 'Docker' ),
	),
	'digital-transformation' => array(
		'includes' => array(
			__( 'Replacing manual work with simple business tools', 'devstudio' ),
			__( 'Content management that staff can update themselves', 'devstudio' ),
			__( 'Cloud architecture design and infrastructure as code', 'devstudio' ),
		),
		'stack'    => array( 'AWS', 'Terraform', 'MySQL / MariaDB', 'PostgreSQL' ),
	),
);

$devstudio_faq = array(
	array( __( 'Is DevStudio a real company?', 'devstudio' ), __( 'No. DevStudio is the fictional agency of this portfolio site. The personal projects are real and published on GitHub; the demo case studies are fictional.', 'devstudio' ) ),
	array( __( 'Can I update the content myself?', 'devstudio' ), __( 'Yes. Pages, blog posts and portfolio projects — including their technologies, links and screenshots — are edited in the WordPress admin, without touching code.', 'devstudio' ) ),
	array( __( 'How is quality checked?', 'devstudio' ), __( 'With automated PHP integration tests and Playwright end-to-end tests that cover the main pages, the portfolio, the navigation and the admin screens.', 'devstudio' ) ),
);

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/components/page-header',
		null,
		array(
			'eyebrow' => __( 'Services', 'devstudio' ),
			'title'   => get_the_title(),
			'lead'    => has_excerpt() ? get_the_excerpt() : '',
		)
	);

	if ( trim( get_the_content() ) ) :
		?>
		<div class="container entry-content about-story__body"><?php the_content(); ?></div>
		<?php
	endif;
endwhile;
?>

<section class="section service-details" aria-label="<?php esc_attr_e( 'Service details', 'devstudio' ); ?>">
	<div class="container service-details__list">
		<?php foreach ( devstudio_get_services() as $devstudio_index => $devstudio_service ) : ?>
			<?php $devstudio_detail = $devstudio_details[ $devstudio_service['slug'] ] ?? array( 'includes' => array(), 'stack' => array() ); ?>
			<article id="<?php echo esc_attr( 'service-' . $devstudio_service['slug'] ); ?>" class="service-detail" aria-labelledby="<?php echo esc_attr( 'service-title-' . $devstudio_service['slug'] ); ?>">
				<div class="service-detail__intro">
					<span class="service-detail__number text-gradient" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $devstudio_index + 1 ) ); ?></span>
					<span class="service-card__icon"><?php devstudio_the_icon( $devstudio_service['icon'] ); ?></span>
					<h2 id="<?php echo esc_attr( 'service-title-' . $devstudio_service['slug'] ); ?>" class="service-detail__title"><?php echo esc_html( $devstudio_service['title'] ); ?></h2>
					<p class="service-detail__text"><?php echo esc_html( $devstudio_service['description'] ); ?></p>
				</div>

				<div class="service-detail__body">
					<?php if ( $devstudio_detail['includes'] ) : ?>
						<h3 class="service-detail__label"><?php esc_html_e( 'What is included', 'devstudio' ); ?></h3>
						<ul class="service-detail__includes">
							<?php foreach ( $devstudio_detail['includes'] as $devstudio_item ) : ?>
								<li><?php devstudio_the_icon( 'check' ); ?><?php echo esc_html( $devstudio_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $devstudio_detail['stack'] ) : ?>
						<h3 class="service-detail__label"><?php esc_html_e( 'Typical technologies', 'devstudio' ); ?></h3>
						<ul class="tech-list">
							<?php foreach ( $devstudio_detail['stack'] as $devstudio_item ) : ?>
								<li class="tech-list__item"><?php echo esc_html( $devstudio_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<?php get_template_part( 'template-parts/sections/workflow-steps' ); ?>

<section class="section service-faq" aria-labelledby="faq-title">
	<div class="container container--narrow">
		<?php
		devstudio_section_heading(
			array(
				'eyebrow' => __( 'FAQ', 'devstudio' ),
				'title'   => __( 'Frequently asked questions', 'devstudio' ),
				'id'      => 'faq-title',
			)
		);
		?>
		<div class="service-faq__list">
			<?php foreach ( $devstudio_faq as $devstudio_item ) : ?>
				<details class="service-faq__item">
					<summary><?php echo esc_html( $devstudio_item[0] ); ?></summary>
					<p><?php echo esc_html( $devstudio_item[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/sections/testimonials' );
get_template_part( 'template-parts/sections/contact-invitation' );

get_footer();

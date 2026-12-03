<?php
/**
 * Template Name: Services
 *
 * Service cards, editor content, testimonials and CTA.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

get_header();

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

get_template_part( 'template-parts/sections/service-overview' );
get_template_part( 'template-parts/sections/workflow-steps' );
get_template_part( 'template-parts/sections/testimonials' );
get_template_part( 'template-parts/sections/contact-invitation' );

get_footer();

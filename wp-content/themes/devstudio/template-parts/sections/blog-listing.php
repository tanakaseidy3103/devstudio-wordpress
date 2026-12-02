<?php
/**
 * Section: blog listing (page header, category links, post grid,
 * pagination, empty state). Used by home.php and archive.php with the
 * main query.
 *
 * @package DevStudio
 *
 * @var array $args {
 *     @type string $title        Page title (h1).
 *     @type string $lead         Optional introduction.
 *     @type int    $current_term Active category ID, 0 for all posts.
 * }
 */

defined( 'ABSPATH' ) || exit;

$devstudio_blog = wp_parse_args(
	$args,
	array(
		'title'        => __( 'Blog', 'devstudio' ),
		'lead'         => '',
		'current_term' => 0,
	)
);

$devstudio_posts_page = (int) get_option( 'page_for_posts' );
$devstudio_blog_url   = $devstudio_posts_page ? get_permalink( $devstudio_posts_page ) : home_url( '/' );
$devstudio_categories = get_categories( array( 'hide_empty' => true ) );

get_template_part(
	'template-parts/components/page-header',
	null,
	array(
		'eyebrow' => __( 'Blog', 'devstudio' ),
		'title'   => $devstudio_blog['title'],
		'lead'    => $devstudio_blog['lead'],
	)
);
?>
<section class="section section--compact blog-listing" aria-label="<?php esc_attr_e( 'Articles', 'devstudio' ); ?>">
	<div class="container">
		<?php if ( count( $devstudio_categories ) > 1 || $devstudio_blog['current_term'] ) : ?>
			<nav class="filter-nav" aria-label="<?php esc_attr_e( 'Blog categories', 'devstudio' ); ?>">
				<ul class="filter-nav__list">
					<li>
						<a class="filter-nav__link" href="<?php echo esc_url( $devstudio_blog_url ); ?>"<?php echo $devstudio_blog['current_term'] ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All', 'devstudio' ); ?></a>
					</li>
					<?php foreach ( $devstudio_categories as $devstudio_category ) : ?>
						<li>
							<a class="filter-nav__link" href="<?php echo esc_url( get_category_link( $devstudio_category ) ); ?>"<?php echo $devstudio_category->term_id === $devstudio_blog['current_term'] ? ' aria-current="page"' : ''; ?>>
								<?php echo esc_html( $devstudio_category->name ); ?>
								<span class="filter-nav__count" aria-hidden="true"><?php echo esc_html( number_format_i18n( $devstudio_category->count ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/blog-card' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text'          => __( 'Previous', 'devstudio' ),
					'next_text'          => __( 'Next', 'devstudio' ),
					'screen_reader_text' => __( 'Articles pagination', 'devstudio' ),
				)
			);
			?>
		<?php else : ?>
			<?php
			get_template_part(
				'template-parts/components/empty-state',
				null,
				array(
					'title'        => __( 'No articles published yet.', 'devstudio' ),
					'action_url'   => $devstudio_blog['current_term'] ? $devstudio_blog_url : '',
					'action_label' => $devstudio_blog['current_term'] ? __( 'All articles', 'devstudio' ) : '',
				)
			);
			?>
		<?php endif; ?>
	</div>
</section>

<?php
/**
 * Template helpers and static section content.
 *
 * Static arrays (services, process) keep templates free of copy.
 * They can later be replaced by Customizer settings or CPTs without
 * touching the templates that consume them.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Services shown on the Home and Services pages.
 *
 * @return array[] List of [ slug, icon, title, description ]. The slug is the
 *                 anchor of the service on the Services page.
 */
function devstudio_get_services() {
	return array(
		array(
			'slug'        => 'web-development',
			'icon'        => 'code',
			'title'       => __( 'Web Development', 'devstudio' ),
			'description' => __( 'Fast, accessible and scalable websites and web apps built with modern technologies.', 'devstudio' ),
		),
		array(
			'slug'        => 'ui-ux-design',
			'icon'        => 'pen',
			'title'       => __( 'UI/UX Design', 'devstudio' ),
			'description' => __( 'Interfaces designed around real users, with clear hierarchy and consistent design systems.', 'devstudio' ),
		),
		array(
			'slug'        => 'ai-solutions',
			'icon'        => 'sparkles',
			'title'       => __( 'AI Solutions', 'devstudio' ),
			'description' => __( 'Practical AI features — assistants, automation and smart search — integrated into your product.', 'devstudio' ),
		),
		array(
			'slug'        => 'digital-transformation',
			'icon'        => 'chart',
			'title'       => __( 'Digital Transformation', 'devstudio' ),
			'description' => __( 'Modernizing processes and platforms so teams can move faster with less friction.', 'devstudio' ),
		),
	);
}

/**
 * Work process steps.
 *
 * @return array[] List of [ title, description ].
 */
function devstudio_get_process_steps() {
	return array(
		array(
			'title'       => __( 'Discovery', 'devstudio' ),
			'description' => __( 'We learn your goals, users and constraints, and define what success looks like.', 'devstudio' ),
		),
		array(
			'title'       => __( 'Strategy', 'devstudio' ),
			'description' => __( 'We plan the architecture, content and roadmap before writing a single line of code.', 'devstudio' ),
		),
		array(
			'title'       => __( 'Development', 'devstudio' ),
			'description' => __( 'We design and build in short iterations, testing quality, accessibility and performance.', 'devstudio' ),
		),
		array(
			'title'       => __( 'Launch', 'devstudio' ),
			'description' => __( 'We deploy, monitor and keep improving the product after it goes live.', 'devstudio' ),
		),
	);
}

/**
 * Inline SVG icons (24×24, 2px stroke) — same set as the Figma design system.
 *
 * @param string $name Icon name.
 * @param string $class Extra CSS class.
 * @return string SVG markup (static, trusted).
 */
function devstudio_icon( $name, $class = '' ) {
	$paths = array(
		'arrow-right' => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
		'arrow-up-right' => '<path d="M7 17L17 7"/><path d="M8 7h9v9"/>',
		'code'        => '<path d="M16 18l6-6-6-6"/><path d="M8 6l-6 6 6 6"/>',
		'layers'      => '<path d="M12 2l10 5-10 5L2 7z"/><path d="M2 12l10 5 10-5"/><path d="M2 17l10 5 10-5"/>',
		'pen'         => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/>',
		'sparkles'    => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 3v4"/><path d="M21 5h-4"/><path d="M5 17v4"/><path d="M7 19H3"/>',
		'compass'     => '<circle cx="12" cy="12" r="10"/><path d="M16.24 7.76l-2.12 6.36-6.36 2.12 2.12-6.36z"/>',
		'chart'       => '<path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/>',
		'mail'        => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/>',
		'menu'        => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
		'close'       => '<path d="M18 6L6 18"/><path d="M6 6l12 12"/>',
		'check'       => '<path d="M20 6L9 17l-5-5"/>',
		'github'      => '<path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="icon icon--%1$s %2$s" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		esc_attr( $class ),
		$paths[ $name ]
	);
}

/**
 * Allowed SVG tags for wp_kses when echoing devstudio_icon().
 *
 * @return array
 */
function devstudio_svg_allowed_html() {
	$common = array(
		'd'               => true,
		'cx'              => true,
		'cy'              => true,
		'r'               => true,
		'x'               => true,
		'y'               => true,
		'rx'              => true,
		'width'           => true,
		'height'          => true,
	);

	return array(
		'svg'    => array(
			'class'           => true,
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
		),
		'path'   => $common,
		'circle' => $common,
		'rect'   => $common,
	);
}

/**
 * Echo an icon safely.
 *
 * @param string $name  Icon name.
 * @param string $class Extra CSS class.
 */
function devstudio_the_icon( $name, $class = '' ) {
	echo wp_kses( devstudio_icon( $name, $class ), devstudio_svg_allowed_html() );
}

/**
 * Section heading: eyebrow, title and optional lead paragraph.
 *
 * @param array $args {
 *     @type string $eyebrow Small uppercase label.
 *     @type string $title   Section title (required).
 *     @type string $lead    Optional paragraph.
 *     @type string $id      Optional id for aria-labelledby.
 *     @type string $tag     Heading tag, default h2.
 * }
 */
function devstudio_section_heading( array $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'eyebrow' => '',
			'title'   => '',
			'lead'    => '',
			'id'      => '',
			'tag'     => 'h2',
		)
	);

	$tag = in_array( $args['tag'], array( 'h1', 'h2', 'h3' ), true ) ? $args['tag'] : 'h2';

	echo '<header class="section-heading">';

	if ( $args['eyebrow'] ) {
		echo '<p class="section-heading__eyebrow">' . esc_html( $args['eyebrow'] ) . '</p>';
	}

	printf(
		'<%1$s class="section-heading__title"%2$s>%3$s</%1$s>',
		tag_escape( $tag ),
		$args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : '',
		esc_html( $args['title'] )
	);

	if ( $args['lead'] ) {
		echo '<p class="section-heading__lead">' . esc_html( $args['lead'] ) . '</p>';
	}

	echo '</header>';
}

/**
 * Whether a project/testimonial is marked as fictional demo content.
 *
 * @param int|null $post_id Post ID, current post by default.
 * @return bool
 */
function devstudio_is_demo( $post_id = null ) {
	return (bool) get_post_meta( $post_id ? $post_id : get_the_ID(), '_ds_is_demo', true );
}

/**
 * Echo the "Demo" badge used on fictional content.
 *
 * @param string $label Badge text.
 */
function devstudio_demo_badge( $label = '' ) {
	printf(
		'<span class="badge badge--demo">%s</span>',
		esc_html( $label ? $label : __( 'Demo content', 'devstudio' ) )
	);
}

/**
 * Post date + reading time meta line.
 */
function devstudio_post_meta() {
	$minutes = devstudio_reading_minutes( get_the_content() );

	printf(
		'<time datetime="%1$s">%2$s</time> <span aria-hidden="true">·</span> %3$s',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes. */
		esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'devstudio' ), $minutes ) )
	);
}

/**
 * Estimated reading time in minutes, for Japanese and Latin text.
 *
 * str_word_count() cannot count Japanese (no spaces between words), so
 * Japanese characters are counted separately (~500 per minute) and the
 * remaining Latin words at ~220 words per minute.
 *
 * @param string $content Post content (HTML).
 * @return int At least 1.
 */
function devstudio_reading_minutes( $content ) {
	$text     = wp_strip_all_tags( strip_shortcodes( (string) $content ) );
	$japanese = preg_match_all( '/[\p{Han}\p{Hiragana}\p{Katakana}ー]/u', $text );
	$latin    = str_word_count( (string) preg_replace( '/[^\x00-\x7F]+/u', ' ', $text ) );

	return max( 1, (int) ceil( $japanese / 500 + $latin / 220 ) );
}

/**
 * Related posts: same categories, excluding the current post.
 *
 * @param int $post_id Current post ID.
 * @param int $count   Number of posts.
 * @return WP_Query
 */
function devstudio_get_related_posts( $post_id, $count = 3 ) {
	return new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => absint( $count ),
			'post__not_in'        => array( absint( $post_id ) ),
			'category__in'        => wp_get_post_categories( $post_id ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Fallback for the primary menu when no menu is assigned yet:
 * lists the main pages so the header is never empty.
 */
function devstudio_primary_menu_fallback() {
	$links = array(
		home_url( '/' )          => __( 'Home', 'devstudio' ),
		home_url( '/about/' )    => __( 'About', 'devstudio' ),
		home_url( '/services/' ) => __( 'Services', 'devstudio' ),
		devstudio_get_portfolio_url() => __( 'Portfolio', 'devstudio' ),
		home_url( '/blog/' )     => __( 'Blog', 'devstudio' ),
	);

	echo '<ul id="primary-menu" class="site-nav__list">';
	foreach ( $links as $url => $label ) {
		printf( '<li class="site-nav__item"><a class="site-nav__link" href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * URL of one service on the Services page.
 *
 * @param string $slug Service slug.
 * @return string
 */
function devstudio_get_service_url( $slug ) {
	return home_url( '/services/#service-' . sanitize_title( $slug ) );
}

/*
 * Archive titles are shown as page headings with their own eyebrow, so the
 * "Category:" style prefix is redundant.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Mark the right parent menu item as current.
 *
 * WordPress adds "current_page_parent" to the Posts page item on every
 * non-page view, so "Blog" was highlighted on projects, search results
 * and the 404 page. Project views mark the Portfolio page instead.
 *
 * @param string[] $classes Menu item classes.
 * @param WP_Post  $item    Menu item.
 * @return string[]
 */
function devstudio_blog_menu_item_classes( $classes, $item ) {
	$is_blog_view = is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_date() || is_author();

	if ( ! $is_blog_view && (int) $item->object_id === (int) get_option( 'page_for_posts' ) ) {
		$classes = array_diff( $classes, array( 'current_page_parent' ) );
	}

	$is_project_view = is_singular( 'ds_project' ) || is_tax( 'ds_project_category' );

	if ( $is_project_view && (int) $item->object_id === devstudio_get_portfolio_page_id() ) {
		$classes[] = 'current_page_parent';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'devstudio_blog_menu_item_classes', 10, 2 );

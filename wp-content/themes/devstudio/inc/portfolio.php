<?php
/**
 * Portfolio front-end logic: ordering, URLs, data access and schema migration.
 *
 * URL map (all kept from the first version):
 *   /portfolio/                   Page using the "Portfolio" template — canonical listing.
 *   /projects/                    CPT archive — 301 to /portfolio/ when that page exists.
 *   /project-category/{slug}/     Category archive (filter target without JavaScript).
 *   /projects/{slug}/             Single project.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schema version of the project meta. Bump when a migration is added.
 */
const DEVSTUDIO_PROJECT_SCHEMA = 3;

/**
 * Number of projects per listing page.
 */
const DEVSTUDIO_PROJECTS_PER_PAGE = 9;

/**
 * Ordering shared by every project listing:
 * featured first, then newest completion date, then newest publish date.
 *
 * Named meta clauses inner-join on _ds_featured and _ds_completion_date,
 * which is why every project is guaranteed to have both rows
 * (see devstudio_project_meta_defaults() and the migration below).
 *
 * @param string $type Optional project type ("personal" or "demo") to restrict to.
 * @return array WP_Query arguments.
 */
function devstudio_project_order_args( $type = '' ) {
	$args = array(
		'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small table, needed for ordering.
			'relation'     => 'AND',
			'ds_featured'  => array(
				'key'  => '_ds_featured',
				'type' => 'NUMERIC',
			),
			'ds_completed' => array(
				'key'  => '_ds_completion_date',
				'type' => 'CHAR',
			),
		),
		'orderby'    => array(
			'ds_featured'  => 'DESC',
			'ds_completed' => 'DESC',
			'date'         => 'DESC',
			'ID'           => 'DESC',
		),
	);

	if ( $type && array_key_exists( $type, devstudio_project_types() ) ) {
		$args['meta_query']['ds_type'] = array(
			'key'   => '_ds_project_type',
			'value' => $type,
		);
	}

	return $args;
}

/**
 * Build a project query.
 *
 * @param array $args Extra WP_Query arguments, plus "project_type"
 *                    ("personal" or "demo") to restrict the type.
 * @return WP_Query
 */
function devstudio_get_projects_query( array $args = array() ) {
	$type = $args['project_type'] ?? '';
	unset( $args['project_type'] );

	return new WP_Query(
		array_merge(
			array(
				'post_type'           => 'ds_project',
				'post_status'         => 'publish',
				'posts_per_page'      => DEVSTUDIO_PROJECTS_PER_PAGE,
				'ignore_sticky_posts' => true,
			),
			devstudio_project_order_args( $type ),
			$args
		)
	);
}

/**
 * Apply the shared ordering and page size to project archives.
 *
 * The paginated listing only holds demo projects: personal projects are
 * rendered in their own section (see portfolio-personal.php), so real
 * work and fictional case studies are never mixed in one grid.
 *
 * @param WP_Query $query Main query.
 */
function devstudio_project_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'ds_project' ) || $query->is_tax( 'ds_project_category' ) ) {
		$query->set( 'posts_per_page', DEVSTUDIO_PROJECTS_PER_PAGE );

		foreach ( devstudio_project_order_args( 'demo' ) as $key => $value ) {
			$query->set( $key, $value );
		}
	}
}
add_action( 'pre_get_posts', 'devstudio_project_archive_query' );

/**
 * ID of the published page that uses the Portfolio template (0 if none).
 *
 * @return int
 */
function devstudio_get_portfolio_page_id() {
	static $page_id = null;

	if ( null === $page_id ) {
		$pages   = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => 'page-templates/page-portfolio.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);
		$page_id = $pages ? (int) $pages[0] : 0;
	}

	return $page_id;
}

/**
 * URL of the full project listing.
 *
 * @return string
 */
function devstudio_get_portfolio_url() {
	$page_id = devstudio_get_portfolio_page_id();

	return $page_id ? get_permalink( $page_id ) : get_post_type_archive_link( 'ds_project' );
}

/**
 * Keep a single canonical listing: /projects/ → Portfolio page (301).
 * Pagination is preserved; feeds are left alone.
 */
function devstudio_redirect_project_archive() {
	if ( ! is_post_type_archive( 'ds_project' ) || is_feed() || ! devstudio_get_portfolio_page_id() ) {
		return;
	}

	$url   = devstudio_get_portfolio_url();
	$paged = absint( get_query_var( 'paged' ) );

	if ( $paged > 1 ) {
		$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' );
	}

	wp_safe_redirect( $url, 301 );
	exit;
}
add_action( 'template_redirect', 'devstudio_redirect_project_archive' );

/**
 * Human-readable completion date ("March 2026"), falling back to the
 * legacy year field of the first version.
 *
 * @param int|null $post_id Post ID.
 * @return string Empty when unknown.
 */
function devstudio_get_project_completion_label( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$date    = (string) get_post_meta( $post_id, '_ds_completion_date', true );

	if ( $date ) {
		$timestamp = strtotime( $date . ' 12:00:00 UTC' );
		/* translators: Date format for project completion, see https://www.php.net/manual/datetime.format.php */
		return $timestamp ? wp_date( __( 'F Y', 'devstudio' ), $timestamp, new DateTimeZone( 'UTC' ) ) : '';
	}

	$year = absint( get_post_meta( $post_id, '_ds_year', true ) );

	return $year ? (string) $year : '';
}

/**
 * Project period, e.g. "2026年10月 – 2026年11月" or "2026年10月 –" while
 * ongoing. Falls back to the completion label when no start date is set.
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function devstudio_get_project_period_label( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$start   = (string) get_post_meta( $post_id, '_ds_period_start', true );
	$end     = devstudio_get_project_completion_label( $post_id );

	if ( ! $start ) {
		return $end;
	}

	/* translators: Date format for project completion, see https://www.php.net/manual/datetime.format.php */
	$start = wp_date( __( 'F Y', 'devstudio' ), strtotime( $start . ' 12:00:00 UTC' ), new DateTimeZone( 'UTC' ) );

	/* translators: 1: start month, 2: end month (empty while the project is ongoing). */
	return trim( sprintf( __( '%1$s – %2$s', 'devstudio' ), $start, $end ) );
}

/**
 * All display data of a project, normalized for templates.
 * Missing optional values are empty strings / arrays, never null.
 *
 * @param int|null $post_id Post ID.
 * @return array
 */
function devstudio_get_project( $post_id = null ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$statuses = devstudio_project_statuses();
	$status   = (string) get_post_meta( $post_id, '_ds_status', true );
	$type     = (string) get_post_meta( $post_id, '_ds_project_type', true );
	$type     = array_key_exists( $type, devstudio_project_types() ) ? $type : ( devstudio_is_demo( $post_id ) ? 'demo' : 'personal' );

	$categories   = get_the_terms( $post_id, 'ds_project_category' );
	$technologies = get_the_terms( $post_id, 'ds_project_technology' );
	$gallery      = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_ds_gallery', true ) ) ) );

	return array(
		'client'          => (string) get_post_meta( $post_id, '_ds_client', true ),
		'role'            => (string) get_post_meta( $post_id, '_ds_project_role', true ),
		'status'          => isset( $statuses[ $status ] ) ? $status : '',
		'status_label'    => $statuses[ $status ] ?? '',
		'completed'       => (string) get_post_meta( $post_id, '_ds_completion_date', true ),
		'completed_label' => devstudio_get_project_completion_label( $post_id ),
		'github_url'      => (string) get_post_meta( $post_id, '_ds_github_url', true ),
		'demo_url'        => (string) get_post_meta( $post_id, '_ds_project_url', true ),
		'gallery'         => array_values( array_filter( $gallery, 'wp_attachment_is_image' ) ),
		'categories'      => ( $categories && ! is_wp_error( $categories ) ) ? $categories : array(),
		'technologies'    => ( $technologies && ! is_wp_error( $technologies ) ) ? $technologies : array(),
		'featured'        => (bool) get_post_meta( $post_id, '_ds_featured', true ),
		'type'            => $type,
		'demo'            => 'demo' === $type,
		'period_label'    => devstudio_get_project_period_label( $post_id ),
		'case_study'      => array_filter(
			array(
				__( 'Problem and objective', 'devstudio' )           => (string) get_post_meta( $post_id, '_ds_case_problem', true ),
				__( 'Architecture and implementation', 'devstudio' ) => (string) get_post_meta( $post_id, '_ds_case_solution', true ),
				__( 'My contribution', 'devstudio' )                 => (string) get_post_meta( $post_id, '_ds_case_contribution', true ),
				__( 'Challenges and solutions', 'devstudio' )        => (string) get_post_meta( $post_id, '_ds_case_challenges', true ),
			)
		),
	);
}

/**
 * Projects sharing a category with the given project.
 *
 * @param int $post_id Current project.
 * @param int $count   Number of projects.
 * @return WP_Query
 */
function devstudio_get_related_projects( $post_id, $count = 3 ) {
	$term_ids = wp_get_post_terms( $post_id, 'ds_project_category', array( 'fields' => 'ids' ) );

	$args = array(
		'posts_per_page' => absint( $count ),
		'post__not_in'   => array( absint( $post_id ) ),
		'no_found_rows'  => true,
	);

	if ( $term_ids && ! is_wp_error( $term_ids ) ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'ds_project_category',
				'terms'    => $term_ids,
			),
		);
	}

	return devstudio_get_projects_query( $args );
}

/**
 * Upgrade stored project data to the current schema.
 *
 * v2: every project gets rows for all fields (needed by the ordering
 * meta_query). Existing values, including legacy _ds_year, are untouched.
 * v3: the project type is derived from the legacy demo flag
 * (_ds_is_demo = 0 → personal), before defaults are added.
 *
 * Runs once per schema version, on the first request after an update.
 */
function devstudio_migrate_projects() {
	if ( (int) get_option( 'devstudio_project_schema', 1 ) >= DEVSTUDIO_PROJECT_SCHEMA ) {
		return;
	}

	$ids = get_posts(
		array(
			'post_type'      => 'ds_project',
			'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $ids as $post_id ) {
		if ( ! metadata_exists( 'post', $post_id, '_ds_project_type' ) && metadata_exists( 'post', $post_id, '_ds_is_demo' ) ) {
			add_post_meta( $post_id, '_ds_project_type', get_post_meta( $post_id, '_ds_is_demo', true ) ? 'demo' : 'personal', true );
		}
		devstudio_ensure_meta_defaults( $post_id, devstudio_project_fields() );
	}

	update_option( 'devstudio_project_schema', DEVSTUDIO_PROJECT_SCHEMA, true );
}
add_action( 'init', 'devstudio_migrate_projects', 20 );

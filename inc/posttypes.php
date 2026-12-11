<?php
/**
 * Custom Post Types Registration
 *
 * Duplicate one of the register_post_type() calls below (commented out) as
 * a starting point for a new post type — nothing is registered by default.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom post types for the theme.
 *
 * @return void
 */
function cb_inspired2024_register_post_types() {

	/*
	register_post_type(
		'case_study',
		array(
			'labels'          => array(
				'name'               => 'Case Studies',
				'singular_name'      => 'Case Study',
				'add_new_item'       => 'Add New Case Study',
				'edit_item'          => 'Edit Case Study',
				'new_item'           => 'New Case Study',
				'view_item'          => 'View Case Study',
				'search_items'       => 'Search Case Studies',
				'not_found'          => 'No case studies found',
				'not_found_in_trash' => 'No case studies in trash',
			),
			'has_archive'     => false,
			'public'          => true,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => true,
			'menu_position'   => 26,
			'menu_icon'       => 'dashicons-portfolio',
			'supports'        => array( 'title', 'editor', 'thumbnail' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'rewrite'         => array(
				'slug'       => 'case-studies',
				'with_front' => false,
			),
		)
	);
	*/

	// Portfolio — previously defined in the database by ACF PRO (post_type_663a4060c19f2),
	// now registered in code so it survives ACF being removed.
	register_post_type(
		'portfolio',
		array(
			'labels'       => array(
				'name'               => 'Portfolio',
				'singular_name'      => 'Portfolio',
				'menu_name'          => 'Portfolio',
				'all_items'          => 'All Portfolio',
				'add_new'            => 'Add New Portfolio',
				'add_new_item'       => 'Add New Portfolio',
				'edit_item'          => 'Edit Portfolio',
				'new_item'           => 'New Portfolio',
				'view_item'          => 'View Portfolio',
				'search_items'       => 'Search Portfolio',
				'not_found'          => 'No portfolio found',
				'not_found_in_trash' => 'No portfolio found in Trash',
			),
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array(
				'slug'       => 'portfolio',
				'with_front' => false,
				'feeds'      => false,
				'pages'      => true,
			),
		)
	);

	// The old ACF "gallery" field is plain post meta (serialized array of attachment IDs).
	// Registering it keeps the existing data and exposes it to the editor panel
	// (blocks/_portfolio-gallery).
	register_post_meta(
		'portfolio',
		'gallery',
		array(
			'type'              => 'array',
			'single'            => true,
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'integer' ),
				),
			),
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	// Credits shown in the single portfolio side panel: rows of { label, name, url }.
	register_post_meta(
		'portfolio',
		'panel_credits',
		array(
			'type'              => 'array',
			'single'            => true,
			'sanitize_callback' => function ( $rows ) {
				$out = array();
				foreach ( (array) $rows as $row ) {
					$name = sanitize_text_field( $row['name'] ?? '' );
					if ( '' === $name ) {
						continue;
					}
					$out[] = array(
						'label' => sanitize_text_field( $row['label'] ?? '' ),
						'name'  => $name,
						'url'   => esc_url_raw( $row['url'] ?? '' ),
					);
				}
				return $out;
			},
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'label' => array( 'type' => 'string' ),
							'name'  => array( 'type' => 'string' ),
							'url'   => array( 'type' => 'string' ),
						),
					),
				),
			),
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	// Logos / award badges shown at the top of the single portfolio page's side panel
	// (array of attachment IDs; edited in the "Side panel logos" sidebar panel).
	register_post_meta(
		'portfolio',
		'panel_logos',
		array(
			'type'          => 'array',
			'single'        => true,
			'show_in_rest'  => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'integer' ),
				),
			),
			'auth_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

}
add_action( 'init', 'cb_inspired2024_register_post_types' );

/**
 * Serve page.php for singular views of any custom post type that has no
 * single-{post_type}.php of its own, instead of falling back to the
 * generic single.php. CPT content in this theme is built from the same
 * blocks as pages — single.php's auto-printed <h1>/date and
 * .container/<article> wrapper are built for classic blog posts, not
 * block-built layouts, and would clash with a block's own heading (e.g.
 * CB Hero).
 *
 * Only steps in when WordPress's own template hierarchy has already fallen
 * through to the generic single.php ($template's basename) — a project can
 * still add single-{post_type}.php for a CPT that genuinely needs its own
 * markup and this filter won't touch it. Regular WP posts are untouched
 * too (is_singular( 'post' ) is excluded), so blog posts keep using
 * single.php as normal.
 *
 * @param string $template Template path WordPress would otherwise use.
 * @return string
 */
function cb_inspired2024_use_page_template_for_cpts( $template ) {
	if ( is_singular() && ! is_page() && ! is_singular( 'post' ) && 'single.php' === basename( $template ) ) {
		$page_template = get_query_template( 'page' );

		if ( $page_template ) {
			return $page_template;
		}
	}

	return $template;
}
add_filter( 'template_include', 'cb_inspired2024_use_page_template_for_cpts' );
<?php
/**
 * Site-specific code ported from the Understrap-based theme: Areas taxonomy,
 * areas helper, contact shortcodes, Gravity Forms button markup, Yoast
 * breadcrumb tweak, dashboard widget and login logo.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

/**
 * Areas taxonomy (pages only; hierarchical: county > area).
 *
 * @return void
 */
function cb_register_taxonomies() {
	register_taxonomy(
		'area',
		array( 'page' ),
		array(
			'labels'             => array(
				'name'          => 'Areas',
				'singular_name' => 'Area',
			),
			'public'             => false,
			'publicly_queryable' => false,
			'hierarchical'       => true,
			'show_ui'            => true,
			'show_in_nav_menus'  => false,
			'show_tagcloud'      => false,
			'show_in_quick_edit' => false,
			'show_admin_column'  => false,
			'show_in_rest'       => false,
			'rewrite'            => false,
		)
	);
}
add_action( 'init', 'cb_register_taxonomies' );

/**
 * Instructions shown on the Areas taxonomy admin screen.
 *
 * @return void
 */
function cb_area_taxonomy_instructions() {
	$screen = get_current_screen();
	if ( $screen && 'edit-area' === $screen->id ) {
		?>
		<div class="notice notice-info">
			<p>
				<strong>How Areas Work:</strong><br>
				1. Create hierarchical terms: Parent terms are counties/regions, child terms are specific areas.<br>
				2. Create matching pages under <code>/areas/</code> with slugs matching the term slugs (e.g., <code>/areas/guildford/</code>).<br>
				3. The theme will automatically link areas to pages if a matching page exists. <strong>No need to assign terms to pages.</strong><br>
				4. Areas display on the "Areas We Cover" block—use the hierarchy to organise by county/region.
			</p>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'cb_area_taxonomy_instructions' );


/**
 * Retrieves a child area page by its slug under the 'areas' parent page.
 *
 * @param string $slug The slug of the area page.
 * @return WP_Post|null The area page post object if found, or null if not found.
 */
function cb_get_area_page_by_slug( string $slug ) {
	$parent = get_page_by_path( 'areas' );
	if ( ! $parent ) {
		return null;
	}
	// get_page_by_path with parent context (WordPress doesn't do nested path matching here),
	// so we fetch by path "areas/{$slug}" in one go.
	$page = get_page_by_path( 'areas/' . $slug );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Renders the list of areas covered, grouped by county, using the 'area' taxonomy.
 *
 * Outputs HTML for each county and its areas, linking to area pages if available.
 */
function cb_render_areas_we_cover_from_taxonomy() {
	$counties = get_terms(
		array(
			'taxonomy'   => 'area',
			'parent'	 => 0,
			'hide_empty' => false,
			'orderby'	=> 'name',
			'order'	  => 'ASC',
		)
	);

	if ( is_wp_error( $counties ) || empty( $counties ) ) {
		return;
	}

	foreach ( $counties as $county ) {
		$areas = get_terms(
			array(
				'taxonomy'   => 'area',
				'parent'	 => (int) $county->term_id,
				'hide_empty' => false,
				'orderby'	=> 'name',
				'order'	  => 'ASC',
			)
		);

		echo '<div class="areas__group">';
		// Try to find a page for the county (area title).
		$county_slug = $county->slug;
		$county_page = cb_get_area_page_by_slug( $county_slug );
		echo '<h3 class="h3">';
		if ( $county_page ) {
			echo '<a class="areas__link--h3" href="' . esc_url( get_permalink( $county_page->ID ) ) . '">' . esc_html( $county->name ) . '</a>';
		} else {
			echo esc_html( $county->name );
		}
		echo '</h3>';

		// Show areas if they exist, otherwise just show the county.
		if ( ! is_wp_error( $areas ) && ! empty( $areas ) ) {
			echo '<ul class="areas__list">';

			foreach ( $areas as $term ) {
				$slug = $term->slug; // e.g. "guildford".
				$page = cb_get_area_page_by_slug( $slug );

				echo '<li class="areas__item">';
				if ( $page ) {
					echo '<a class="areas__link" href="' . esc_url( get_permalink( $page->ID ) ) . '">'
					. esc_html( $term->name ) . '</a>';
				} else {
					echo '<span class="areas__text">' . esc_html( $term->name ) . '</span>';
				}
				echo '</li>';
			}

			echo '</ul>';
		}

		echo '</div>';
	}
}

/**
 * Contact shortcodes. Values come from Site-Wide Settings.
 *
 * @param string $key   Settings key holding the phone number.
 * @param string $label Button label.
 * @return string
 */
function cb_inspired2024_phone_btn( $key, $label ) {
	$phone = cb_inspired2024_get_setting( $key );
	if ( ! $phone ) {
		return '';
	}
	return '<a href="tel:' . esc_attr( parse_phone( $phone ) ) . '" class="btn btn-primary">' . get_icon( 'phone' ) . ' ' . esc_html( $label ) . '</a>';
}
add_shortcode( 'phone_emily', fn() => cb_inspired2024_get_setting( 'contact_emily' ) ? '<a href="tel:' . esc_attr( parse_phone( cb_inspired2024_get_setting( 'contact_emily' ) ) ) . '">' . esc_html( cb_inspired2024_get_setting( 'contact_emily' ) ) . '</a>' : '' );
add_shortcode( 'phone_judith', fn() => cb_inspired2024_get_setting( 'contact_judith' ) ? '<a href="tel:' . esc_attr( parse_phone( cb_inspired2024_get_setting( 'contact_judith' ) ) ) . '">' . esc_html( cb_inspired2024_get_setting( 'contact_judith' ) ) . '</a>' : '' );
add_shortcode( 'phone_emily_btn', fn() => cb_inspired2024_phone_btn( 'contact_emily', 'Call Emily' ) );
add_shortcode( 'phone_judith_btn', fn() => cb_inspired2024_phone_btn( 'contact_judith', 'Call Jude' ) );
add_shortcode(
	'email_btn',
	function () {
		$email = cb_inspired2024_get_setting( 'contact_email' );
		return $email ? '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '" class="btn btn-primary">' . get_icon( 'envelope' ) . ' Email Us</a>' : '';
	}
);

/**
 * Yoast breadcrumbs: add "Portfolio" for single portfolio items.
 */
add_filter(
	'wpseo_breadcrumb_links',
	function ( $links ) {
		if ( is_singular( 'portfolio' ) ) {
			array_splice(
				$links,
				1,
				-2,
				array(
					array(
						'url'  => '/portfolio/',
						'text' => 'Portfolio',
					),
				)
			);
		}
		return $links;
	}
);

/**
 * Gravity Forms: change submit input to a button, keeping the attributes.
 *
 * @param string $button_input The original input HTML.
 * @param array  $form         The Gravity Forms form array.
 * @return string
 */
function cb_inspired2024_gf_submit_button( $button_input, $form ) {
	if ( ! preg_match( '/<input([^\/>]*)(\s\/)*>/', $button_input, $button_match ) ) {
		return $button_input;
	}
	$button_atts = str_replace( "value='" . $form['button']['text'] . "' ", '', $button_match[1] );
	return '<button ' . $button_atts . '><span>' . $form['button']['text'] . '</span></button>';
}
add_filter( 'gform_submit_button', 'cb_inspired2024_gf_submit_button', 10, 2 );

/**
 * Chillibyte dashboard widget.
 */
add_action(
	'wp_dashboard_setup',
	function () {
		wp_add_dashboard_widget(
			'cb_dashboard_widget',
			'Chillibyte',
			function () {
				?>
				<div style="display: flex; align-items: center; justify-content: space-around;">
					<img style="width: 50%;" src="<?= esc_url( get_stylesheet_directory_uri() . '/img/cb-full.jpg' ); ?>" alt="Chillibyte">
					<a class="button button-primary" target="_blank" rel="noopener nofollow noreferrer" href="mailto:hello@chillibyte.co.uk">Contact</a>
				</div>
				<div>
					<p><strong>Thanks for choosing Chillibyte!</strong></p>
					<hr>
					<p>Got a problem with your site, or want to make some changes &amp; need us to take a look for you?</p>
					<p>Use the link above to get in touch and we'll get back to you ASAP.</p>
				</div>
				<?php
			}
		);
	}
);

/**
 * Login logo.
 */
add_action(
	'login_enqueue_scripts',
	function () {
		echo '<style>#login h1 a,.login h1 a{background-image:url(' . esc_url( get_stylesheet_directory_uri() . '/img/cb-full.jpg' ) . ');width:302px;height:64px;background-size:contain;background-repeat:no-repeat;padding-bottom:1rem}</style>';
	}
);

/**
 * Get post excerpt with fallback to parsing block content
 */
function cb_get_post_excerpt( $post_id, $word_count = 30 ) {
	// Try standard excerpt first
	$excerpt = get_the_excerpt( $post_id );
	
	if ( ! empty( $excerpt ) ) {
		return wp_trim_words( $excerpt, $word_count );
	}
	
	// Get the raw post content
	$content = get_post_field( 'post_content', $post_id );
	
	if ( empty( $content ) ) {
		return '';
	}
	
	// Parse blocks using WordPress's built-in parser
	$blocks = parse_blocks( $content );
	$text_content = '';
	
	foreach ( $blocks as $block ) {
		// Render the block to get its HTML output
		$rendered = render_block( $block );
		
		// Strip HTML tags to get plain text
		$text = wp_strip_all_tags( $rendered );
		
		if ( ! empty( trim( $text ) ) ) {
			$text_content .= ' ' . $text;
		}
	}
	
	$text_content = trim( $text_content );
	
	if ( ! empty( $text_content ) ) {
		return wp_trim_words( $text_content, $word_count );
	}
	
	return '';
}

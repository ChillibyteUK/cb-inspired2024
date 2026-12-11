<?php
/**
 * Register native blocks.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register every block under blocks/ automatically — each one is a
 * directory containing its own block.json, so nothing needs registering by
 * hand here when add_block.sh scaffolds a new one.
 *
 * @return void
 */
function cb_inspired2024_register_blocks() {
	foreach ( glob( get_template_directory() . '/blocks/*/block.json' ) as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
}
add_action( 'init', 'cb_inspired2024_register_blocks' );

/**
 * Tweak block registration for non-theme blocks.
 *
 * Plain-text core blocks get a render_callback that wraps their output in
 * .container. Most page width in this theme comes from blocks building
 * their own .container internally — a bare core/paragraph or core/heading
 * dropped into the_content() would otherwise render edge-to-edge with no
 * container padding.
 *
 * Any remaining non-theme blocks are regrouped into a single Gutenberg
 * inserter category so the editor does not keep WordPress's default bucket
 * names around.
 *
 * @param array  $args Block type args.
 * @param string $name Block type name.
 * @return array
 */
function cb_inspired2024_core_block_type_args( $args, $name ) {
	$GLOBALS['cb_inspired2024_original_block_categories'][ $name ] = isset( $args['category'] ) ? $args['category'] : '';

	$theme_namespace = wp_get_theme()->get( 'TextDomain' ) . '/';
	$wrapped_blocks  = array( 'core/paragraph', 'core/heading', 'core/list', 'core/separator', 'core/buttons' );

	// Blocks editors expect in their natural categories — exempt from the
	// Gutenberg-bucket regrouping below so they stay findable. core/quote
	// lives under Text; burying it in the generic pile made editors conclude
	// it was unavailable.
	$keep_native_category = array( 'core/quote' );

	if ( 0 !== strpos( $name, $theme_namespace ) && ! in_array( $name, $keep_native_category, true ) ) {
		$args['category'] = 'gutenberg';
	}

	if ( in_array( $name, $wrapped_blocks, true ) ) {
		$args['render_callback'] = 'cb_inspired2024_wrap_block_in_container';
	}

	return $args;
}
add_filter( 'register_block_type_args', 'cb_inspired2024_core_block_type_args', 10, 2 );

/**
 * Register a single Gutenberg category for non-theme blocks.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function cb_inspired2024_register_gutenberg_block_category( $categories ) {
	foreach ( $categories as $category ) {
		if ( isset( $category['slug'] ) && 'gutenberg' === $category['slug'] ) {
			return $categories;
		}
	}

	array_unshift(
		$categories,
		array(
			'slug'  => 'gutenberg',
			'title' => 'Gutenberg',
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'cb_inspired2024_register_gutenberg_block_category' );

/**
 * Register the category that this theme's own native blocks (blocks/*) are
 * registered into — see add_block.sh, which scaffolds new blocks with
 * "category": "{text domain}" so they land here rather than in a core
 * bucket like "layout".
 *
 * Named after the theme itself (text domain as slug, theme Name as title)
 * rather than a generic "theme" slug — WordPress core already registers a
 * category with that exact slug for legacy widget blocks, and this theme
 * disallows that whole category as noise (see
 * cb_inspired2024_get_disallowed_gutenberg_blocks()), which silently hides
 * every block registered under a colliding "theme" slug too.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function cb_inspired2024_register_theme_block_category( $categories ) {
	$theme = wp_get_theme();
	$slug  = $theme->get( 'TextDomain' );

	foreach ( $categories as $category ) {
		if ( isset( $category['slug'] ) && $slug === $category['slug'] ) {
			return $categories;
		}
	}

	array_unshift(
		$categories,
		array(
			'slug'  => $slug,
			'title' => $theme->get( 'Name' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'cb_inspired2024_register_theme_block_category' );

/**
 * Return disallowed Gutenberg blocks for this theme.
 *
 * Keeping the removals under one heading makes future pruning easier than
 * mirroring WordPress's own category layout.
 *
 * @return array<string, array<string>>
 */
function cb_inspired2024_get_disallowed_gutenberg_blocks() {
	return array(
		'categories'        => array(
			'theme',
			'embed',
		),
		'blocks'            => array(
			'core/embed',
			'core/details',
			'core/math',
			'core/preformatted',
			'core/verse',
			'core/audio',
			'core/cover',
			'core/file',
			'core/gallery',
			'core/icon',
			'core/media-text',
			'core/playlist',
			'core/video',
		),
		'prefixes'          => array(
			'core-embed/',
			'yoast/*',
			'yoast-seo/*',
		),
		'widget_exceptions' => array( 'core/html' ),
	);
}

/**
 * Hide unwanted core block groups from the inserter.
 *
 * Those blocks (site title/logo, navigation, query loop, template-part,
 * post-content, comments pieces, embeds, most widgets, Yoast blocks, etc.)
 * come from WordPress core or plugins, not this theme. This skeleton will
 * use its own project-specific theme blocks instead, so leave the generic
 * core theme/embed/widget blocks and Yoast blocks unavailable by default,
 * while still allowing Custom HTML.
 *
 * @param bool|array $allowed_block_types Current allowed block types.
 * @return bool|array
 */
function cb_inspired2024_disallow_unwanted_core_blocks( $allowed_block_types ) {
	$registered_blocks       = WP_Block_Type_Registry::get_instance()->get_all_registered();
	$disallowed_gutenberg    = cb_inspired2024_get_disallowed_gutenberg_blocks();
	$disallowed_blocks = array_keys(
		array_filter(
			$registered_blocks,
			static function ( $block_type, $block_name ) use ( $disallowed_gutenberg ) {
				$original_categories    = isset( $GLOBALS['cb_inspired2024_original_block_categories'] ) ? $GLOBALS['cb_inspired2024_original_block_categories'] : array();
				$original_category      = isset( $original_categories[ $block_name ] ) ? $original_categories[ $block_name ] : ( isset( $block_type->category ) ? $block_type->category : '' );
				$is_disallowed_category = in_array( $original_category, $disallowed_gutenberg['categories'], true );
				$is_widget_block        = 'widgets' === $original_category && ! in_array( $block_name, $disallowed_gutenberg['widget_exceptions'], true );
				$is_listed_block        = in_array( $block_name, $disallowed_gutenberg['blocks'], true );
				$has_disallowed_prefix  = false;

				foreach ( $disallowed_gutenberg['prefixes'] as $prefix ) {
					$normalized_prefix = rtrim( $prefix, '*' );

					if ( 0 === strpos( $block_name, $normalized_prefix ) ) {
						$has_disallowed_prefix = true;
						break;
					}
				}

				return $is_disallowed_category
					|| $is_widget_block
					|| $is_listed_block
					|| $has_disallowed_prefix;
			}
			,
			ARRAY_FILTER_USE_BOTH
		)
	);

	if ( true === $allowed_block_types ) {
		return array_values( array_diff( array_keys( $registered_blocks ), $disallowed_blocks ) );
	}

	if ( is_array( $allowed_block_types ) ) {
		return array_values( array_diff( $allowed_block_types, $disallowed_blocks ) );
	}

	return $allowed_block_types;
}
add_filter( 'allowed_block_types_all', 'cb_inspired2024_disallow_unwanted_core_blocks' );

/**
 * Render callback that wraps a core block's content in .container.
 *
 * Skipped on single portfolio items: single-portfolio.php nests its content
 * inside its own .container, so per-block wrappers would double up there.
 *
 * @param array  $attributes Block attributes — unused, required by the render_callback signature.
 * @param string $content    Rendered block content.
 * @return string
 */
function cb_inspired2024_wrap_block_in_container( $attributes, $content ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
	// Core blocks used as a theme block's body copy (inner blocks) sit inside that block's own layout.
	if ( is_singular( 'portfolio' ) || ! empty( $GLOBALS['cb_inspired2024_block_depth'] ) ) {
		return $content;
	}

	return '<div class="container">' . $content . '</div>';
}

/**
 * Is this block empty — nothing visible in it?
 *
 * Containers (columns, groups) are empty when everything inside them is.
 * Custom HTML counts as empty only if it holds no markup at all, so a lone
 * JSON-LD script or shortcode block is kept.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function cb_inspired2024_block_is_empty( $block ) {
	$name = $block['blockName'] ?? null;

	if ( null === $name ) {
		return '' === trim( preg_replace( '/(&nbsp;|\s|<br\s*\/?>)+/i', ' ', $block['innerHTML'] ?? '' ) );
	}

	if ( in_array( $name, array( 'core/columns', 'core/column', 'core/group' ), true ) ) {
		foreach ( $block['innerBlocks'] as $inner ) {
			if ( ! cb_inspired2024_block_is_empty( $inner ) ) {
				return false;
			}
		}
		return true;
	}

	if ( in_array( $name, array( 'core/paragraph', 'core/heading', 'core/list', 'core/spacer' ), true ) ) {
		if ( 'core/list' === $name && ! empty( $block['innerBlocks'] ) ) {
			return false;
		}
		$text = wp_strip_all_tags( $block['innerHTML'] ?? '' );
		return '' === trim( str_replace( array( '&nbsp;', "\xC2\xA0" ), ' ', $text ) );
	}

	if ( 'core/html' === $name ) {
		return '' === trim( $block['innerHTML'] ?? '' );
	}

	return false;
}

/**
 * Drop empty blocks from the end of a page's content on the front end.
 *
 * Editors often leave an empty paragraph or Columns block after the last
 * real block, which renders as a blank stripe above the footer. Filtering at
 * render time means nothing saved is changed and it can't come back.
 *
 * @param string $content Post content before blocks are rendered.
 * @return string
 */
function cb_inspired2024_trim_trailing_empty_blocks( $content ) {
	if ( is_admin() || ! has_blocks( $content ) ) {
		return $content;
	}

	$blocks = parse_blocks( $content );

	while ( $blocks ) {
		$last = end( $blocks );
		if ( ! cb_inspired2024_block_is_empty( $last ) ) {
			break;
		}
		array_pop( $blocks );
	}

	return serialize_blocks( $blocks );
}
add_filter( 'the_content', 'cb_inspired2024_trim_trailing_empty_blocks', 8 );


/**
 * Track when we are rendering inside one of this theme's blocks, so core
 * paragraphs/lists/headings used as that block's body copy are not wrapped in
 * .container by cb_inspired2024_wrap_block_in_container().
 *
 * @param string|null $pre_render   Short-circuit value (unused).
 * @param array       $parsed_block Parsed block.
 * @return string|null
 */
function cb_inspired2024_block_depth_enter( $pre_render, $parsed_block ) {
	if ( ! empty( $parsed_block['blockName'] ) && 0 === strpos( $parsed_block['blockName'], 'cb-inspired2024/' ) ) {
		$GLOBALS['cb_inspired2024_block_depth'] = ( $GLOBALS['cb_inspired2024_block_depth'] ?? 0 ) + 1;
	}
	return $pre_render;
}
add_filter( 'pre_render_block', 'cb_inspired2024_block_depth_enter', 10, 2 );

/**
 * Counterpart of cb_inspired2024_block_depth_enter().
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function cb_inspired2024_block_depth_leave( $block_content, $block ) {
	if ( ! empty( $block['blockName'] ) && 0 === strpos( $block['blockName'], 'cb-inspired2024/' ) ) {
		$GLOBALS['cb_inspired2024_block_depth'] = max( 0, ( $GLOBALS['cb_inspired2024_block_depth'] ?? 1 ) - 1 );
	}
	return $block_content;
}
add_filter( 'render_block', 'cb_inspired2024_block_depth_leave', 999, 2 );

/**
 * Does the current page get its <h1> from the theme (a hero block, or the post / portfolio template)
 * rather than from the page content?
 *
 * @return bool
 */
function cb_inspired2024_page_has_theme_h1() {
	if ( is_singular( array( 'post', 'portfolio' ) ) ) {
		return true;
	}
	$post = get_post();
	if ( ! $post ) {
		return false;
	}
	foreach ( array( 'cb-hero', 'cb-short-hero', 'cb-video-hero', 'cb-lp-hero' ) as $slug ) {
		if ( has_block( 'cb-inspired2024/' . $slug, $post ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Heading outline: the page's one <h1> belongs to the hero / page title.
 * A level-1 heading typed into page content becomes an <h2> that keeps the
 * h1 look (via the .h1 class), so editors can't create a second <h1>.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function cb_inspired2024_demote_content_h1( $block_content, $block ) {
	if ( 'core/heading' !== ( $block['blockName'] ?? '' ) || ( (int) ( $block['attrs']['level'] ?? 2 ) ) !== 1 ) {
		return $block_content;
	}
	// Only when something else already supplies the page's <h1> (a theme hero block, or the single
	// post/portfolio template). On plain pages such as Privacy, a heading typed into the content IS the <h1>.
	if ( ! cb_inspired2024_page_has_theme_h1() ) {
		return $block_content;
	}
	$block_content = preg_replace( '/<h1\b([^>]*)>/i', '<h2$1>', $block_content, 1 );
	$block_content = preg_replace( '/<\/h1>/i', '</h2>', $block_content, 1 );
	if ( preg_match( '/<h2\b[^>]*\bclass="/i', $block_content ) ) {
		return preg_replace( '/(<h2\b[^>]*\bclass=")/i', '$1h1 ', $block_content, 1 );
	}
	return preg_replace( '/<h2\b/i', '<h2 class="h1"', $block_content, 1 );
}
add_filter( 'render_block', 'cb_inspired2024_demote_content_h1', 10, 2 );

/**
 * Portfolio write-ups: the section headings (The Brief / Our Response / The
 * Outcome) were saved as <h5> straight under the <h1>. Called from single-portfolio.php. Make them <h2>s that keep
 * the h5 look, so the outline has no skipped levels.
 *
 * @param string $content Post content.
 * @return string
 */
function cb_inspired2024_portfolio_heading_levels( $content ) {
	if ( ! is_singular( 'portfolio' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'#<h5\b([^>]*)>(.*?)</h5>#is',
		static function ( $m ) {
			$attrs = preg_match( '/class="/', $m[1] ) ? preg_replace( '/class="/', 'class="h5 ', $m[1], 1 ) : $m[1] . ' class="h5"';
			return '<h2' . $attrs . '>' . $m[2] . '</h2>';
		},
		$content
	);
}


/**
 * Card excerpt: more text than fits, with no trailing ellipsis — the news card
 * fades the last line out with CSS instead of cutting at a fixed word count.
 * Used by the Latest News block and the blog index.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function cb_inspired2024_news_excerpt( $post_id ) {
	$text = function_exists( 'cb_get_post_excerpt' ) ? cb_get_post_excerpt( $post_id, 45 ) : wp_trim_words( get_the_excerpt( $post_id ), 45 );
	return preg_replace( '/(&hellip;|…|\.\.\.)\s*$/u', '', (string) $text );
}

<?php
/**
 * Enqueue theme CSS/JS. filemtime versioning, no dependencies (no jQuery,
 * no Bootstrap JS) — plain vanilla output, loads immediately.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue theme.min.css.
 *
 * @return void
 */
function cb_inspired2024_enqueue_styles() {
	$rel = '/css/theme.min.css';
	$abs = get_stylesheet_directory() . $rel;
	if ( file_exists( $abs ) ) {
		wp_enqueue_style( 'cb-inspired2024-theme', get_stylesheet_directory_uri() . $rel, array(), filemtime( $abs ) );
	}
}
add_action( 'wp_enqueue_scripts', 'cb_inspired2024_enqueue_styles' );

/**
 * Enqueue a file from js/vendor/, filemtime-versioned like everything else.
 *
 * Third-party libraries a project needs should be vendored into js/vendor/
 * and committed, the same convention the compiled css/ and js/ output
 * already follows, rather than loaded from a CDN — that avoids extra DNS/TLS
 * handshakes and keeps a vendored stylesheet off a third-party origin. Note
 * the file the upstream version came from in a comment near the call site
 * (e.g. gsap.min.js 3.12.7 cdn.jsdelivr.net/npm/gsap) since it's vendored by
 * hand rather than tracked in package.json.
 *
 * @param string   $handle Handle to register under.
 * @param string   $file   Filename within js/vendor/.
 * @param bool     $is_css True to enqueue as a stylesheet rather than a script.
 * @param string[] $deps   Other registered handles this depends on (e.g. a
 *                         gsap plugin depending on the 'gsap' handle itself).
 * @return void
 */
function cb_inspired2024_enqueue_vendor( $handle, $file, $is_css = false, $deps = array() ) {
	$rel = '/js/vendor/' . $file;
	$abs = get_stylesheet_directory() . $rel;
	if ( ! file_exists( $abs ) ) {
		return;
	}
	$url = get_stylesheet_directory_uri() . $rel;
	if ( $is_css ) {
		wp_enqueue_style( $handle, $url, $deps, filemtime( $abs ) );
	} else {
		wp_enqueue_script( $handle, $url, $deps, filemtime( $abs ), true );
	}
}

/**
 * Enqueue Adobe Fonts (Typekit) — frontend and block editor alike, so the
 * editor iframe renders the same faces as the frontend. Disabled until a
 * project sets its kit ID: uncomment the body and the two add_action()s.
 *
 * @return void
 */
function cb_inspired2024_enqueue_fonts() {
	// wp_enqueue_style( 'cb-inspired2024-typekit', 'https://use.typekit.net/KIT_ID.css', array(), null );
}
// add_action( 'wp_enqueue_scripts', 'cb_inspired2024_enqueue_fonts' );
// add_action( 'enqueue_block_editor_assets', 'cb_inspired2024_enqueue_fonts' );

/**
 * Enqueue theme.min.js.
 *
 * @return void
 */
function cb_inspired2024_enqueue_scripts() {

	// cb_inspired2024_enqueue_vendor( 'gsap', 'gsap.min.js' );
	cb_inspired2024_enqueue_vendor( 'lenis-style', 'lenis.css', true );
	cb_inspired2024_enqueue_vendor( 'lenis', 'lenis.min.js' );

	$rel = '/js/theme.min.js';
	$abs = get_stylesheet_directory() . $rel;
	if ( file_exists( $abs ) ) {
		wp_enqueue_script( 'cb-inspired2024-theme', get_stylesheet_directory_uri() . $rel, array( 'lenis' ), filemtime( $abs ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'cb_inspired2024_enqueue_scripts' );

/**
 * Per-block front-end scripts. When a theme block renders, enqueue its
 * blocks/<slug>/front.js (if the block has one) so a script only loads on
 * pages that actually use the block. Blocks using Swiper also pull in the
 * vendored Swiper CSS/JS.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function cb_inspired2024_enqueue_block_front( $content, $block ) {
	$name = $block['blockName'] ?? '';
	if ( 0 !== strpos( (string) $name, 'cb-inspired2024/' ) ) {
		return $content;
	}

	$slug  = substr( $name, strlen( 'cb-inspired2024/' ) );
	$front = '/blocks/' . $slug . '/front.js';
	$abs   = get_stylesheet_directory() . $front;
	$deps  = array();

	if ( in_array( $slug, array( 'cb-portfolio', 'cb-awards' ), true ) ) {
		$css = get_stylesheet_directory() . '/css/vendor/swiper-bundle.min.css';
		$js  = get_stylesheet_directory() . '/js/vendor/swiper-bundle.min.js';
		if ( file_exists( $css ) && file_exists( $js ) ) {
			wp_enqueue_style( 'swiper', get_stylesheet_directory_uri() . '/css/vendor/swiper-bundle.min.css', array(), filemtime( $css ) );
			wp_enqueue_script( 'swiper', get_stylesheet_directory_uri() . '/js/vendor/swiper-bundle.min.js', array(), filemtime( $js ), true );
			$deps[] = 'swiper';
		}
	}

	if ( file_exists( $abs ) ) {
		wp_enqueue_script( 'cb-front-' . $slug, get_stylesheet_directory_uri() . $front, $deps, filemtime( $abs ), true );
	}

	return $content;
}
add_filter( 'render_block', 'cb_inspired2024_enqueue_block_front', 10, 2 );

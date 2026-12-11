<?php
/**
 * Project-specific helpers.
 *
 * Reusable functions that only make sense for this project (unlike
 * inc/utilities.php, which stays project-agnostic). Add to this file rather
 * than scattering one-off functions across templates.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

/**
 * Excerpt derived from the post's own content, ignoring the manual excerpt
 * field entirely.
 *
 * Unlike get_the_excerpt() (which prefers a hand-written excerpt that may be
 * stale, empty, or auto-filled by an SEO plugin), this always reads
 * post_content: block delimiters, shortcodes and tags are stripped, whitespace
 * collapsed, and the remainder trimmed to $length words. Returns '' when the
 * post has no readable text (e.g. an empty placeholder), so callers can hide
 * the excerpt element altogether.
 *
 * @param int|WP_Post|null $post   Post to excerpt. Defaults to the loop post.
 * @param int               $length Words to keep.
 * @return string Plain-text excerpt (unescaped — escape at output).
 */
function cb_inspired2024_content_excerpt( $post = null, $length = 30 ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return '';
	}

	$text = strip_shortcodes( $post->post_content );
	$text = excerpt_remove_blocks( $text );
	$text = wp_strip_all_tags( $text );
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );

	if ( '' === $text ) {
		return '';
	}

	return wp_trim_words( $text, absint( $length ), '…' );
}

/**
 * Run a rich-text (wysiwyg) block field through the same filter chain ACF's
 * wysiwyg fields used on output (acf_the_content): smart quotes, smilies,
 * paragraphs, shortcodes. Keeps front-end HTML identical to the ACF-era blocks.
 *
 * @param string $html Field HTML as stored in the block attribute.
 * @return string Filtered, kses-safe HTML.
 */
function cb_inspired2024_richtext( $html ) {
	$html = wptexturize( $html );
	$html = convert_smilies( $html );
	$html = convert_chars( $html );
	$html = wpautop( $html );
	$html = shortcode_unautop( $html );
	$html = do_shortcode( $html );
	return wp_kses_post( $html );
}

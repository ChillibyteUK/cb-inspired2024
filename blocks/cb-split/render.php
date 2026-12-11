<?php
/**
 * Block template for CB Split.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$order       = $attributes['order'] ?? '';
$image_id    = (int) ( $attributes['imageId'] ?? 0 );
$image_url   = $attributes['imageUrl'] ?? '';
$image_alt   = $attributes['imageAlt'] ?? '';
$title       = $attributes['title'] ?? '';
// Body copy: inner blocks ($content from WordPress). Posts not yet migrated still carry the old `content` attribute.
$legacy_content = $attributes['content'] ?? '';
$body_html      = '' !== trim( wp_strip_all_tags( (string) $content, true ) ) || false !== strpos( (string) $content, '<img' ) ? $content : ( '' !== $legacy_content ? cb_inspired2024_richtext( $legacy_content ) : '' );
$link_text   = $attributes['linkText'] ?? '';
$link_url    = $attributes['linkUrl'] ?? '';
$link_target = ! empty( $attributes['linkTarget'] );
$link_class  = 'text' === ( $attributes['linkStyle'] ?? 'button' ) ? 'split__link' : 'btn btn-primary mx-auto ms-md-0';

$classes = $attributes['className'] ?? null;

// Support Gutenberg color picker.
$bg = ! empty( $attributes['backgroundColor'] ) ? 'has-' . $attributes['backgroundColor'] . '-background-color' : '';
$fg = ! empty( $attributes['textColor'] ) ? 'has-' . $attributes['textColor'] . '-color' : '';

$image_order    = 'Image/Text' === $order ? '' : 'order-lg-2';
$text_order     = 'Image/Text' === $order ? '' : 'order-lg-1';
$text_alignment = 'Image/Text' === $order ? 'text--right' : 'text--left  ';

$image_html = $image_id ? wp_get_attachment_image( $image_id, 'full' ) : '';
if ( ! $image_html && $image_url ) {
	$image_html = '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $image_alt ) . '">';
}
if ( ! $image_html ) {
	$image_html = '<img src="' . esc_url( get_stylesheet_directory_uri() . '/img/placeholder-800x450.png' ) . '" alt="Placeholder">';
}

$anchor = $attributes['anchor'] ?? '';
if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section
	class="split <?= esc_attr( $bg . ' ' . $fg ); ?> <?= esc_attr( $classes ); ?>">
	<div class="container-fluid">
		<div class="h2 d-lg-none text-center pt-3">
			<?= esc_html( $title ); ?>
		</div>
		<div class="row h-100">
			<div class="col-lg-6 split__image <?= esc_attr( $image_order ); ?>" data-aos="fade">
				<?= $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core-escaped markup / escaped fallback. ?>
			</div>
			<div class="col-lg-6 h-100 my-auto <?= esc_attr( $text_order ); ?>" data-aos="fade">
				<div class="split__text my-auto <?= esc_attr( $text_alignment ); ?>">
					<h2 class="h2 d-none d-lg-block">
						<?= esc_html( $title ); ?>
					</h2>
					<?= $body_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inner blocks are escaped by their own renderers; legacy text goes through kses. ?>
					<?php
					if ( $link_url ) {
						?>
					<a href="<?= esc_url( $link_url ); ?>"
						class="<?= esc_attr( $link_class ); ?>"
						target="<?= $link_target ? '_blank' : ''; ?>"><?= esc_html( $link_text ); ?></a>
						<?php
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>

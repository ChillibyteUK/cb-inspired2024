<?php
/**
 * Block template for CB Text / Image.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$split       = $attributes['split'] ?? '';
$order       = $attributes['order'] ?? '';
$title       = $attributes['title'] ?? '';
// Body copy: inner blocks ($content from WordPress). Posts not yet migrated still carry the old `content` attribute.
$legacy_content = $attributes['content'] ?? '';
$body_html      = '' !== trim( wp_strip_all_tags( (string) $content, true ) ) || false !== strpos( (string) $content, '<img' ) ? $content : ( '' !== $legacy_content ? cb_inspired2024_richtext( $legacy_content ) : '' );
$image_id    = (int) ( $attributes['imageId'] ?? 0 );
$image_url   = $attributes['imageUrl'] ?? '';
$image_alt   = $attributes['imageAlt'] ?? '';
$link_text   = $attributes['linkText'] ?? '';
$link_url    = $attributes['linkUrl'] ?? '';
$link_target = ! empty( $attributes['linkTarget'] );

$txtcol = 'text/image' === $order ? 'order-2 order-lg-1' : 'order-2 order-lg-2';
$imgcol = 'text/image' === $order ? 'order-1 order-lg-2' : 'order-1 order-lg-1';

$txtcolwidth = '5050' === $split ? 'col-lg-6' : 'col-lg-8';
$imgcolwidth = '5050' === $split ? 'col-lg-6' : 'col-lg-4';

// Support Gutenberg color picker.
$bg = ! empty( $attributes['backgroundColor'] ) ? 'has-' . $attributes['backgroundColor'] . '-background-color' : '';
$fg = ! empty( $attributes['textColor'] ) ? 'has-' . $attributes['textColor'] . '-color' : '';

$img_class = 'w-75 w-md-50 w-lg-100 mx-auto';
$img       = $image_id ? wp_get_attachment_image( $image_id, 'full', false, array( 'class' => $img_class ) ) : '';
if ( ! $img && $image_url ) {
	$img = '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $image_alt ) . '" class="' . esc_attr( $img_class ) . '">';
}
if ( ! $img ) {
	$img = '<img src="' . esc_url( get_stylesheet_directory_uri() . '/img/missing-image.png' ) . '">';
}

$anchor = $attributes['anchor'] ?? '';
if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>

<section class="text_image py-5 <?= esc_attr( $bg . ' ' . $fg ); ?> <?= esc_attr( $attributes['className'] ?? '' ); ?>">
	<div class="container-xl">
		<?php
		if ( $title ) {
			?>
		<div class="h2 text-center d-lg-none mb-4" data-aos="fade">
			<?= esc_html( $title ); ?>
		</div>
			<?php
		}
		?>
		<div class="row gap-5">
			<div
				class="<?= esc_attr( $txtcolwidth ); ?> d-flex flex-column justify-content-center align-items-start <?= esc_attr( $txtcol ); ?>" data-aos="fade">
				<?php
				if ( $title ) {
					?>
				<h2 class="d-none d-lg-block mb-4">
					<?= esc_html( $title ); ?>
				</h2>
					<?php
				}
				?>
				<div><?= $body_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inner blocks are escaped by their own renderers; legacy text goes through kses. ?>
				</div>
				<?php
				if ( $link_url ) {
					?>
				<a href="<?= esc_url( $link_url ); ?>"<?= $link_target ? ' target="_blank" rel="noopener"' : ''; ?>
					class="mt-4 btn btn-primary"><?= esc_html( $link_text ); ?></a>
					<?php
				}
				?>
			</div>
			<div
				class="<?= esc_attr( $imgcolwidth ); ?> <?= esc_attr( $imgcol ); ?> d-flex align-items-center" data-aos="fade">
				<?= $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from wp_get_attachment_image() / escaped values. ?>
			</div>
		</div>
	</div>
</section>

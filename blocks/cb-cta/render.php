<?php
/**
 * CTA Block Template.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$title       = $attributes['title'] ?? '';
$level       = $attributes['level'] ?? '';
$bg_id       = (int) ( $attributes['bgImageId'] ?? 0 );
$bg_url      = $bg_id ? wp_get_attachment_image_url( $bg_id, 'full' ) : '';
if ( ! $bg_url ) {
	// Missing attachment (e.g. a Media Library image that didn't travel with the database): use the saved URL if any.
	$bg_url = $attributes['bgImageUrl'] ?? '';
}
$parallax    = $bg_url && ! empty( $attributes['parallax'] );
$content     = $attributes['content'] ?? '';
$link_text   = $attributes['linkText'] ?? '';
$link_url    = $attributes['linkUrl'] ?? '';
$link_target = ! empty( $attributes['linkTarget'] ) ? '_blank' : '_self';

// Support Gutenberg color picker.
$bg = ! empty( $attributes['backgroundColor'] ) ? 'has-' . $attributes['backgroundColor'] . '-background-color' : '';
$fg = ! empty( $attributes['textColor'] ) ? 'has-' . $attributes['textColor'] . '-color' : '';

if ( 'has-blue-400-background-color' === $bg ) {
	$fg = 'has-white-color';
}

// With a background image the text always goes white over a scrim.
if ( $bg_url ) {
	$bg = '';
	$fg = 'has-white-color';
}

$level = in_array( $level, array( 'h2', 'h3' ), true ) ? $level : 'h2';

$anchor = $attributes['anchor'] ?? '';
if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="cta py-5 <?= $bg_url ? 'cta--image ' : ''; ?><?= esc_attr( $bg . ' ' . $fg ); ?> <?= esc_attr( $attributes['className'] ?? '' ); ?>">
	<?php if ( $bg_url ) { ?>
	<div class="cta__bg<?= $parallax ? ' cta__bg--parallax' : ''; ?>" style="background-image: url('<?= esc_url( $bg_url ); ?>')" aria-hidden="true"></div>
	<?php } ?>
	<div class="container-xl text-center" data-aos="zoom-in">
		<<?= esc_attr( $level ); ?> class="h3"><?= wp_kses_post( $title ); ?></<?= esc_attr( $level ); ?>>
		<?php
		if ( $content ) {
			?>
			<?= cb_inspired2024_richtext( $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses inside the helper. ?>
			<?php
		}
		if ( $link_url ) {
			?>
		<a class="btn <?= $bg_url ? 'btn-white' : 'btn-primary'; ?> mt-3" href="<?= esc_url( $link_url ); ?>" target="<?= esc_attr( $link_target ); ?>"<?= '_blank' === $link_target ? ' rel="noopener"' : ''; ?>>
			<?= esc_html( $link_text ); ?>
		</a>
			<?php
		}
		?>
	</div>
</section>

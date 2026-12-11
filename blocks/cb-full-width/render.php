<?php
/**
 * Block template for CB Full Width.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$content = $attributes['content'] ?? '';

// Support Gutenberg color picker.
$bg = ! empty( $attributes['backgroundColor'] ) ? 'has-' . $attributes['backgroundColor'] . '-background-color' : '';
$fg = ! empty( $attributes['textColor'] ) ? 'has-' . $attributes['textColor'] . '-color' : '';

$anchor = $attributes['anchor'] ?? '';
if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="full_width py-5 <?= $bg ? '' : 'bg-white '; ?><?= esc_attr( $bg . ' ' . $fg ); ?> <?= esc_attr( $attributes['className'] ?? '' ); ?>">
	<div class="container-xl">
		<?= cb_inspired2024_richtext( $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses inside the helper. ?>
	</div>
</section>

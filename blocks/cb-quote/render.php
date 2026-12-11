<?php
/**
 * Block template for CB Quote.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

// Support Gutenberg color picker.
$bg = ! empty( $attributes['backgroundColor'] ) ? 'has-' . $attributes['backgroundColor'] . '-background-color' : '';
$fg = ! empty( $attributes['textColor'] ) ? 'has-' . $attributes['textColor'] . '-color' : '';
$bg = $bg ? $bg . ' has-background' : '';
$fg = $fg ? $fg . ' has-text-color' : '';

$layout = 'inline' === ( $attributes['layout'] ?? 'banner' ) ? 'inline' : 'banner';
// Quote body: inner blocks ($content). Blocks not yet migrated still carry the old plain-text `quote` attribute.
$legacy = (string) ( $attributes['quote'] ?? '' );
$body   = '' !== trim( wp_strip_all_tags( (string) $content ) )
	? (string) $content
	: ( '' !== $legacy ? '<p>' . wp_kses( nl2br( esc_html( $legacy ) ), array( 'br' => array() ) ) . '</p>' : '' );
$attr   = (string) ( $attributes['attr'] ?? '' );

$anchor = $attributes['anchor'] ?? '';
if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}

if ( 'inline' === $layout ) {
	// Inline pull quote: sits in the text column, picks up the block's colour settings.
	?>
<figure class="quote quote--inline <?= esc_attr( trim( $bg . ' ' . $fg ) ); ?> <?= esc_attr( $attributes['className'] ?? '' ); ?>">
	<blockquote class="quote__quote">
		<?= $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inner blocks escape themselves. ?>
	</blockquote>
	<?php if ( '' !== $attr ) { ?>
	<figcaption class="quote__attr"><?= esc_html( $attr ); ?></figcaption>
	<?php } ?>
</figure>
	<?php
	return;
}
?>
<section class="quote py-5 <?= esc_attr( $bg . ' ' . $fg ); ?> <?= esc_attr( $attributes['className'] ?? '' ); ?>">
	<div class="container-xl" data-aos="zoom-in">
		<div class="quote__quote">
			<?= $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inner blocks escape themselves. ?>
		</div>
		<div class="quote__attr">
			<?= esc_html( $attributes['attr'] ?? '' ); ?>
		</div>
	</div>
</section>

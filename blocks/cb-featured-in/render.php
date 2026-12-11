<?php
/**
 * Block template for CB Featured In.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$logos   = $attributes['logosIds'] ?? array();
$anchor  = $attributes['anchor'] ?? '';
$extra   = $attributes['className'] ?? '';
$classes = trim( 'cb-featured-in ' . $extra );

if ( empty( $logos ) || ! is_array( $logos ) ) {
	return;
}

if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="<?= esc_attr( $classes ); ?>">
	<div class="container">
		<h2 class="cb-featured-in__title">As featured in</h2>
		<div class="cb-featured-in__logos">
			<?php
			foreach ( $logos as $logo_id ) {
				echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'cb-featured-in__logo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-escaped markup.
			}
			?>
		</div>
	</div>
</section>

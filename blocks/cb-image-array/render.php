<?php
/**
 * Block template for CB Image Array.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$title  = $attributes['title'] ?? '';
$intro  = $attributes['intro'] ?? '';
$images = $attributes['imagesIds'] ?? array();
$outro  = $attributes['outro'] ?? '';

$anchor = $attributes['anchor'] ?? '';
if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="image_array py-5 <?= esc_attr( $attributes['className'] ?? '' ); ?>">
	<div class="container-xl">
		<h2 class="text-center"><?= wp_kses_post( $title ); ?></h2>
		<?php
		if ( $intro ) {
			?>
			<div class="text-center mb-4"><?= wp_kses_post( $intro ); ?></div>
			<?php
		}
		?>
		<div class="image_array__grid">
			<?php
			foreach ( (array) $images as $i ) {
				// Each logo's own aspect ratio sizes its box exactly, so the gaps between logos are even whatever their shape.
				$meta  = wp_get_attachment_metadata( (int) $i );
				$ratio = ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) ? round( $meta['width'] / $meta['height'], 4 ) : 1;
				echo wp_get_attachment_image( (int) $i, 'large', false, array( 'style' => '--ar:' . $ratio ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core-escaped markup.
			}
			?>
		</div>
		<?php
		if ( $outro ) {
			?>
			<div class="text-center mt-4"><?= wp_kses_post( $outro ); ?></div>
			<?php
		}
		?>
	</div>
</section>

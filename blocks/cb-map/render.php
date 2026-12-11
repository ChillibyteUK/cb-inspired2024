<?php
/**
 * Block template for CB Map — click-to-load Google Map.
 *
 * A plain lazy-loaded Google Maps iframe.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$title  = $attributes['title'] ?? '';
$embed  = $attributes['embed'] ?? '';
$label  = ( $attributes['buttonLabel'] ?? '' ) ? $attributes['buttonLabel'] : 'Load map';
$height = max( 250, min( 800, (int) ( $attributes['height'] ?? 450 ) ) );

// Accept either the full <iframe …> snippet or a bare URL.
if ( preg_match( '/src=["\']([^"\']+)["\']/i', $embed, $m ) ) {
	$embed = $m[1];
}
$embed = html_entity_decode( trim( $embed ) );
$host  = wp_parse_url( $embed, PHP_URL_HOST );
$path  = (string) wp_parse_url( $embed, PHP_URL_PATH );
if ( ! $embed || ! in_array( $host, array( 'www.google.com', 'google.com', 'maps.google.com' ), true ) || 0 !== strpos( $path, '/maps' ) ) {
	return; // Nothing (or nothing safe) to show.
}

$anchor = $attributes['anchor'] ?? '';
if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="cb-map <?= esc_attr( $attributes['className'] ?? '' ); ?>">
	<div class="container-xl py-5">
		<?php if ( $title ) { ?>
		<h2 class="mb-4"><?= esc_html( $title ); ?></h2>
		<?php } ?>
		<div class="cb-map__frame" style="--cb-map-height: <?= esc_attr( $height ); ?>px">
			<iframe src="<?= esc_url( $embed ); ?>" title="<?= esc_attr( $title ? $title : 'Map' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div>
	</div>
</section>

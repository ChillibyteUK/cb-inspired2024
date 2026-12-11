<?php
/**
 * Block template for CB Award Marquee.
 *
 * Pure-CSS marquee: the set of logos is rendered twice and the track is
 * translated by -50% in a looping CSS animation (see src/blocks/cb-award-marquee.css).
 * Each set repeats the logo list enough times to always be wider than the viewport.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$anchor = $attributes['anchor'] ?? '';
$extra  = ! empty( $attributes['className'] ) ? $attributes['className'] : 'py-5';
$images = array_values( array_filter( array_map( 'absint', (array) ( $attributes['awardsIds'] ?? array() ) ) ) );

if ( empty( $images ) ) {
	return;
}

// Repeat the list so a single set is comfortably wider than any viewport.
$repeat   = (int) ceil( 14 / count( $images ) );
$items    = array();
for ( $i = 0; $i < $repeat; $i++ ) {
	$items = array_merge( $items, $images );
}
$duration = max( 18, count( $items ) * 4 );

if ( $anchor ) {
	?>
	<a id="<?php echo esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="cb-award-marquee <?php echo esc_attr( $extra ); ?>">
	<div class="cb-award-marquee__viewport">
		<div class="cb-award-marquee__track" style="--cb-award-marquee-duration: <?php echo esc_attr( $duration ); ?>s;">
			<?php
			foreach ( array( false, true ) as $is_clone ) {
				?>
			<div class="cb-award-marquee__set"<?php echo $is_clone ? ' aria-hidden="true"' : ''; ?>>
				<?php
				foreach ( $items as $image_id ) {
					?>
					<div class="cb-award-marquee__item">
						<?php echo wp_get_attachment_image( $image_id, 'full', false, array( 'class' => 'cb-award-marquee__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-generated markup. ?>
					</div>
					<?php
				}
				?>
			</div>
				<?php
			}
			?>
		</div>
	</div>
	<button type="button" class="cb-award-marquee__pause" aria-pressed="false">Pause</button>
</section>

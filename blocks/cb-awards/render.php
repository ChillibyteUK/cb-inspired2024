<?php
/**
 * Block template for CB Awards Slider.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$anchor = $attributes['anchor'] ?? '';
$badges = cb_inspired2024_get_gallery_setting( 'badges' );

if ( $anchor ) {
	?>
	<a id="<?php echo esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="awards py-5 bg-grey-200">
	<div class="container-xl py-5">
		<div class="row">
			<div class="col-md-3" data-aos="fade">
				<h2>Awards &amp; Press</h2>
			</div>
			<div class="col-md-9 position-relative">
				<div class="awards__swiper swiper-container mb-3">
					<div class="swiper-wrapper">
						<?php
						$d = 0;
						foreach ( $badges as $b ) {
							?>
							<div class="swiper-slide" data-aos="fade" data-aos-delay="<?php echo esc_attr( $d ); ?>">
								<?php
								// The logo's own aspect ratio, so its box fits the artwork exactly (equal gaps whatever the shape).
								$meta  = wp_get_attachment_metadata( $b );
								$ratio = ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) ? round( $meta['width'] / $meta['height'], 4 ) : 1;
								echo wp_get_attachment_image( $b, 'full', false, array( 'class' => 'awards__badge', 'style' => '--ar:' . $ratio ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-generated markup. ?>
							</div>
							<?php
							$d += 200;
						}
						?>
					</div>
				</div>
				<div class="swiper-controls">
					<div class="swiper-button-prev"></div>
					<div class="swiper-button-next"></div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
/**
 * Block template for CB Insta Panel.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$anchor = $attributes['anchor'] ?? '';
$intro  = $attributes['intro'] ?? '';
$images = $attributes['imagesIds'] ?? array();
$insta  = cb_inspired2024_get_setting( 'social_instagram_url' );

if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="insta_panel py-5">
	<div class="container-xl py-5">
		<div class="row gap-5">
			<div class="col-lg-6 my-auto">
				<div class="insta_panel__inner d-flex gap-4" data-aos="fade">
					<div><img src="<?= esc_url( get_stylesheet_directory_uri() ); ?>/img/instagram.svg" alt="Instagram" width=100 height=100></div>
					<div>
						<h2>Instagram</h2>
						<div class="mb-4"><?= wp_kses_post( $intro ); ?></div>
						<a href="<?= esc_url( $insta ); ?>" target="_blank" class="btn btn-secondary">Follow Us</a>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="insta_panel__grid">
					<?php
					$d = 0;
					foreach ( (array) $images as $i ) {
						?>
						<div class="insta_panel__item" data-aos="fade" data-aos-delay="<?= esc_attr( $d ); ?>">
							<?= wp_get_attachment_image( $i, 'large', false, array( 'class' => 'insta_panel__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-escaped markup. ?>
						</div>
						<?php
						$d += 200;
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>

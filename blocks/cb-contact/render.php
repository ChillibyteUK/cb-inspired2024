<?php
/**
 * Block template for CB Contact.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$anchor  = $attributes['anchor'] ?? '';
$content = $attributes['content'] ?? '';

$email  = cb_inspired2024_get_setting( 'contact_email' );
$judith = cb_inspired2024_get_setting( 'contact_judith' );
$emily  = cb_inspired2024_get_setting( 'contact_emily' );
$insta  = cb_inspired2024_get_setting( 'social_instagram_url' );

preg_match( '/instagram\.com\/([^\/]+)/', $insta, $matches );
$username = $matches[1] ?? null;

if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section
	class="py-5 bg-grey-200 contact">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 mb-3">
				<h2 class="h1">Are you thinking about a garden design project?</h2>
				<?= esc_html( $content ); ?>
			</div>
			<div class="col-lg-5 contact__details" data-aos="fade">
				<div>
					<ul class="fa-ul mt-0 mb-4">
						<?php
						if ( $email ) {
							?>
						<li><span class="fa-li"><?= get_icon( 'envelope' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG from the theme. ?></span> Email <a href="mailto:<?= esc_attr( $email ); ?>"><?= esc_html( $email ); ?></a></li>
							<?php
						}
						if ( $judith ) {
							?>
						<li><span class="fa-li"><?= get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG from the theme. ?></span> Jude <a href="tel:<?= esc_attr( parse_phone( $judith ) ); ?>"><?= esc_html( $judith ); ?></a></li>
							<?php
						}
						if ( $emily ) {
							?>
						<li><span class="fa-li"><?= get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG from the theme. ?></span> Emily <a href="tel:<?= esc_attr( parse_phone( $emily ) ); ?>"><?= esc_html( $emily ); ?></a></li>
							<?php
						}
						?>
					</ul>
					<ul class="fa-ul my-4">
						<li><span class="fa-li"><?= get_icon( 'location-dot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG from the theme. ?></span>
							<address class="contact__address">
								<b>Studio (by appointment only)</b><br>18 Lammas Road<br>Godalming<br>Surrey<br>GU7 1YL
							</address>
							<a class="contact__directions" href="https://www.google.com/maps/dir/?api=1&amp;destination=18+Lammas+Road+Godalming+GU7+1YL" target="_blank" rel="noopener">Get directions<span class="visually-hidden"> (opens in a new tab)</span></a>
						</li>
					</ul>
					<h2 class="h3 mt-4">Find us on Instagram</h2>
					<ul class="fa-ul mb-4">
						<li><span class="fa-li"><?= get_icon( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG from the theme. ?></span> <a href="<?= esc_url( $insta ); ?>" target="_blank">@<?= esc_html( $username ); ?></a></li>
					</ul>
				</div>
			</div>
			<div class="col-lg-7 contact__form" data-aos="fade">
				<?= do_shortcode( '[gravityform id="1" title="false"]' ); ?>
			</div>
		</div>
	</div>
</section>

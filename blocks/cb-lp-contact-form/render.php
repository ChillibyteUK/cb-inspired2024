<?php
/**
 * Block template for CB LP Contact Form.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$btitle  = $attributes['title'] ?? '';
$intro   = $attributes['intro'] ?? '';
$form_id = absint( $attributes['gravityFormId'] ?? 0 );
$anchor  = $attributes['anchor'] ?? '';
$extra   = $attributes['className'] ?? '';
$classes = trim( 'cb-lp-contact-form ' . $extra );

// Support Gutenberg color picker.
$bg = ! empty( $attributes['backgroundColor'] ) ? 'has-' . $attributes['backgroundColor'] . '-background-color' : '';
$fg = ! empty( $attributes['textColor'] ) ? 'has-' . $attributes['textColor'] . '-color' : '';

if ( 'has-blue-400-background-color' === $bg ) {
	$fg = 'has-white-color';
}

$email  = cb_inspired2024_get_setting( 'contact_email' );
$judith = cb_inspired2024_get_setting( 'contact_judith' );
$emily  = cb_inspired2024_get_setting( 'contact_emily' );

if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="<?= esc_attr( $classes ); ?> <?= esc_attr( $bg . ' ' . $fg ); ?>">
	<div class="container">
		<div class="row gap-5">
			<div class="col-md-6">
				<div class="cb-lp-contact-form__content">
					<?php
					if ( $btitle ) {
						?>
					<h2 class="cb-lp-contact-form__title"><?= esc_html( $btitle ); ?></h2>
						<?php
					}
					if ( $intro ) {
						?>
					<div class="cb-lp-contact-form__intro"><?= wp_kses_post( wpautop( $intro ) ); ?></div>
						<?php
					}
					?>
					<ul class="fa-ul my-4">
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
				</div>
			</div>
			<div class="col-md-6">
				<div class="cb-lp-contact-form__form-wrap">
					<?php
					if ( $form_id ) {
						echo do_shortcode( '[gravityform id="' . $form_id . '" title="false" description="false" ajax="true"]' );
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>

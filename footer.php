<?php
/**
 * Footer template.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$email     = antispambot( cb_inspired2024_get_setting( 'contact_email' ) );
$jude      = cb_inspired2024_get_setting( 'contact_judith' );
$emily     = cb_inspired2024_get_setting( 'contact_emily' );
$socials   = array(
	'instagram' => cb_inspired2024_get_setting( 'social_instagram_url' ),
	'facebook'  => cb_inspired2024_get_setting( 'social_facebook_url' ),
	'linkedin'  => cb_inspired2024_get_setting( 'social_linkedin_url' ),
);
?>
</main>
<div id="footer-top"></div>
<footer class="footer pt-5">
	<div class="footer__overlay"></div>
	<div class="container-xl pb-4">
		<div class="mb-4">
			<a href="<?= esc_url( home_url( '/' ) ); ?>">
				<img src="<?= esc_url( get_stylesheet_directory_uri() . '/img/ied_logo_white.svg' ); ?>" alt="Inspired Earth Design" width="730" height="320" class="logo mb-4">
			</a>
		</div>
		<div class="row pb-4">
			<div class="col-sm-6 col-lg-3 mb-2">
				<div class="footer__title">About Us</div>
				<?php wp_nav_menu( array( 'theme_location' => 'footer_menu1' ) ); ?>
				<div class="footer__title mt-4">Design Services</div>
				<?php wp_nav_menu( array( 'theme_location' => 'footer_menu2' ) ); ?>
			</div>
			<div class="col-sm-6 mb-2">
				<div class="footer__title">Portfolio</div>
				<ul class="menu cols-lg-2">
					<?php
					$portfolio = new WP_Query(
						array(
							'post_type'      => 'portfolio',
							'posts_per_page' => -1,
						)
					);
					while ( $portfolio->have_posts() ) {
						$portfolio->the_post();
						?>
					<li class="menu-item menu-item-type-post_type menu-item-object-page"><a href="<?= esc_url( get_permalink() ); ?>"><?= esc_html( get_the_title() ); ?></a></li>
						<?php
					}
					wp_reset_postdata();
					?>
				</ul>
			</div>
			<div class="col-sm-6 col-lg-3 mb-2">
				<div class="footer__title">Contact Us</div>
				<ul>
					<?php if ( $email ) { ?>
					<li><a href="mailto:<?= esc_attr( $email ); ?>"><?= esc_html( $email ); ?></a></li>
					<?php } ?>
					<?php if ( $jude ) { ?>
					<li>Jude Yeo: <a href="tel:<?= esc_attr( parse_phone( $jude ) ); ?>"><?= esc_html( $jude ); ?></a></li>
					<?php } ?>
					<?php if ( $emily ) { ?>
					<li>Emily Grayshaw: <a href="tel:<?= esc_attr( parse_phone( $emily ) ); ?>"><?= esc_html( $emily ); ?></a></li>
					<?php } ?>
				</ul>
				<address class="footer__address">
					18 Lammas Road<br>Godalming<br>Surrey<br>GU7 1YL
				</address>
				<div class="footer__socials">
					<?php
					foreach ( $socials as $icon => $url ) {
						if ( $url ) {
							?>
					<a href="<?= esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?= esc_attr( ucfirst( $icon ) ); ?>"><?= get_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<?php
						}
					}
					?>
				</div>
			</div>
		</div>
	</div>
	<div class="colophon">
		<div class="container-xl">
			<div>&copy; <?= esc_html( gmdate( 'Y' ) ); ?> Inspired Earth Design Ltd. Registered in England, No. 13515175</div>
			<nav class="colophon__links" aria-label="Legal and credits">
				<ul>
					<li><a href="/privacy/">Privacy Policy</a></li>
					<li><a href="/cookies/">Cookie Preferences</a></li>
					<li><a href="https://www.chillibyte.co.uk/" rel="nofollow noopener" target="_blank" class="cb" aria-label="Digital Marketing by Chillibyte (opens in a new tab)" title="Digital Marketing by Chillibyte"></a></li>
				</ul>
			</nav>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

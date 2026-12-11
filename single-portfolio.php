<?php
/**
 * Single portfolio item.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();
	$title   = get_the_title();
	$gallery = array_values( array_filter( array_map( 'absint', (array) get_post_meta( get_the_ID(), 'gallery', true ) ) ) );
	$logos   = array_values( array_filter( array_map( 'absint', (array) get_post_meta( get_the_ID(), 'panel_logos', true ) ) ) );

	// Hero: the first gallery image — or, if that one is portrait (it would crop badly across the
	// full width), the first landscape image. The hero image is not repeated in the grid.
	$hero_id = 0;
	foreach ( $gallery as $i => $image_id ) {
		$meta = wp_get_attachment_metadata( $image_id );
		if ( empty( $meta['width'] ) || empty( $meta['height'] ) || $meta['width'] >= $meta['height'] ) {
			$hero_id = $image_id;
			unset( $gallery[ $i ] );
			break;
		}
	}
	$gallery  = array_values( $gallery );
	$total    = count( $gallery );
	$hero_alt = trim( (string) ( $hero_id ? get_post_meta( $hero_id, '_wp_attachment_image_alt', true ) : '' ) );
	if ( '' === $hero_alt ) {
		$hero_alt = $title; // No alt set on the image: describe it by the project it shows.
	}
	?>
<article>
	<?php if ( $hero_id ) { ?>
	<header class="pf__hero">
		<?= wp_get_attachment_image( $hero_id, 'full', false, array( 'class' => 'pf__hero-image', 'alt' => $hero_alt, 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="pf__hero-inner container-xl post__hero-inner">
			<?php
			if ( function_exists( 'yoast_breadcrumb' ) ) {
				yoast_breadcrumb( '<nav class="post__breadcrumbs" aria-label="Breadcrumb"><p id="breadcrumbs">', '</p></nav>' );
			}
			?>
			<h1 class="pf__title pf__title--hero"><?= esc_html( $title ); ?></h1>
		</div>
	</header>
	<?php } ?>
	<div class="container-xl pf<?= $hero_id ? ' pf--has-hero' : ''; ?>">
		<?php if ( ! $hero_id ) { ?>
		<?php
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<nav class="post__breadcrumbs" aria-label="Breadcrumb"><p id="breadcrumbs">', '</p></nav>' );
		}
		?>
		<h1 class="pf__title"><?= esc_html( $title ); ?></h1>
		<?php } ?>
		<?php $body_html = cb_inspired2024_portfolio_heading_levels( do_shortcode( do_blocks( get_the_content() ) ) );
		$credits   = array_values( array_filter( (array) get_post_meta( get_the_ID(), 'panel_credits', true ), static fn( $c ) => ! empty( $c['name'] ) ) ); ?>
		<div class="pf__layout<?= ( $credits || $logos ) ? ' pf__layout--aside' : ''; ?>">
			<div class="pf__body"><?= $body_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output ?></div>
			<?php if ( $credits || $logos ) { ?>
			<aside class="pf__meta" aria-label="Project credits">
				<?php if ( $logos ) { ?>
				<ul class="pf__logos">
					<?php
					foreach ( $logos as $logo_id ) {
						$logo_alt = trim( (string) get_post_meta( $logo_id, '_wp_attachment_image_alt', true ) );
						if ( '' === $logo_alt ) {
							$logo_alt = get_the_title( $logo_id ); // e.g. "APL Finalist 2027".
						}
						?>
					<li><?= wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'pf__logo', 'alt' => $logo_alt ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
					<?php } ?>
				</ul>
				<?php } ?>
				<?php if ( $credits ) { ?>
				<dl>
					<?php foreach ( $credits as $credit ) { ?>
					<div>
						<?php if ( ! empty( $credit['label'] ) ) { ?><dt><?= esc_html( $credit['label'] ); ?></dt><?php } ?>
						<dd>
							<?php if ( ! empty( $credit['url'] ) ) { ?>
							<a href="<?= esc_url( $credit['url'] ); ?>" target="_blank" rel="noopener"><?= esc_html( $credit['name'] ); ?><span class="visually-hidden"> (opens in a new tab)</span></a>
							<?php } else { ?>
							<?= esc_html( $credit['name'] ); ?>
							<?php } ?>
						</dd>
					</div>
					<?php } ?>
				</dl>
				<?php } ?>
			</aside>
			<?php } ?>
		</div>
		<?php
		if ( $gallery ) {
			?>
		<div class="pf__grid" role="list" aria-label="<?= esc_attr( sprintf( 'Photographs of %s', $title ) ); ?>">
			<?php
			$landscape_count = 0;
			foreach ( $gallery as $n => $image_id ) {
				$meta     = wp_get_attachment_metadata( $image_id );
				$w        = (int) ( $meta['width'] ?? 0 );
				$h        = (int) ( $meta['height'] ?? 0 );
				$portrait = $w && $h && ( $h / $w ) > 1.15;
				$classes  = 'pf__tile';
				if ( $portrait ) {
					$classes .= ' pf__tile--tall';
				} else {
					// Every sixth landscape image is a feature tile (2 × 2), for rhythm.
					++$landscape_count;
					if ( 0 === ( $landscape_count - 1 ) % 6 && $landscape_count > 1 ) {
						$classes .= ' pf__tile--feature';
					}
				}
				$caption = wp_get_attachment_caption( $image_id );
				$alt     = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );
				if ( '' === $alt ) {
					$alt = sprintf( '%s, photograph %d of %d', $title, $n + 1, $total );
				}
				$sizes = str_contains( $classes, 'feature' ) ? '(min-width: 992px) 50vw, 100vw' : '(min-width: 992px) 25vw, (min-width: 576px) 33vw, 50vw';
				?>
			<a role="listitem" href="<?= esc_url( wp_get_attachment_image_url( $image_id, 'full' ) ); ?>" data-lightbox="gallery" data-caption="<?= esc_attr( $caption ); ?>" aria-label="<?= esc_attr( sprintf( 'View photograph %d of %d, larger', $n + 1, $total ) ); ?>" class="<?= esc_attr( $classes ); ?>">
				<?= wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'pf__image', 'alt' => $alt, 'sizes' => $sizes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
				<?php
			}
			?>
		</div>
			<?php
		}
		?>
	<div class="pf_nav">
		<?php
		$prev_post = get_previous_post_link( '%link', '%title' );
		echo $prev_post ? '<div class="previous-link">' . $prev_post . '</div>' : '<div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$next_post = get_next_post_link( '%link', '%title' );
		echo $next_post ? '<div class="next-link">' . $next_post . '</div>' : '<div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</div>
	</div>
</article>
	<?php
	// Closing CTA: same look as the page CTAs (poster image, parallax). The default image ships with the
	// theme (img/cta-bg.webp), so it has no Media Library dependency; filter `cb_inspired2024_portfolio_cta_image`
	// with an attachment ID to use a different one.
	$cta_image = (int) apply_filters( 'cb_inspired2024_portfolio_cta_image', 0 );
	$cta_attrs = array(
		'title'      => 'Get in Touch',
		'level'      => 'h2',
		'content'    => "Let's Start the Conversation",
		'linkText'   => 'Contact Us',
		'linkUrl'    => '/contact-us/',
		'linkTarget' => false,
		'parallax'   => true,
	);
	if ( $cta_image && wp_attachment_is_image( $cta_image ) ) {
		$cta_attrs['bgImageId']  = $cta_image;
		$cta_attrs['bgImageUrl'] = (string) wp_get_attachment_url( $cta_image );
	} else {
		$cta_attrs['bgImageUrl'] = get_theme_file_uri( 'img/cta-bg.webp' );
	}
	echo do_blocks( '<!-- wp:cb-inspired2024/cb-cta ' . wp_json_encode( $cta_attrs ) . ' /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block render output.
}

get_footer();

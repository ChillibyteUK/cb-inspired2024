<?php
/**
 * Block template for CB Portfolio.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$anchor = $attributes['anchor'] ?? '';

if ( $anchor ) {
	?>
	<a id="<?php echo esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="portfolio">
	<div class="container-xl my-auto py-5">
		<h2 class="mb-5" data-aos="fade">Portfolio</h2>
		<div class="portfolio__swiper swiper-container mb-3">
			<div class="swiper-wrapper">
				<?php
				$q = new WP_Query(
					array(
						'post_type'      => 'portfolio',
						'posts_per_page' => 9,
					)
				);
				$d = 0;
				while ( $q->have_posts() ) {
					$q->the_post();
					?>
					<div class="swiper-slide" data-aos="fade-in" data-aos-delay="<?php echo esc_attr( $d ); ?>">
						<a class="portfolio__card" href="<?php echo esc_url( get_the_permalink() ); ?>">
							<span class="portfolio__media"><?php echo get_the_post_thumbnail( get_the_ID(), 'full', array( 'class' => 'portfolio__image', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-generated markup. ?></span>
							<h3 class="h4 mt-3"><?php echo esc_html( get_the_title() ); ?></h3>
						</a>
					</div>
					<?php
					$d += 200;
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
		<div class="swiper-controls gap-4">
			<div class="swiper-button-prev"></div>
			<div class="swiper-button-next"></div>
		</div>
	</div>
</section>

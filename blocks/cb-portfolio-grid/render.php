<?php
/**
 * Block template for CB Portfolio Grid.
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
<section class="portfolio_grid py-5">
	<div class="container-xl">
		<div class="row gap-4">
		<?php
		$q = new WP_Query(
			array(
				'post_type'      => 'portfolio',
				'posts_per_page' => -1,
			)
		);

		while ( $q->have_posts() ) {
			$q->the_post();
			?>
		<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="col-sm-6 col-lg-4 portfolio_grid__card">
			<div class="portfolio_grid__image"><?php echo get_the_post_thumbnail( get_the_ID(), 'full', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-generated markup. ?></div>
			<div class="portfolio_grid__title"><?php echo esc_html( get_the_title() ); ?></div>
		</a>
			<?php
		}
		wp_reset_postdata();
		?>
		</div>
	</div>
</section>

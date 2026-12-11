<?php
/**
 * Latest News Block Template.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$anchor = $attributes['anchor'] ?? '';

$q = new WP_Query(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
	)
);

if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="latest_news py-5">
	<div class="container-xl">
		<h2 class="mb-4">Latest News</h2>
		<div class="row gap-4 latest_news__grid">
			<?php
			while ( $q->have_posts() ) {
				$q->the_post();
				?>
			<div class="col-md-4">
				<a href="<?= esc_url( get_the_permalink() ); ?>"
					class="latest_news__card h-100">
					<div class="latest_news__image">
						<img src="<?= esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>"
							alt="<?= esc_attr( get_the_title() ); ?>">
					</div>
					<div class="latest_news__inner">
						<h3><?= esc_html( get_the_title() ); ?></h3>
						<div class="latest_news__date">
							<?= esc_html( get_the_date( 'j M Y' ) ); ?>
						</div>
						<div class="latest_news__excerpt">
							<?= wp_kses_post( cb_inspired2024_news_excerpt( get_the_ID() ) ); ?>
						</div>
					</div>
				</a>
			</div>
				<?php
			}
			wp_reset_postdata();
			?>
		</div>
		<div class="text-center py-4">
			<a href="/blog/" class="btn btn-outline">All news</a>
		</div>
	</div>
</section>

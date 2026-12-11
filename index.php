<?php
/**
 * Blog index (posts page).
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

get_header();
$img = get_the_post_thumbnail_url( get_option( 'page_for_posts' ), 'full' );
?>
	<section class="hero hero--short">
		<div class="carousel carousel-fade">
			<div class="carousel-inner">
				<img src="<?= esc_url( $img ); ?>" class="d-block w-100" alt="">
			</div>
		</div>
		<div class="hero__inner">
			<div class="container-xl my-auto">
				<div class="row">
					<div class="col-md-6">
						<h1>Inspired Earth Blog</h1>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="news">
		<div class="container-xl py-5">
			<div class="news__grid">
				<?php
				$news = new WP_Query(
					array(
						'post_type'      => 'post',
						'post_status'    => 'publish',
						'posts_per_page' => -1,
						'orderby'        => 'publish_date',
						'order'          => 'DESC',
					)
				);
				while ( $news->have_posts() ) {
					$news->the_post();
					?>
				<a class="latest_news__card" href="<?= esc_url( get_permalink() ); ?>">
					<?php if ( has_post_thumbnail() ) { ?>
					<div class="latest_news__image">
						<img src="<?= esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>" alt="">
					</div>
					<?php } ?>
					<div class="latest_news__inner">
						<h3><?= esc_html( get_the_title() ); ?></h3>
						<div class="latest_news__date"><?= esc_html( get_the_date( 'j M Y' ) ); ?></div>
						<div class="latest_news__excerpt"><?= wp_kses_post( cb_inspired2024_news_excerpt( get_the_ID() ) ); ?></div>
					</div>
				</a>
					<?php
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php
get_footer();

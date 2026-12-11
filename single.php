<?php
/**
 * Single blog post.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();
	$thumb_id  = get_post_thumbnail_id();
	$image_alt = trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) );
	$minutes   = (int) estimate_reading_time_in_minutes( get_the_content(), 200, true );
	$blocks    = parse_blocks( get_the_content() );

	$meta = static function () use ( $minutes ) {
		?>
		<p class="post__meta">
			<time datetime="<?= esc_attr( get_the_date( 'c' ) ); ?>"><?= esc_html( get_the_date( 'j F Y' ) ); ?></time>
			<?php if ( $minutes ) { ?>
			<span><?= esc_html( $minutes . ' min read' ); ?></span>
			<?php } ?>
		</p>
		<?php
	};
	$breadcrumbs = static function () {
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<nav class="post__breadcrumbs" aria-label="Breadcrumb"><p id="breadcrumbs">', '</p></nav>' );
		}
	};
	?>
<article class="post">
	<?php if ( $thumb_id ) { ?>
	<header class="post__hero pf__hero">
		<?= wp_get_attachment_image( $thumb_id, 'full', false, array( 'class' => 'post__hero-image pf__hero-image', 'alt' => $image_alt, 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="post__hero-inner pf__hero-inner container-xl">
			<?php $breadcrumbs(); ?>
			<h1 class="post__title pf__title pf__title--hero"><?= esc_html( get_the_title() ); ?></h1>
			<?php $meta(); ?>
		</div>
	</header>
	<?php } else { ?>
	<header class="post__head container-xl">
		<?php $breadcrumbs(); ?>
		<h1 class="post__title"><?= esc_html( get_the_title() ); ?></h1>
		<?php $meta(); ?>
	</header>
	<?php } ?>

	<div class="post__body">
		<?php
		foreach ( $blocks as $block ) {
			echo do_shortcode( render_block( $block ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</div>
</article>

<nav class="container-xl post__nav" aria-label="More posts">
	<div class="pf_nav">
		<?php
		$prev_post = get_previous_post_link( '%link', '%title' );
		echo $prev_post ? '<div class="previous-link">' . $prev_post . '</div>' : '<div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$next_post = get_next_post_link( '%link', '%title' );
		echo $next_post ? '<div class="next-link">' . $next_post . '</div>' : '<div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</div>
</nav>

<?php
	$cat_ids = wp_list_pluck( get_the_category(), 'term_id' );
	$related = new WP_Query(
		array(
			'post_type'      => 'post',
			'category__in'   => $cat_ids,
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
		)
	);
	if ( $related->post_count < 3 ) { // top up with the latest, so there are always three.
		$exclude = array_merge( array( get_the_ID() ), wp_list_pluck( $related->posts, 'ID' ) );
		$more    = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 3 - $related->post_count,
				'post__not_in'   => $exclude,
			)
		);
		$related->posts      = array_merge( $related->posts, $more->posts );
		$related->post_count = count( $related->posts );
	}
	if ( $related->post_count ) {
		?>
<section class="news post__related">
	<div class="container-xl py-5">
		<h2 class="h3 mb-4">More news</h2>
		<div class="news__grid">
			<?php
			foreach ( $related->posts as $rp ) {
				$GLOBALS['post'] = $rp; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( $rp );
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
	}
}

get_footer();

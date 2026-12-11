<?php
/**
 * Block template for CB Short Hero.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$title    = $attributes['title'] ?? '';
$subtitle = $attributes['subtitle'] ?? '';
$slides   = $attributes['slidesIds'] ?? array();
$slides   = is_array( $slides ) ? $slides : array();
?>
<section class="hero hero--short">
    <div class="carousel slide carousel-fade" data-carousel>
        <div class="carousel-inner">
            <?php
            $active = 'active';
            foreach ( $slides as $slide ) {
                $img = wp_get_attachment_image_url( $slide, 'full' );
            	?>
                <div class="carousel-item <?= esc_attr( $active ); ?>">
                    <img src="<?= esc_url( $img ); ?>" class="d-block w-100" alt="">
                </div>
            	<?php
                $active = '';
            }
            ?>
        </div>
        <?php
		$l = count( $slides );
		if ( $l > 1 ) {
			?>
        <div class="carousel-indicators">
			<?php
                $active = 'active';
			for ( $i = 0; $i < $l; $i++ ) {
				?>
                <button type="button"
                    data-slide-to="<?= esc_attr( $i ); ?>"
                    class="<?= esc_attr( $active ); ?>" aria-current="<?= $active ? 'true' : 'false'; ?>"
                    aria-label="Slide <?= esc_attr( $i ); ?>"></button>
                    <?php
                    $active = '';
			}
			?>
        </div>
			<?php
		}
		?>
    </div>
    <div class="hero__inner">
        <div class="container-xl my-auto">
            <div class="row">
                <div class="col-md-6">
                    <h1>
                        <?= esc_html( $title ); ?>
                    </h1>
					<?php
					if ( $subtitle ) {
						?>
					<h2>
						<?= esc_html( $subtitle ); ?>
					</h2>
						<?php
					}
					?>
                </div>
            </div>
        </div>
    </div>
</section>

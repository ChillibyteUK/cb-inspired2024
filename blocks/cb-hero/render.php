<?php
/**
 * Block template for CB Hero.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$title   = $attributes['title'] ?? '';
$content = $attributes['content'] ?? '';
$slides  = $attributes['slidesIds'] ?? array();
$slides  = is_array( $slides ) ? $slides : array();
?>
<section class="hero">
    <div class="carousel slide carousel-fade" data-carousel>
        <div class="carousel-inner">
            <?php
            $active = 'active';
            foreach ( $slides as $s ) {
                $img = wp_get_attachment_image_url( $s, 'full' );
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
    <div class="hero__inner" data-aos="fade">
        <div class="container-xl my-auto">
            <div class="row">
                <div class="col-md-6 offset-md-6">
                    <?php
                    if ( $title ) {
                    	?>
                        <div class="h1">
                            <?= esc_html( $title ); ?>
                        </div>
                    	<?php
                    }
                    if ( $content ) {
                    	?>
                        <h1 class="hero__content">
                            <?= esc_html( $content ); ?>
                        </h1>
                    	<?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

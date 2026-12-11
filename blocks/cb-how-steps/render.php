<?php
/**
 * Block template for CB How Steps.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$btitle     = $attributes['title'] ?? '';
$steps      = $attributes['steps'] ?? array();
$section_id = $attributes['anchor'] ?? '';
$extra      = ( $attributes['className'] ?? '' ) ?: 'py-5';

if ( empty( $steps ) || ! is_array( $steps ) ) {
    return;
}

?>
<section class="cb-how-steps has-bg--light <?= esc_attr( $extra ); ?>" id="<?= esc_attr( $section_id ); ?>">
    <div class="container">
        <?php
        if ( $btitle ) {
            ?>
            <div class="row">
                <div class="col-12">
                    <h2 class="cb-how-steps__title"><?= esc_html( $btitle ); ?></h2>
                </div>
            </div>
            <?php
        }
        ?>

        <div class="row gap-4 pb-4">
            <?php
            foreach ( array_slice( $steps, 0, 3 ) as $index => $step ) {
                ?>
                <div class="col-md-4">
                    <article class="cb-how-steps__step">
                        <div class="cb-how-steps__number"><?= esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></div>

                        <?php if ( ! empty( $step['stepTitle'] ) ) : ?>
                            <h3 class="cb-how-steps__step-title"><?= esc_html( $step['stepTitle'] ); ?></h3>
                        <?php endif; ?>

                        <?php if ( ! empty( $step['stepDetail'] ) ) : ?>
                            <div class="cb-how-steps__detail"><?= wp_kses_post( wpautop( esc_html( $step['stepDetail'] ) ) ); ?></div>
                        <?php endif; ?>
                    </article>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>

<?php
/**
 * Block template for CB Video Hero.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$video_url  = $attributes['video'] ?? '';
$video_webm = $attributes['videoWebm'] ?? '';
$poster_id  = (int) ( $attributes['posterId'] ?? 0 );
$poster_url = $poster_id ? wp_get_attachment_image_url( $poster_id, 'full' ) : ( $attributes['posterUrl'] ?? '' );
$title     = $attributes['title'] ?? '';
// Body copy is inner blocks ($content from WordPress); un-migrated posts still carry the old `content` attribute.
$legacy    = $attributes['content'] ?? '';
$body_html = '' !== trim( wp_strip_all_tags( (string) $content ) ) ? $content : nl2br( wp_kses_post( $legacy ) );
$images    = $attributes['logosIds'] ?? array();
?>
<section class="video_hero">
    <video class="video_hero__video position-absolute top-50 start-50 translate-middle w-100 h-100 object-fit-cover" autoplay muted loop playsinline<?= $poster_url ? ' poster="' . esc_url( $poster_url ) . '"' : ''; ?>>
        <?php if ( $video_webm ) : ?>
        <source src="<?= esc_url( $video_webm ); ?>" type="video/webm; codecs=av01.0.08M.08">
        <?php endif; ?>
        <source src="<?= esc_url( $video_url ); ?>" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="video_hero__inner">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-xl-6 video_hero__stack">
                <div class="video_hero__content text-white" data-aos="fade-up">
                    <h1 class="has-white-color video_hero__title"><?= esc_html( $title ); ?></h1>
                    <div class="has-500-font-size"><?= $body_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inner blocks are escaped by their own renderers; legacy text goes through kses. ?></div>
                    <div class="d-flex flex-wrap gap-3 my-4">
                        <a href="/contact-us/" class="btn btn-white">Enquire</a>
                        <a href="/portfolio/" class="btn btn-outline-white">Portfolio</a>
                    </div>
                </div>
                <?php if ( $images && is_array( $images ) ) { ?>
                <div class="video_hero__badges" data-aos="fade-up" data-aos-delay="150">
                    <?php
                    foreach ( $images as $image ) {
                        echo wp_get_attachment_image( $image, 'large', false, array( 'class' => 'video_hero__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-escaped markup.
                    }
                    ?>
                </div>
                <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php if ( $video_url ) { ?>
    <div class="video_hero__controls container">
    <button type="button" class="video_hero__pause" aria-label="Pause background video" data-label-pause="Pause background video" data-label-play="Play background video">
        <svg class="video_hero__icon-pause" width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><rect x="3" y="2" width="3.5" height="12" rx="0.5"/><rect x="9.5" y="2" width="3.5" height="12" rx="0.5"/></svg>
        <svg class="video_hero__icon-play" width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4 2.5v11a.5.5 0 0 0 .77.42l8.5-5.5a.5.5 0 0 0 0-.84l-8.5-5.5A.5.5 0 0 0 4 2.5z"/></svg>
    </button>
    </div>
    <?php } ?>
</section>

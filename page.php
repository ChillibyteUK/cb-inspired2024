<?php
/**
 * Page template — pages are built from full-width blocks, so the content is
 * printed straight into <main> (header.php opens it) with no container.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();
	the_content();
}

get_footer();

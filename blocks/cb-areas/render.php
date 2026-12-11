<?php
/**
 * Block template for CB Areas.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

$anchor = $attributes['anchor'] ?? '';
$btitle = $attributes['title'] ?? '';
$intro  = $attributes['intro'] ?? '';

if ( $anchor ) {
	?>
<a id="<?= esc_attr( $anchor ); ?>" class="anchor"></a>
	<?php
}
?>
<section class="areas py-5">
	<div class="areas__content container-xl">
		<?php
		if ( $btitle ) {
			?>
		<h2><?= esc_html( $btitle ); ?></h2>
			<?php
		}
		if ( $intro ) {
			?>
		<div class="areas__intro w-md-75 mx-auto mb-4"><?= esc_html( $intro ); ?></div>
			<?php
		}
		?>
		<div class="areas__areas">
			<?php
			// Display areas from areas taxonomy.
			cb_render_areas_we_cover_from_taxonomy();
			?>
		</div>
	</div>
</section>

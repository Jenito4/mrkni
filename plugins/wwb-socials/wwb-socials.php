<?php
/**
 * Plugin Name:       Webwings block - socials
 * Description:       Webwings block - socials
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-socials
 *
 * @package           webwings-blocks
 */

/**
 * Registers the block using the metadata loaded from the `block.json` file.
 * Behind the scenes, it registers also all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://developer.wordpress.org/block-editor/how-to-guides/block-tutorial/writing-your-first-block-type/
 */

function webwings_blocks_wwb_socials_block_init() {
	register_block_type( __DIR__, ['render_callback' => 'wwb_socials_render'] );
}
add_action( 'init', 'webwings_blocks_wwb_socials_block_init' );

function wwb_socials_render($attr, $content) {
	$acf = get_fields('options');

	$facebook = getProperty($acf, 'facebook');
	$instagram = getProperty($acf, 'instagram');
	$youtube = getProperty($acf, 'youtube');
	$linkedin = getProperty($acf, 'linkedin');


	$output = '<div class="wwb-socials">';

	ob_start();
?>
	<div class="wwb-socials__socials">
		<?php if($facebook): ?>
			<a class="wwb-contact__facebook" href="<?= $facebook ?>" target="_blank">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#fb"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($instagram): ?>
			<a class="wwb-socials__instagram" href="<?= $instagram ?>" target="_blank">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#instagram"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($youtube): ?>
			<a class="wwb-socials__youtube" href="<?= $youtube ?>" target="_blank">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#youtube"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($linkedin): ?>
			<a class="wwb-socials__linkedin" href="<?= $linkedin ?>" target="_blank">
				<svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#linkedin"></use></svg>
			</a>
		<?php endif; ?>
		</div>

<?php
	$output .= ob_get_contents();
	ob_end_clean();

	$output .= '</div>';

	return $output;
}



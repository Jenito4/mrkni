<?php
/**
 * Plugin Name:       Webwings block - Rating
 * Description:       Hodnocení společnosti
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-rating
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
function webwings_blocks_wwb_rating_block_init() {
	register_block_type( __DIR__, ['render_callback' => 'wwb_rating_render'] );
}
add_action( 'init', 'webwings_blocks_wwb_rating_block_init' );

function wwb_rating_render($attr) {
	$acf = get_fields('options');
	$output = '';

	$facebookLink = getProperty($acf, 'facebook');
	$googleLink = 'https://www.google.com/search?q=mrkninareality'; // well well ..


		$firmy = getProperty($acf, 'firmy'); //widget
		$google = getProperty($acf, 'google'); //rating
		$fb = getProperty($acf, 'fb'); //rating

		$output .= '<div class="wwb-rating">';
		ob_start();
		?>

		<?php if($google): ?>
			<a href="<?= $googleLink ?>" class="wwb-rating__google">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#google-color"></use></svg>
				<span><strong><?= $google ?></strong>&nbsp;/&nbsp;5</span>
			</a>
		<?php endif; ?>

		<?php if($fb): ?>
			<a href="<?= $facebookLink ?>" class="wwb-rating__fb">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#fb-color"></use></svg>
				<span><strong><?= $fb ?></strong>&nbsp;/&nbsp;5</span>
			</a>
		<?php endif; ?>

		<?php if($firmy): ?>
			<div class="wwb-rating__firmy">
				<?= $firmy ?>
			</div>
		<?php endif;?>


		<?php
		$output .= ob_get_contents();
		ob_end_clean();

		$output .= '</div>';

	return $output;
}

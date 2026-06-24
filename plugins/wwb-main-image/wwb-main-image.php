<?php
/**
 * Plugin Name:       Webwings block - Main Image
 * Description:       Webwings block - Main Image
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-main-image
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
function webwings_blocks_wwb_main_image_block_init() {
	register_block_type( __DIR__, ['render_callback' => 'wwb_main_image_block_render'] );
}
add_action( 'init', 'webwings_blocks_wwb_main_image_block_init' );

function wwb_main_image_block_render($attr, $content) {
	$makleri = get_posts(['post_type' => 'makler', 'posts_per_page' => -1, 'meta_key' => 'showOnFrontpage', 'meta_value' => 1]);
	if ($makleri) {
		$random3 = array_rand($makleri, 3); // get 3 random makler
		shuffle($random3); // reorder them
	} else {
		$random3 = [];
	}

	ob_start();

	?>
	<div class="mainImage__container">
		<div class="mainImage">
			<div class="wwb-hero">
				<div class="wwb-hero__left">
					<p class="wwb-hero__preheading" data-aos="fade-right" data-aos-delay="0"><?= $attr['titleSmall'] ?></p>
					<h1 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000"><?= $attr['titleMain'] ?></h1>
					<p class="wwb-hero__content" data-aos="fade-up" data-aos-delay="700"><?= $attr['content'] ?></p>
					<div data-aos="fade-up" data-aos-delay="1000"><?= $content ?></div>
				</div>
			</div>
		</div>
	</div>
	<?php
	$output = ob_get_contents();
	ob_end_clean();

	return $output;
}

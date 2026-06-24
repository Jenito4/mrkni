<?php
/**
 * Plugin Name:       Webwings block - Services
 * Description:       Webwings block - Services
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-services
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
function create_block_wwb_services_block_init() {
	register_block_type( __DIR__, array('render_callback' => 'wwb_services_render') );
}
add_action( 'init', 'create_block_wwb_services_block_init' );


function wwb_services_render($attr) {
	$output = '<div class="wwb-services" data-aos="fade-up">';

	ob_start();

		$acf = get_field('services', 'option');
		?>
			<div class="wwb-service" data-aos="fade-up">
				<?php
					foreach($acf as $item) {
				?>

				<a href="<?= $item['link'] ?>">
					<div class="flip-card" tabIndex="0">
						<div class="flip-card-inner">
							<?php /* <div class="flip-card-front" style="background-image: url('<?= $item['image']['url'] ?>');"> */ ?>
							<div class="flip-card-front" style="background-image: url('<?= $item['image']['sizes']['medium'] ?>');">
								<h3><?= $item['title'] ?></h3>
							</div>
							<div class="flip-card-back">
								<p><?= $item['text'] ?></p>
							</div>
						</div>
					</div>
				</a>

				<?php
					}
				?>
			</div>


		<?php

	$output .= ob_get_contents();
	ob_end_clean();

	$output .= '</div>';

	return $output;
}


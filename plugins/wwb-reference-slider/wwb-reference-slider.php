<?php
/**
 * Plugin Name:       Webwings block - Reference slider
 * Description:       Webwings block - Reference slider
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-reference-slider
 *
 * @package           create-block
 */

/**
 * Registers the block using the metadata loaded from the `block.json` file.
 * Behind the scenes, it registers also all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://developer.wordpress.org/block-editor/how-to-guides/block-tutorial/writing-your-first-block-type/
 */
function create_block_wwb_reference_slider_block_init() {
	register_block_type( __DIR__, array('render_callback' => 'wwb_reference_render'));
}
add_action( 'init', 'create_block_wwb_reference_slider_block_init' );

add_filter('the_content', 'enque_if_reference_present');

function enque_if_reference_present($content = "")
{
	if (has_block('create-block/wwb-reference-slider')) {
		wp_enqueue_script('wwb-reference-slider', plugin_dir_url(__DIR__ . '/src/initSwiper.js') . 'initSwiper.js', [], '1.0.1', true);
	}

	return $content;
}

function wwb_reference_render($attr, $content) {
	$reviews = get_field('reviews', 'option');
	//dump($reviews);die;
	$output = '<div class="wwb-reference-slider"><div class="swiper"><div class="swiper-wrapper">';

	foreach($reviews as $item) {
		ob_start();
		?>

		<div class="swiper-slide">
			<div class="wwb-reference-slider__peson">
				<div class="wwb-reference-slider__image">
					<?php if ($item['image']): ?>
						<img src="<?= $item['image']['sizes']['medium'] ?>" alt="<?= $item['image']['title'] ?>"/>
					<?php elseif ($item['name']): ?>
						<div><?= $item['name'] ?></div>
					<?php endif; ?>
				</div>

				<div class="wwb-reviews__personInfo">
					<?php if ($item['name']): ?>
						<div class="wwb-reviews__personName">
							<?= $item['name'] ?>
						</div>
					<?php endif; ?>
<!--					--><?php //if ($item['rating'] && $item['service'] !== 'facebook'): ?>
<!---->
<!--						<div class="wwb-reviews__rating">-->
<!--							<div class="stars">-->
<!--								--><?php //$item['rating'] = (float)$item['rating']; ?>
<!--								--><?php //for ($totalRating = 5; $totalRating > 0; $totalRating--): ?>
<!--									--><?php //if ($item['rating'] > 0.5): ?>
<!--										<span class="star on"></span>-->
<!--									--><?php //elseif ($item['rating'] === 0.5): ?>
<!--										<span class="star half"></span>-->
<!--									--><?php //else: ?>
<!--										<span class="star"></span>-->
<!--									--><?php //endif; ?>
<!--									--><?php
//									$item['rating'] = $item['rating'] - 1;
//									?>
<!---->
<!--								--><?php //endfor; ?>
<!--							</div>-->
<!--						</div>-->
<!--					--><?php //endif; ?>
				</div>

		<!--<?php if ($item['service']): ?>
					<div class="wwb-reviews__right">
						<div class="wwb-reviews__service">
							<?php if ($item['service'] === 'facebook'): ?>
								<svg style="width: 24px;">
									<use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#fb-color"></use>
								</svg>
							<?php elseif ($item['service'] === 'google'): ?>
								<svg style="width: 24px;">
									<use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#google-color"></use>
								</svg>
							<?php elseif ($item['service'] === 'firmy.cz'): ?>
								<svg style="width: 64px;">
									<use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#firmy-color"></use>
								</svg>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>-->
			</div>

			<?php if ($item['text']): ?>
				<div class="wwb-reviews__text">
					<!-- &bdquo; &ldquo; &rdquo; -->
          <p><span class="wwb-reviews__text-quotes">&bdquo;</span><?= wp_strip_all_tags($item['text'], false) ?><span class="wwb-reviews__text-quotes">&rdquo;</span></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
		$output .= ob_get_contents();
		ob_end_clean();
	}

	$output .= '</div></div>';
  $output .= '<div class="wwb-reference-slider__pagination swiper-pagination"></div>';
	$output .= '<div class="wwb-reference-slider__prev swiper-button-prev"></div>';
	$output .= '<div class="wwb-reference-slider__next swiper-button-next"></div>';

	return $output;
}

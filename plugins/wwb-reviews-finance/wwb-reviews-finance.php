<?php
/**
 * Plugin Name:       Webwings block - reviews - finance
 * Description:       Webwings block - reviews - finance
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-reviews-finance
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
function webwings_blocks_wwb_reviews_finance_block_init() {
	register_block_type( __DIR__, ['render_callback' => 'wwb_reviews_finance_render'] );
}
add_action( 'init', 'webwings_blocks_wwb_reviews_finance_block_init' );


add_filter('the_content', 'enque_if_reviews_finance_present');

function enque_if_reviews_finance_present($content = "")
{
	if (has_block('webwings-blocks/wwb-reviews-finance')) {
		wp_enqueue_script('wwb-reviews-finance', plugin_dir_url(__DIR__ . '/src/initReviewsFinance.js') . 'initReviewsFinance.js', [], '1.0.0', true);
	}

	return $content;
}

function wwb_reviews_finance_render($attr) {
	$post = get_post();
	$postId = $post->ID;
//	dump($postId); die;

	if (get_post_type() === 'makler'){
	$acf1 = get_field('reviews-finance', 'option');
//	dump($acf1); die;
	} else {
		$acf2 = get_fields('options');
//		dump($acf2);
	}

		$output = '';
		$colors = ['#F9ED69', '#F08A5D', '#B83B5E', '#6A2C70'];


	if(isset($acf1)) {

	$mojeReviews = [];

	foreach ($acf1 as $key => $review) {
		if ($review['maklerReviews'] !== false) {
			$hodnoceniId = $review['maklerReviews']->ID;

			if ($hodnoceniId === $postId) {
				$mojeReviews[] = $review;
			}
		}
	}

		$output .= '<div class="wwb-reviews">';
		ob_start();

	foreach ($mojeReviews as $key => $review) {
		if($key > 2) {
			$reviewClass = 'reviewHidden';
		} else {
			$reviewClass = '';
		}

		$image = getProperty($review, 'image');
		$name = getProperty($review, 'name');
		$text = getProperty($review, 'text');
		$service = getProperty($review, 'service');
		$rating = getProperty($review, 'rating');



			?>

		<div class="wwb-reviews__review <?= $reviewClass ?>">

				<div class="wwb-reviews__reviewInner">
					<div class="wwb-reviews__top">
						<div class="wwb-reviews__left">
							<div class="wwb-reviews__image">
								<?php if ($image): ?>
									<img src="<?= $image['sizes']['thumbnail'] ?>" alt="<?= $name ?>"/>
								<?php elseif ($name): ?>
									<div style="background-color: <?= $colors[$key % (count($colors))]; ?>"><?= $name[0] ?></div>
								<?php endif; ?>
							</div>

							<div class="wwb-reviews__personInfo">
								<?php if ($name): ?>
									<div class="wwb-reviews__personName">
										<?= $name ?>
									</div>
								<?php endif; ?>
								<?php if ($rating && $service !== 'facebook'): ?>

									<div class="wwb-reviews__rating">
										<div class="stars">
											<?php $rating = (float)$rating; ?>
											<?php for ($totalRating = 5; $totalRating > 0; $totalRating--): ?>
												<?php if ($rating > 0.5): ?>
													<span class="star on"></span>
												<?php elseif ($rating === 0.5): ?>
													<span class="star half"></span>
												<?php else: ?>
													<span class="star"></span>
												<?php endif; ?>
												<?php
												$rating = $rating - 1;
												?>

											<?php endfor; ?>
										</div>
									</div>
								<?php endif; ?>
							</div>
						</div>
						<?php if ($service): ?>
							<div class="wwb-reviews__right">
								<div class="wwb-reviews__service">
									<?php if ($service === 'facebook'): ?>
										<svg style="width: 24px;">
											<use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#fb-color"></use>
										</svg>
    							<?php elseif ($item['service'] === 'instagram'): ?>
    								<svg style="width: 24px;">
    									<use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#instagram"></use>
    								</svg>
									<?php elseif ($service === 'google'): ?>
										<svg style="width: 24px;">
											<use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#google-color"></use>
										</svg>
									<?php elseif ($service === 'firmy.cz'): ?>
										<svg style="width: 64px;">
											<use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#firmy-color"></use>
										</svg>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
					<?php if ($text): ?>
						<div class="wwb-reviews__text">
							<?= $text ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php
//	dump($acf);
//	die;
//
//

	}
			$output .= ob_get_contents();
			ob_end_clean();

			$output .= '</div>';

			ob_start();
			if (count($mojeReviews) > 2) {
				?>
				<div class="wwb-reviews__loadMore">
					<a href="javascript:void(0);" class="btn--darkBlueInverted" data-load-more-reviews>Načíst další</a>
				</div>
				<?php
			}
		$output .= ob_get_contents();
		ob_end_clean();

	} elseif(isset($acf2['reviews-finance'])) {
		$output .= '<div class="wwb-reviews">';
			ob_start();

			$reviews = $acf2['reviews-finance'];
			krsort($reviews, true);
			$reviews = array_values($reviews);

			foreach($reviews as $k => $review):
				if($k > 4) {
					$reviewClass = 'reviewHidden';
				} else {
					$reviewClass = '';
				}

				$image = getProperty($review,'image');
				$name = getProperty($review,'name');
				$text = getProperty($review,'text');
				$service = getProperty($review,'service');
				$rating = getProperty($review,'rating');

				?>

				<div class="wwb-reviews__review <?= $reviewClass ?>">

					<div class="wwb-reviews__reviewInner">
						<div class="wwb-reviews__top">
							<div class="wwb-reviews__left">
								<div class="wwb-reviews__image">
									<?php if($image): ?>
										<img src="<?= $image['sizes']['thumbnail'] ?>" alt="<?= $name ?>" />
									<?php elseif ($name): ?>
										<div style="background-color: <?= $colors[$k % (count($colors))]; ?>"><?= $name[0] ?></div>
									<?php endif; ?>
								</div>

								<div class="wwb-reviews__personInfo">
									<?php if($name): ?>
										<div class="wwb-reviews__personName">
											<?= $name ?>
										</div>
									<?php endif; ?>
									<?php if($rating && $service !== 'facebook'): ?>

										<div class="wwb-reviews__rating">
											<div class="stars">
												<?php $rating = (float)$rating; ?>
												<?php for($totalRating = 5; $totalRating > 0; $totalRating--):?>
													<?php if($rating > 0.5): ?>
														<span class="star on"></span>
													<?php elseif($rating === 0.5): ?>
														<span class="star half"></span>
													<?php else: ?>
														<span class="star"></span>
													<?php endif; ?>
													<?php
													$rating = $rating - 1;
													?>

												<?php endfor; ?>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</div>
							<?php if($service): ?>
								<div class="wwb-reviews__right">
									<div class="wwb-reviews__service">
										<?php if($service === 'facebook'): ?>
											<svg style="width: 24px;"><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#fb-color"></use></svg>
										<?php elseif($service === 'google'): ?>
											<svg style="width: 24px;"><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#google-color"></use></svg>
										<?php elseif($service === 'firmy.cz'): ?>
											<svg style="width: 64px;"><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#firmy-color"></use></svg>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>
						<?php if($text): ?>
							<div class="wwb-reviews__text">
								<?= $text ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php

			endforeach;

			$output .= ob_get_contents();
			ob_end_clean();

			$output .= '</div>';

			ob_start();
			if (count($reviews) > 5) {
				?>
				<div class="wwb-reviews__loadMore">
					<a href="javascript:void(0);" class="btn--darkBlueInverted" data-load-more-reviews>Načíst další</a>
				</div>
				<?php
			}
			$output .= ob_get_contents();
			ob_end_clean();

	}

		return $output;

}

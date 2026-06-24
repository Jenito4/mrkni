<?php
/**
 * Plugin Name:       Webwings block - Makleri slider
 * Description:       Webwings block - Makleri slider
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-makleri-slider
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
function create_block_wwb_makleri_slider_block_init() {
	register_block_type( __DIR__, array('render_callback' => 'wwb_makleri_slider_render') );
}
add_action( 'init', 'create_block_wwb_makleri_slider_block_init' );

add_filter('the_content', 'enque_if_makleri_slider_present');

function enque_if_makleri_slider_present($content = "")
{
	if (has_block('create-block/wwb-makleri-slider')) {
		wp_enqueue_script('wwb-makleri-slider', plugin_dir_url(__DIR__ . '/src/initSwiper.js') . 'initSwiper.js', [], '1.0.0', true);
	}

	return $content;
}


function wwb_makleri_slider_render($attr, $content) {
	$posts = get_posts(['post_type' => 'makler', 'posts_per_page' => -1]);

	$output = '<div class="wwb-makleri-slider"><div class="swiper-frame" data-aos="fade-in-right"><div class="swiper"><div class="swiper-wrapper">';

	foreach($posts as $k => $post) {
		$acf = get_fields($post);

		$image = $acf['settings']['image']['ID'];

		ob_start();
		?>

		<div class="swiper-slide" data-makleri-slide="<?= $post->ID ?>">
			<?= wp_get_attachment_image($image, 'height', false) ?>
		</div>
		<?php

		$output .= ob_get_contents();
		ob_end_clean();
	}

	$output .= '</div></div>';

	$output .= '<div class="wwb-makleri-slide__pagination swiper-pagination"></div></div>';

	ob_start();
	foreach($posts as $k => $post) {
		$acf = get_fields($post);

		$title = $post->post_title;
		$role = $acf['settings']['role'];
		$text = $acf['settings']['motivationText'];

		$postUrl = get_permalink($post);
		$makleriArchiveUrl = get_permalink('367') . '#team';

		if (isset($acf['settings']['buttonMore']) && $acf['settings']['buttonMore'] !== '') {
			$btnMoreText = $acf['settings']['buttonMore'];
		} else {
			$btnMoreText = 'Více o makléři';
		}

		?>
		<?php if($k === 0): ?>
			<div class="wwb-makleri-slider__text active" data-makleri-slide-text="<?= $post->ID ?>">
		<?php else: ?>
			<div class="wwb-makleri-slider__text" data-makleri-slide-text="<?= $post->ID ?>">
		<?php endif; ?>
			<div class="wwb-makleri-slider__makler">
				<h3 class="wwb-makleri-slider__title"><?= $title ?></h3>
				<p class="wwb-makleri-slider__role"><?= $role ?></p>
			</div>
			<div class="wwb-makleri-slider__description">
				<?= $text ?>
			</div>

			<div class="wwb-makleri-slider__buttons">
				<a class="wwb-makleri-slider__buttonMore btn--blueInverted" href="<?= $postUrl ?>"><?= $btnMoreText ?></a>
				<a class="wwb-makleri-slider__buttonArchive" href="<?= $makleriArchiveUrl ?>">Další makléři</a>
			</div>
		</div>
	<?php
	}
	$output .= ob_get_contents();
	ob_end_clean();

	return $output;
}

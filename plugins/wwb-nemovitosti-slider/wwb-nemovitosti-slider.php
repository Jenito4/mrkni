<?php
/**
 * Plugin Name:       Webwings block - Nemovitosti slider
 * Description:       Webwings block - Nemovitosti slider
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-nemovitosti-slider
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
function create_block_wwb_nemovitosti_slider_block_init() {
	register_block_type( __DIR__, array('render_callback' => 'wwb_nemovitosti_render'));
}
add_action( 'init', 'create_block_wwb_nemovitosti_slider_block_init' );

add_filter('the_content', 'enque_if_nemovitosti_present');

function enque_if_nemovitosti_present($content = "")
{
    if (has_block('create-block/wwb-nemovitosti-slider')) {

        // Swiper CSS
        wp_enqueue_style(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
            [],
            null
        );

        // Swiper JS
        wp_enqueue_script(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            [],
            null,
            true
        );

        // Your init file (depends on swiper!)
        wp_enqueue_script(
			'wwb-nemovitosti-slider',
			plugin_dir_url(__FILE__) . 'src/initSwiper.js',
			['swiper'],
			'1.0.0',
			true
		);

    }

    return $content;
}


function wwb_nemovitosti_render($attr, $content) {

	if (is_singular('makler')) {
		$makler_id = get_the_ID();
		$posts = get_posts([
			'post_type' => 'nemovitost',
			'posts_per_page' => -1,
			'meta_query' => [
				'relation' => 'AND',

				[
					'key' => 'status',
					'value' => ['prodej-active', 'pronájem-active'],
					'compare' => 'IN',
				],
				[
					'key' => 'settings_showOnMakler',
					'value' => [true, 1, '1'],
					'compare' => 'IN',
				],
				[
					'key'     => 'settings_makler',
					'value'   => (string) $makler_id,
					'compare' => '=',
				],
			]
		]);
	} else {
		$posts = get_posts([
				'post_type' => 'nemovitost',
				'posts_per_page' => 10,
				'meta_query'	=> array(
						'relation' => 'AND',
						array(
								'key'	 	=> 'status',
								'value'	  	=> ['prodej-active', 'pronájem-active'],
								'compare' 	=> 'IN',
						),
						array(
								'key' 		=> 'settings_showOnFrontpage',
								'value' => [true, 1, '1'],
								'compare' => 'IN',
						)
				)
		]);
	}

	$output = '<div class="wwb-nemovitosti-slider"><div class="swiper"><div class="swiper-wrapper">';

	foreach($posts as $post) {

		$acf = get_fields($post);

		$type = getProperty($acf, 'status');

		if ($acf['settings']['reserved'] === true) {
			$typeTextClass = 'rezervováno';
			$typeText = 'rezervováno';
		} else if ($type === 'prodej-active' && $acf['settings']['showOnFrontpage']) {
			$typeTextClass = 'prodej';
			$typeText = 'prodej';
		} else if ( $type === 'pronájem-active' && $acf['settings']['showOnFrontpage']) {
			$typeTextClass = 'pronájem';
			$typeText = 'pronájem';
		} else if ( $type === 'prodej-inactive' && $acf['settings']['showOnMakler']) {
			$typeTextClass = 'prodej';
			$typeText = 'prodáno';
		} else if ( $type === 'pronájem-inactive' && $acf['settings']['showOnMakler']) {
			$typeTextClass = 'pronajato';
			$typeText = 'pronajato';
		}

		$title = $post->post_title;
		$disposition = getProperty($acf['settings'], 'disposition');

		$size = getProperty($acf['settings'], 'size');

		if ($acf['settings']['mainImage']) {
			$image = $acf['settings']['mainImage']['sizes']['medium'];
		} elseif($acf['settings']['imagesAndVideos'] && count($acf['settings']['imagesAndVideos']) > 0) {
			$image = $acf['settings']['imagesAndVideos'][0]['image']['sizes']['medium'];
		} else {
			$image = false;
		}

		$postUrl = get_permalink($post);


		ob_start();
		?>

		<div class="swiper-slide">
			<a href="<?= $postUrl ?>">
				<div class="wwb-nemovitosti-slider__image">
					<img src="<?= $image ?>" alt="<?= $title ?>" loading="lazy">
					<?php
					if($type):
						?>

						<div class="wwb-nemovitosti-slider__type wwb-nemovitosti-slider__type--<?= remove_accents($typeTextClass) ?>"><?= $typeText ?></div>
					<?php endif; ?>
<!--					<div class="wwb-nemovitosti-slider__details">-->
<!--						--><?php
//						if($disposition):
//							?>
<!--							<div class="wwb-nemovitosti-slider__disposition">-->
<!--								<svg enable-background="new 0 0 512 512" height="25px" viewBox="0 0 512 512" width="25px" xmlns="http://www.w3.org/2000/svg"><g><path d="m0 400.6v32.134c0 8.284 6.716 15 15 15s15-6.716 15-15v-17.134h452v17.134c0 8.284 6.716 15 15 15s15-6.716 15-15v-32.134-49.267h-512z"/><path d="m456.834 224.933h-401.668c-30.418 0-55.166 24.748-55.166 55.167v41.233h512v-41.233c0-30.419-24.748-55.167-55.166-55.167z"/><path d="m199.768 158.533c-13.878 0-25.168 11.289-25.168 25.166v11.233h162.8v-11.233c0-13.877-11.289-25.166-25.166-25.166z"/><path d="m144.6 183.699c0-30.419 24.748-55.166 55.168-55.166h112.467c30.419 0 55.166 24.747 55.166 55.166v11.233h80.334v-75.5c0-30.419-24.748-55.166-55.168-55.166h-273.133c-30.419 0-55.166 24.747-55.166 55.166v75.5h80.332z"/></g></svg>-->
<!---->
<!--								<div class="wwb-nemovitosti-slider__text">-->
<!--									--><?php //=	$disposition ?>
<!--								</div>-->
<!--							</div>-->
<!--						--><?php
//						endif;
//						?>
<!--						--><?php
//						if($size):
//							?>
<!--							<div class="wwb-nemovitosti-slider__size">-->
<!--								<svg height="25px" viewBox="0 0 512 512.001" width="25px" xmlns="http://www.w3.org/2000/svg"><path d="m497.355469 401.644531c19.496093 19.496094 19.496093 51.214844 0 70.710938-.027344.03125-.058594.058593-.089844.089843l-34.210937 33.785157c-3.898438 3.847656-8.976563 5.769531-14.050782 5.769531-5.164062 0-10.320312-1.984375-14.234375-5.945312-7.757812-7.859376-7.679687-20.523438.179688-28.285157l20.015625-19.769531h-320.964844c-44.113281 0-80-35.886719-80-80v-321.449219l-19.953125 19.6875c-7.863281 7.757813-20.527344 7.671875-28.285156-.191406-7.757813-7.863281-7.671875-20.527344.191406-28.285156l33.789063-33.332031c19.441406-19.179688 51.074218-19.179688 70.515624 0l33.789063 33.332031c7.863281 7.757812 7.949219 20.421875.191406 28.285156-3.914062 3.964844-9.074219 5.953125-14.238281 5.953125-5.074219 0-10.148438-1.917969-14.046875-5.761719l-21.953125-21.660156v323.421875c0 22.054688 17.945312 40 40 40h322.992188l-22.042969-21.769531c-7.859375-7.761719-7.941407-20.425781-.179688-28.285157 7.761719-7.855468 20.425781-7.9375 28.285157-.175781l34.210937 33.785157c.03125.03125.0625.058593.089844.089843zm-45.355469-401.644531h-259c-11.074219 0-20.039062 9-20 20.074219.042969 11.015625 8.984375 19.925781 20 19.925781h259c11.046875 0 20 8.953125 20 20v260c0 11.015625 8.910156 19.960938 19.925781 20 11.074219.039062 20.074219-8.925781 20.074219-20v-260c0-33.136719-26.863281-60-60-60zm-158 342.890625c11.046875 0 20-8.953125 20-20v-89.015625c0-30.328125-24.671875-55-55-55-13.285156 0-25.484375 4.734375-35 12.605469-9.515625-7.871094-21.714844-12.605469-35-12.605469-7.628906 0-14.902344 1.566406-21.511719 4.386719-3.558593-3.257813-8.285156-5.261719-13.488281-5.261719-11.046875 0-20 8.953125-20 20v125c0 11.046875 8.953125 20 20 20s20-8.953125 20-20v-89.125c0-8.269531 6.730469-15 15-15s15 6.730469 15 15v89.125c0 11.046875 8.953125 20 20 20s20-8.953125 20-20v-89.125c0-8.269531 6.730469-15 15-15s15 6.730469 15 15v89.015625c0 11.046875 8.953125 20 20 20zm90.75-234.890625c-.105469 0-.207031.015625-.3125.015625-.101562 0-.203125-.015625-.308594-.015625-25.433594 0-46.128906 20.71875-46.128906 46.183594 0 11.042968 8.953125 20 20 20s20-8.957032 20-20c0-3.351563 2.808594-6.183594 6.128906-6.183594.105469 0 .207032-.015625.3125-.015625.101563 0 .203125.015625.308594.015625 3.183594 0 5.894531 2.601562 6.113281 5.769531-.394531 1.464844-3.460937 10.523438-22.625 31.605469-11.886719 13.070312-23.566406 23.714844-23.679687 23.816406-6.121094 5.554688-8.191406 14.304688-5.214844 22.011719 2.976562 7.710937 10.390625 12.796875 18.65625 12.796875h54c11.046875 0 20-8.953125 20-20s-8.953125-20-20-20h-6.878906c17.757812-20.90625 25.757812-36.464844 25.757812-49.816406 0-25.464844-20.695312-46.183594-46.128906-46.183594zm0 0"/></svg>-->
<!---->
<!--								<div class="wwb-nemovitosti-slider__text">-->
<!--									--><?php //= $size ?>
<!--								</div>-->
<!--							</div>-->
<!--						--><?php
//						endif;
//						?>
<!--					</div>-->
				</div>
			</a>

			<a class="wwb-nemovitosti-slider__title" href="<?= $postUrl ?>">
				<h3><?= $title ?></h3>
			</a>

		<!--<a class="wwb-nemovitosti-slider__more" href="<?= $postUrl ?>">Zjistit více</a>-->
		</div>

		<?php
		$output .= ob_get_contents();
		ob_end_clean();
	}

	$output .= '</div></div>';
	//$output .= '<div class="wwb-nemovitosti-slider__pagination swiper-pagination"></div>';
	$output .= '<div class="wwb-nemovitosti-slider__prev swiper-button-prev"></div>';
	$output .= '<div class="wwb-nemovitosti-slider__next swiper-button-next"></div>';

	return $output;
}

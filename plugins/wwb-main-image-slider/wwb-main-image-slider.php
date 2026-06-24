<?php
/**
 * Plugin Name:       Webwings block - Hlavní fotka slider
 * Description:       Webwings block - Hlavní fotka slider
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-main-image-slider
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
function create_block_wwb_main_image_slider_block_init() {
	register_block_type( __DIR__, array('render_callback' => 'wwb_main_image_render'));
}
add_action( 'init', 'create_block_wwb_main_image_slider_block_init' );

add_action('wp_enqueue_scripts', 'enque_if_main_image_present');

function enque_if_main_image_present()
{
    if (!is_admin() && has_block('create-block/wwb-main-image-slider')) {

        wp_enqueue_style(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css'
        );

        wp_enqueue_script(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            [],
            null,
            true
        );

        wp_enqueue_script(
            'wwb-main-image-slider',
            plugin_dir_url(__FILE__) . 'src/initSwiper.js',
            ['swiper'],
            '1.0.0',
            true
        );
    }
}


function wwb_main_image_render($attr, $content) {
    $mainImage = get_field('mainImage-photos', 'option');
    $title     = get_field('title', 'option');
    $subtitle  = get_field('subtitle', 'option');
    $buttons   = get_field('buttons', 'option');

    if (!$mainImage || !is_array($mainImage)) {
        return ''; // no images found
    }

    ob_start();
    ?>
    <div class="wwb-main-image-slider">
        <div class="swiper">
            <div class="swiper-wrapper">

                <?php foreach ($mainImage as $index => $item): ?>
                    <?php
                    $img    = $item['mainImage-photo'];
                    $src    = $img['sizes']['large'];
                    $srcset = wp_get_attachment_image_srcset($img['ID']);
                    $alt    = esc_attr($img['alt']);
                    ?>

                    <div class="swiper-slide">
                        <div class="mainImage__container">
                           <img
                                src="<?= esc_url($src); ?>"
                                srcset="<?= esc_attr($srcset); ?>"
                                sizes="100vw"
                                alt="<?= esc_attr($alt); ?>"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                                class="mainImage__img mainImage__img--lcp"
                                />

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>
        </div>

        <div class="wwb-main-image__content">
            <div class="wwb-main-image__content-heading">
                <h1 data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
                    <?= esc_html($title); ?>
                </h1>
                <p class="wwb-hero__content" data-aos="fade-up" data-aos-delay="700">
                    <?= esc_html($subtitle); ?>
                </p>
            </div>

            <div class="wwb-main-image__buttons">
                <?php if ($buttons): ?>
                    <?php foreach ($buttons as $button): ?>
                        <div class="wp-block-button is-style-btn--whiteInverted"
                             data-aos="fade-up"
                             data-aos-delay="1000">

                            <a class="wp-block-button__link"
                               href="<?= esc_url($button['link']); ?>">
                                <?= esc_html($button['text']); ?>
                            </a>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <img class="wwb-main-image__content-review" src="<?= \Roots\asset('images/review.png')?>" alt="recenze" data-aos="fade-up" data-aos-delay="1300">

    </div><!-- /wwb-main-image-slider -->
    <?php

    return ob_get_clean();
}


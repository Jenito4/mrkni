<?php
/**
 * Plugin Name:       Webwings block - posts
 * Description:       Webwings block - posts
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-posts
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
function create_block_wwb_posts_block_init() {
	register_block_type( __DIR__, array('render_callback' => 'wwb_posts_render') );
}
add_action( 'init', 'create_block_wwb_posts_block_init' );

function wwb_posts_render($attr, $content) {
	$stickies = get_option('sticky_posts');

	$posts = get_posts(['post_type' => 'post', 'post__in' => $stickies, 'posts_per_page' => 3]);
	$countPosts = count($posts);

	if ($countPosts < 3) {
		$normalPosts = get_posts(['post_type' => 'post', 'posts_per_page' => 3 - $countPosts, 'post__not_in' => $stickies]);

		if (count($normalPosts) >= 1) {
			$posts = array_merge($posts, $normalPosts);
		}
	}

	$output = '<div class="wwb-posts">';

	foreach($posts as $post) {
		$title = $post->post_title;
		$postUrl = get_permalink($post);
		$image = get_the_post_thumbnail($post, 'medium');
		$hasImage = true;

		if ($image === '') {
			$hasImage = false;
			$image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP89BMAAuMB7X6vSRkAAAAASUVORK5CYII=';
			$imageTitle = '';
		} else {
			$imageTitle = $title;
		}

		ob_start();
		?>

		<div class="wwb-posts__post" data-aos="fade-in">
			<a href="<?= $postUrl ?>" class="wwb-posts__image">
				<?php if($hasImage): ?>
					<?= $image ?>
				<?php else: ?>
					<img src="<?= $image ?>" alt="<?= $imageTitle ?>" loading="lazy" />
				<?php endif ?>
			</a>

			<div class="wwb-posts__right">
				<a href="<?= $postUrl ?>" class="wwb-posts__title">
					<h3><?= $title ?></h3>
				</a>

				<p class="wwb-posts__description"><?= get_the_excerpt($post) ?></p>

				<a href="<?= $postUrl ?>" class="wwb-posts__more">Zajímá mě celý příběh</a>
			</div>
		</div>

		<?php

		$output .= ob_get_contents();
		ob_end_clean();
	}

	$output .= '</div>';

	return $output;
}

<?php
/**
 * Plugin Name:       Webwings block - Makleri
 * Description:       Webwings block - Makleri
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-makleri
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
function create_block_wwb_makleri_block_init() {
	register_block_type( __DIR__, array('render_callback' => 'wwb_makleri_render') );
}
add_action( 'init', 'create_block_wwb_makleri_block_init' );

function wwb_makleri_render($attr) {

	$posts = get_posts(['post_type' => 'makler', 'posts_per_page' => -1]);

	$output = '<div class="wwb-makleri"></div><div class="wwb-makleri--other">';

	ob_start();

	foreach($posts as $post) {
		$acf = get_fields($post);

		$image = $acf['settings']['imageHead']['ID'];
		$name = $post->post_title;;
		$position = $acf['settings']['role'];
		$phone = $acf['settings']['phone'];
		$email = $acf['settings']['email'];

		$fb = $acf['settings']['facebook'];
		$instagram = $acf['settings']['instagram'];
		//$spotify = $acf['settings']['spotify'];
		$linkedin = $acf['settings']['linkedin'];
		//$messenger = $acf['settings']['messenger'];

		$url = get_permalink($post);

		?>
			<div class="wwb-makler">
				<a class="wwb-makler__linkUnstyled" href="<?= $url ?>">
					<?= wp_get_attachment_image($image, 'thumbnail', false, ['class' => 'wwb-makler__image']) ?>
				</a>
				<a class="wwb-makler__linkUnstyled" href="<?= $url ?>"><h3 class="wwb-makler__name"><?= $name ?></h3></a>
				<h4 class="wwb-makler__role"><?= $position ?></h4>
				<?php if($phone): ?>
				<a class="wwb-makler__link" href="tel:<?= $phone ?>"><?= $phone ?></a>
				<?php endif; ?>
				<a class="wwb-makler__link" href="mail:<?= $email ?>"><?= $email ?></a>
				<div class="wwb-makler__socials">
					<?php if($fb): ?>
						<a class="wwb-makler__socialIcon wwb-makler__socialFb" href="<?= $fb ?>">
							<?= '<svg class="fb"><use xlink:href="' . Roots\asset('images/icons.svg')->uri() . '#fb"></use></svg>' ?>
						</a>
					<?php endif; ?>
					<?php if($instagram): ?>
						<a class="wwb-makler__socialIcon wwb-makler__socialInstagram" href="<?= $instagram ?>">
							<?= '<svg class="instagram"><use xlink:href="' . Roots\asset('images/icons.svg')->uri() . '#instagram"></use></svg>' ?>
						</a>
					<?php endif; ?>
					<?php if($linkedin): ?>
						<a class="wwb-makler__socialIcon wwb-makler__socialLinkedin" href="<?= $linkedin ?>">
							<?= '<svg class="linkedin"><use xlink:href="' . Roots\asset('images/icons.svg')->uri() . '#linkedin"></use></svg>' ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php
	}

	$output .= ob_get_contents();
	ob_end_clean();

	$output .= '</div></div>';

	return $output;
}
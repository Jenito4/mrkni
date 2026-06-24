<?php
/**
 * Plugin Name:       Webwings block - contact
 * Description:       Webwings block - contact
 * Requires at least: 5.8
 * Requires PHP:      7.0
 * Version:           1.0.0
 * Author:            Webwings s.r.o.
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wwb-contact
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

function webwings_blocks_wwb_contact_block_init() {
	register_block_type( __DIR__, ['render_callback' => 'wwb_contact_render'] );
}
add_action( 'init', 'webwings_blocks_wwb_contact_block_init' );

function wwb_contact_render($attr, $content) {
	$acf = get_fields('options');

	$address = getProperty($acf, 'address');
	$email = getProperty($acf, 'email');
	$phone = getProperty($acf, 'phone');
	$openingHours = getProperty($acf, 'openingHours');
	$additionalnfo = getProperty($acf, 'additionalnfo');

	$facebook = getProperty($acf, 'facebook');
	$instagram = getProperty($acf, 'instagram');
	$spotify = getProperty($acf, 'spotify');
	$youtube = getProperty($acf, 'youtube');
	$googleMap = getProperty($acf, 'googleMap');
	$linkedin = getProperty($acf, 'linkedin');
	$tiktok = getProperty($acf, 'tiktok');


	$output = '<div class="wwb-contact">';

	ob_start();
?>
		<div class="wwb-contact__left">
	<?php if($address): ?>
		<div class="wwb-contact__address">
			<svg class="fb"><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#house"></use></svg>
			<a href="<?= 'https://maps.google.com/?q=' . urlencode($address) ?>" target="_blank"><?= $address ?></a>
		</div>
	<?php endif; ?>

	<?php if($openingHours): ?>
		<div class="wwb-contact__openingHours">
			<svg class="fb"><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#clocks"></use></svg>
			<span><?= $openingHours ?></span>
		</div>
	<?php endif; ?>

	<?php if($phone): ?>
		<div class="wwb-contact__phone">
			<svg class="fb"><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#cellPhone"></use></svg>
			<a href="tel:<?= $phone ?>"><?= $phone ?></a>
		</div>
	<?php endif; ?>

	<?php if($email): ?>
		<div class="wwb-contact__email">
			<svg class="fb"><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#email"></use></svg>
			<a href="mailto:<?= $email ?>"><?= $email ?></a>
		</div>
	<?php endif; ?>

	<?php if($additionalnfo): ?>
		<div class="wwb-contact__additionalInfo"><?= $additionalnfo ?></div>
	<?php endif; ?>

	<div class="wwb-contact__socials">
		<?php if($facebook): ?>
			<a class="wwb-contact__facebook" href="<?= $facebook ?>" target="_blank">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#fb"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($instagram): ?>
			<a class="wwb-contact__instagram" href="<?= $instagram ?>" target="_blank">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#instagram"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($youtube): ?>
			<a class="wwb-contact__youtube" href="<?= $youtube ?>" target="_blank">
				<svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#youtube"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($spotify): ?>
			<a class="wwb-contact__spotify" href="<?= $spotify ?>" target="_blank">
				<svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#spotify"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($linkedin): ?>
			<a class="wwb-contact__linkedin" href="<?= $linkedin ?>" target="_blank">
				<svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#linkedin"></use></svg>
			</a>
		<?php endif; ?>

		<?php if($tiktok): ?>
			<a class="wwb-contact__tiktok" href="<?= $tiktok ?>" target="_blank">
				<svg ><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#tiktok-white"></use></svg>
			</a>
		<?php endif; ?>
		</div>
	</div>

	<?php if($googleMap): ?>
		<div class="wwb-contact__right">
			<?= $googleMap ?>
		</div>
	<?php endif; ?>

<?php
	$output .= ob_get_contents();
	ob_end_clean();

	$output .= '</div>';

	return $output;
}

function getProperty($data, $prop)
{
	if(isset($data[$prop]) && $data[$prop]) {
		return $data[$prop];
	} else {
		return false;
	}
}

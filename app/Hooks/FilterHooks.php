<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotelCore\Hooks;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Modules\Svg;
use RadiusHotelCore\Traits\SingletonTraits;

class FilterHooks {
	use SingletonTraits;


	public function __construct() {
		//Add user contact info
		add_filter( 'the_password_form', [ __CLASS__, 'radiushotel_post_password_form' ] );
	}



	/*
	 * change post password from
	 */
	public static function radiushotel_post_password_form() {
		global $post;
		$label  = 'pwbox-' . ( empty( $post->ID ) ? rand() : $post->ID );
		$output = '<form action="' . esc_url( home_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" class="post-password-form" method="post">
		<p>' . __( 'This content is password protected. To view it please enter your password below:' ) . '</p>
		<p><label for="' . $label . '"><span class="pass-label">' . __( 'Password:' ) . ' </span><input name="post_password" id="' . $label
		          . '" type="password" size="20" /> <input type="submit" name="Submit" value="' . esc_attr_x( 'Enter', 'post password form' ) . '" /></label></p></form>
		';

		return $output;
	}

}
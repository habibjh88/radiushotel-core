<?php

namespace RadiusHotelCore\Controllers;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Traits\SingletonTraits;

/**
 * Enqueue.
 */
class ScriptController {
	use SingletonTraits;

	/**
	 * register default hooks and actions for WordPress
	 * @return
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 99 );
//		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'load_styles_and_scripts' ] );
	}

	public static function get_version() {
		return WP_DEBUG ? time() : RADIUSHOTEL_CORE;
	}

	/**
	 * Enqueue Scripts
	 * @return void
	 */
	public function enqueue_scripts() {
		//wp_register_script( 'pannellum', RADIUSHOTEL_CORE_BASE_URL . 'assets/js/pannellum.js', '', '2.5.6', true );
		//wp_register_style( 'pannellum', RADIUSHOTEL_CORE_BASE_URL . 'assets/css/pannellum.css', '', '2.5.6' );
		//wp_enqueue_style( 'pannellum' );
		//wp_enqueue_script( 'pannellum' );
	}

	/**
	 * Load necessary CSS and JS
	 *
	 * @return void
	 */
	public static function load_styles_and_scripts() {
		wp_enqueue_style( 'radiushotel-posts-jqui', RADIUSHOTEL_CORE_BASE_URL . 'assets/css/jquery-ui.css', [], self::get_version() ); // only datepicker
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'jquery-timepicker', RADIUSHOTEL_CORE_BASE_URL . 'assets/css/jquery.timepicker.css', [], self::get_version() );
		wp_enqueue_style( 'select2', RADIUSHOTEL_CORE_BASE_URL . 'assets/css/select2.min.css', [], self::get_version() );
		wp_enqueue_style( 'radiushotel-posts-style', RADIUSHOTEL_CORE_BASE_URL . 'assets/css/style.css', [], self::get_version() );

		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_script( 'jquery-ui-datepicker' );
		wp_enqueue_script( 'jquery-timepicker', RADIUSHOTEL_CORE_BASE_URL . 'assets/js/jquery.timepicker.min.js', [ 'jquery' ], self::get_version() );
		wp_enqueue_script( 'select2', RADIUSHOTEL_CORE_BASE_URL . 'assets/js/select2.min.js', [ 'jquery' ], self::get_version() );
		wp_enqueue_media();
		wp_enqueue_script(
			'radiushotel-posts-script',
			RADIUSHOTEL_CORE_BASE_URL . 'assets/js/script.js',
			[ 'jquery', 'jquery-ui-core', 'wp-color-picker', 'jquery-ui-datepicker' ],
			self::get_version()
		);
		wp_localize_script(
			'radiushotel-posts-script',
			'radiushotelFramwork',
			[
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'rest_url' => esc_url_raw( rest_url() ),
			]
		);
	}


}

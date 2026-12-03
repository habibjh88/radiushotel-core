<?php
/*
Plugin Name: RadiusHotel Core
Plugin URI: https://www.radiushotel.com
Description: RadiusHotel Theme Core Plugin
Version: 1.0.0
Author: radiushotel
Author URI: https://www.radiushotel.com
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'RADIUSHOTEL_CORE' ) ) {
	define( 'RADIUSHOTEL_CORE', '1.0.0' );
	define( 'RADIUSHOTEL_CORE_PREFIX', 'radiushotel' );
	define( 'RADIUSHOTEL_CORE_BASE_URL', plugin_dir_url( __FILE__ ) );
	define( 'RADIUSHOTEL_CORE_BASE_DIR', plugin_dir_path( __FILE__ ) );
	define( 'RADIUSHOTEL_CORE_BASE_FILE_NAME', plugin_basename( __FILE__ ) );
}

if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) :
	require_once dirname( __FILE__ ) . '/vendor/autoload.php';
endif;

if ( class_exists( 'RadiusHotelCore\\Init' ) ) :
	RadiusHotelCore\Init::instance();
endif;
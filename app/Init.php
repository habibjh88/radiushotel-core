<?php
/**
 *
 * This theme uses PSR-4 and OOP logic instead of procedural coding
 * Every function, hook and action is properly divided and organized inside related folders and files
 * Use the file `config/custom/custom.php` to write your custom functions
 *
 * @package radiushotel
 */

namespace RadiusHotelCore;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Helper\Install;
use RadiusHotelCore\Traits\SingletonTraits;

final class Init {

	use SingletonTraits;

	/**
	 * Class constructor
	 */
	public function __construct() {
		add_action( 'radiushotel_theme_init', [ $this, 'after_theme_loaded' ] );
		add_action( 'init', [ $this, 'load_textdomain' ], 20 );
		add_action( 'plugins_loaded', [ $this, 'demo_importer' ], 17 );

		register_activation_hook( RADIUSHOTEL_CORE_BASE_FILE_NAME, [ Install::class, 'activate' ] );
		register_deactivation_hook( RADIUSHOTEL_CORE_BASE_FILE_NAME, [ Install::class, 'deactivate' ] );
	}

	/**
	 * Instantiate all class
	 * @return void
	 */
	public function after_theme_loaded() {
		Hooks\FilterHooks::instance();
		Hooks\ActionHooks::instance();
		Generator\CPTGenerator::instance();
		Modules\WidgetOverwrite::instance();
		Api\RestApi::instance();
		Api\SettingsApi::instance();
		//Api\WidgetsApi::instance();
		Controllers\ScriptController::instance();
		Controllers\WidgetController::instance();

		// Page layout meta box, built on radiushotel-core's own framework.
		\RadiusHotelCore\Framework\Postmeta\PostMeta::instance();
		Controllers\PostMetaController::instance();

		if ( did_action( 'elementor/loaded' ) ) {
			Controllers\ElementorController::instance();
		}

	}

	public function load_textdomain() {
		load_plugin_textdomain( 'radiushotel-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	public function demo_importer() {
		Controllers\DemoImportController::instance();
	}
}

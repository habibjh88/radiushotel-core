<?php
/**
 * Demo import: One Click Demo Import (OCDI) integration.
 *
 * @package radiushotel-core
 */

namespace RadiusHotelCore\Controllers;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\ImportExport\Exporter;
use RadiusHotelCore\ImportExport\OneClickDemoImport;
use RadiusHotelCore\Traits\SingletonTraits;

class DemoImportController {
	use SingletonTraits;

	public function __construct() {
		OneClickDemoImport::instance();

		// Developer tool that writes widgets.wie and customizer.dat into sample-data/.
		// Enable with define( 'RADIUSHOTEL_CORE_EXPORT', true ); in wp-config.php.
		if ( defined( 'RADIUSHOTEL_CORE_EXPORT' ) && RADIUSHOTEL_CORE_EXPORT ) {
			Exporter::instance();
		}
	}
}

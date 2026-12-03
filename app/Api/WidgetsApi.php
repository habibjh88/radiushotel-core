<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotelCore\Api;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Traits\SingletonTraits;
use RadiusHotelCore\Api\Widgets\About_Widget;
use RadiusHotelCore\Api\Widgets\Contact_Widget;
use RadiusHotelCore\Api\Widgets\Post_Widget;
use RadiusHotelCore\Api\Widgets\Search_Widget;

class WidgetsApi {
	use SingletonTraits;

	public $widgets;

	public function __construct() {

		// Widgets -- filename=>classname /@dev
		$this->widgets = [
			About_Widget::class,
			Contact_Widget::class,
			Post_Widget::class,
			Search_Widget::class,
		];

		add_action( 'widgets_init', [ $this, 'custom_widgets' ] );
	}

	public function custom_widgets() {

		foreach ( $this->widgets as $class ) {
			register_widget( $class );
		}
	}
}
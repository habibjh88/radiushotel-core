<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotelCore\Controllers;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Traits\SingletonTraits;
use RadiusHotelCore\Widgets\About_Widget;
use RadiusHotelCore\Widgets\Contact_Widget;
use RadiusHotelCore\Widgets\Post_Widget;

class WidgetController {
	use SingletonTraits;

	public $widgets;

	public function __construct() {
		add_action( 'widgets_init', [ $this, 'custom_widgets' ] );
	}

	public function custom_widgets() {

		$widgets = [
			About_Widget::class,
			Contact_Widget::class,
			Post_Widget::class,
		];

		foreach ( $widgets as $class ) {
			register_widget( $class );
		}
	}
}
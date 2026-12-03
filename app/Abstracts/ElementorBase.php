<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotelCore\Abstracts;

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

abstract class ElementorBase extends Widget_Base {

	public $radiushotel_name;
	public $radiushotel_base;
	public $radiushotel_category;
	public $radiushotel_icon;
	public $radiushotel_translate;

	public function __construct( $data = [], $args = null ) {
		$this->radiushotel_category = RADIUSHOTEL_CORE_PREFIX . '-widgets'; // Category /@dev
		$this->radiushotel_icon     = 'rdtheme-el-custom';
		parent::__construct( $data, $args );
	}

	public function get_name() {
		return $this->radiushotel_base;
	}

	public function get_title() {
		return $this->radiushotel_name;
	}

	public function get_icon() {
		return $this->radiushotel_icon;
	}

	public function get_categories() {
		return [ $this->radiushotel_category ];
	}
}
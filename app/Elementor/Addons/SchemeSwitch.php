<?php
/**
 * Elementor widget: Dark Mode Switch — the theme's light/dark switch for Elementor headers.
 *
 * Markup and behaviour come from the theme (RadiusHotel\Custom\ColorScheme): its head
 * script handles every switch on the page, so this widget only places one.
 *
 * @package RadiusHotelCore
 */

namespace RadiusHotelCore\Elementor\Addons;

use Elementor\Controls_Manager;
use RadiusHotelCore\Abstracts\ElementorBase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SchemeSwitch extends ElementorBase {

	public function __construct( $data = [], $args = null ) {
		$this->radiushotel_name = esc_html__( 'Dark Mode Switch', 'radiushotel-core' );
		$this->radiushotel_base = 'radiushotel-scheme-switch';
		parent::__construct( $data, $args );
		$this->radiushotel_icon = 'eicon-adjust';
	}

	public function get_keywords() {
		return [ 'dark', 'light', 'mode', 'theme', 'switch', 'toggle', 'night' ];
	}

	protected function register_controls() {
		$this->start_controls_section( 'sec_style', [ 'label' => esc_html__( 'Switch', 'radiushotel-core' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_responsive_control( 'align', [
			'label'     => esc_html__( 'Alignment', 'radiushotel-core' ),
			'type'      => Controls_Manager::CHOOSE,
			'options'   => [
				'flex-start' => [ 'title' => esc_html__( 'Left', 'radiushotel-core' ), 'icon' => 'eicon-h-align-left' ],
				'center'     => [ 'title' => esc_html__( 'Center', 'radiushotel-core' ), 'icon' => 'eicon-h-align-center' ],
				'flex-end'   => [ 'title' => esc_html__( 'Right', 'radiushotel-core' ), 'icon' => 'eicon-h-align-right' ],
			],
			'selectors' => [ '{{WRAPPER}} .elementor-widget-container' => 'display: flex; justify-content: {{VALUE}};' ],
		] );
		$this->add_responsive_control( 'size', [
			'label'      => esc_html__( 'Size', 'radiushotel-core' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 24, 'max' => 64 ] ],
			'selectors'  => [ '{{WRAPPER}} .radiushotel-scheme-toggle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ],
		] );
		$this->add_control( 'icon_size', [
			'label'      => esc_html__( 'Icon size', 'radiushotel-core' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => [ 'px' ],
			'range'      => [ 'px' => [ 'min' => 10, 'max' => 32 ] ],
			'selectors'  => [ '{{WRAPPER}} .radiushotel-scheme-toggle .ns-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ],
		] );
		$this->add_control( 'show_border', [
			'label'        => esc_html__( 'Border', 'radiushotel-core' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
			'selectors'    => [ '{{WRAPPER}} .radiushotel-scheme-toggle' => 'border-style: solid;' ],
		] );
		$this->add_control( 'color', [ 'label' => esc_html__( 'Icon colour', 'radiushotel-core' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .radiushotel-scheme-toggle' => 'color: {{VALUE}};' ] ] );
		$this->add_control( 'color_dark', [
			'label'       => esc_html__( 'Icon colour in dark mode', 'radiushotel-core' ),
			'type'        => Controls_Manager::COLOR,
			'selectors'   => [ 'html[data-theme="dark"] {{WRAPPER}} .radiushotel-scheme-toggle' => 'color: {{VALUE}};' ],
		] );
		$this->add_control( 'border_color', [ 'label' => esc_html__( 'Border colour', 'radiushotel-core' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .radiushotel-scheme-toggle' => 'border-color: {{VALUE}};' ], 'condition' => [ 'show_border' => 'yes' ] ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( ! class_exists( '\RadiusHotel\Custom\ColorScheme' ) || ! method_exists( '\RadiusHotel\Custom\ColorScheme', 'switch_html' ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p>' . esc_html__( 'The Dark Mode Switch needs the RadiusHotel theme.', 'radiushotel-core' ) . '</p>';
			}
			return;
		}
		$class = 'yes' === ( $s['show_border'] ?? 'yes' ) ? '' : 'ns-no-border';
		echo \RadiusHotel\Custom\ColorScheme::switch_html( $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the theme.
	}
}

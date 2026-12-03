<?php
/**
 * PostTraits
 */

namespace RadiusHotelCore\Traits;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use RadiusHotel\Helpers\Fns as ThemeFns;
use RadiusHotelCore\Helper\Fns;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

trait PostTraits {

	use QueryTraits;
	/**
	 * Content Tab
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function layout( $object ) {
		// widget title
		$object->start_controls_section(
			'radiushotel_post_grid',
			[
				'label' => esc_html__( 'Post Grid', 'radiushotel-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);


		if ( 'radiushotel-post-flex' == $object->radiushotel_base ) {
			$layouts         = $this->flex_layout();
			$layouts_default = 'flex-1';
		} else {
			$layouts         = $this->grid_layout();
			$layouts_default = 'default';
		}

		$object->add_control(
			'layout',
			[
				'type'         => 'radiushotel-image-select',
				'label'        => esc_html__( 'Choose Layout', 'radiushotel-core' ),
				'description'  => esc_html__( 'Choose layout', 'radiushotel-core' ),
				'options'      => $layouts,
				'default'      => $layouts_default,
				'prefix_class' => 'radiushotel-',
				'render_type'  => 'template',
			]
		);

		if ( 'radiushotel-post-flex' == $object->radiushotel_base ) {

			$conditional_presets = [ 'flex-8', 'flex-9', 'flex-12' ];
			$object->add_control(
				'presets',
				[
					'label'        => __( 'Presets', 'radiushotel-core' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1'               => __( 'Preset 1', 'radiushotel-core' ),
						'preset-2'               => __( 'Preset 2', 'radiushotel-core' ),
						'preset-2 radiushotel-preset-3' => __( 'Preset 3', 'radiushotel-core' ),
						'preset-4'               => __( 'Preset 4', 'radiushotel-core' ),
					],
					'default'      => 'preset-1',
					'prefix_class' => 'radiushotel-',
					'render_type'  => 'template',
					'condition'    => [
						'layout!' => $conditional_presets
					]
				]
			);

			$object->add_control(
				'presets2',
				[
					'label'        => __( 'Presets', 'radiushotel-core' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'preset-1' => __( 'Preset 1', 'radiushotel-core' ),
						'preset-2' => __( 'Preset 2', 'radiushotel-core' ),
					],
					'prefix_class' => 'radiushotel-',
					'default'      => 'preset-1',
					'render_type'  => 'template',
					'condition'    => [
						'layout' => $conditional_presets
					]
				]
			);

			$object->add_control(
				'flex_border',
				[
					'label'        => __( 'Flex Border', 'radiushotel-core' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => [
						'no-border'     => __( '--Select--', 'radiushotel-core' ),
						'border-solid'  => __( 'Solid Border', 'radiushotel-core' ),
						'border-dashed' => __( 'Solid dashed', 'radiushotel-core' ),
					],
					'default'      => 'no-border',
					'prefix_class' => 'flex-',
					'render_type'  => 'template',
					'condition'    => [
						'layout!' => [ 'flex-11' ]
					]
				]
			);

			$object->add_control(
				'grid_gap',
				[
					'label'     => __( 'Grid Gap', 'radiushotel-core' ),
					'type'      => Controls_Manager::NUMBER,
					'selectors' => [
						'{{WRAPPER}} .row-grid' => 'gap: {{VALUE}}px;--flex-gap: {{VALUE}}px;',
					],
				]
			);
		}

		if ( 'radiushotel-post-grid' == $object->radiushotel_base ) {
			$object->add_responsive_control(
				'grid_column',
				[
					'label'          => esc_html__( 'Grid Column', 'radiushotel-core' ),
					'type'           => Controls_Manager::SELECT,
					'default'        => '',
					'tablet_default' => '',
					'mobile_default' => '',
					'options'        => Fns::column_list(),
				]
			);
		}

		$object->add_responsive_control(
			'alignment',
			[
				'label'     => __( 'Alignment', 'radiushotel-core' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'radiushotel-core' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'radiushotel-core' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'radiushotel-core' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);

		$object->add_control(
			'field_visibility',
			[
				'label'     => __( 'Field Visibility', 'radiushotel-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);


		$object->add_control(
			'section_title_visibility',
			[
				'label'   => esc_html__( 'Section Title Visibility', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'ajax_filter',
			[
				'label'   => esc_html__( 'Ajax Filter', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'load_more',
			[
				'label'     => esc_html__( 'Load More', 'radiushotel-core' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => 'yes',
				'separator' => 'after',
			]
		);


		$object->add_control(
			'thumbnail_visibility',
			[
				'label'   => esc_html__( 'Thumbnail Visibility', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'excerpt_visibility',
			[
				'label'   => esc_html__( 'Excerpt Visibility', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'meta_visibility',
			[
				'label'   => esc_html__( 'Meta Visibility', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'separate_cat_visibility',
			[
				'label'   => esc_html__( 'Separate Category Visibility', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'readmore_visibility',
			[
				'label'   => esc_html__( 'Read More Visibility', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);


		$object->add_control(
			'query_settings',
			[
				'label'     => __( 'Query Settings', 'radiushotel-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->query( $object );

		$object->end_controls_section();
	}


	/**
	 * Section Title
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function section_title( $object ) {

		$object->start_controls_section(
			'section_title_settings',
			[
				'label'     => __( 'Section Title', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'section_title_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'section_title',
			[
				'label'   => __( 'Enter Title', 'radiushotel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Latest Post', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'section_title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'radiushotel-core' ),
					'h2' => esc_html__( 'H2', 'radiushotel-core' ),
					'h3' => esc_html__( 'H3', 'radiushotel-core' ),
					'h4' => esc_html__( 'H4', 'radiushotel-core' ),
					'h5' => esc_html__( 'H5', 'radiushotel-core' ),
					'h6' => esc_html__( 'H6', 'radiushotel-core' ),
				],
			]
		);

		$object->add_control(
			'section_title_link',
			[
				'label'         => __( 'Link', 'radiushotel-core' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'radiushotel-core' ),
				'show_external' => true,
				'dynamic'       => [
					'active' => true,
				],
				'default'       => [
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				],
			]
		);


		$object->end_controls_section();
	}

	/**
	 * Slider Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function slider_settings( $object ) {

		$object->start_controls_section(
			'slider_settings',
			[
				'label' => __( 'Slider Settigns', 'radiushotel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$object->add_responsive_control(
			'slider_column',
			[
				'label'          => esc_html__( 'Slider Column', 'radiushotel-core' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '',
				'tablet_default' => '',
				'mobile_default' => '',
				'options'        => Fns::slider_list(),
				'condition'      => [
					'fade!' => 'yes'
				]
			]
		);

		$object->add_control(
			'fade',
			[
				'label'   => esc_html__( 'Fade?', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'dots',
			[
				'label'   => esc_html__( 'Dots?', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'arrows',
			[
				'label'   => esc_html__( 'Arrows?', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'autoplay',
			[
				'label'   => esc_html__( 'Autoplay?', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'adaptiveHeight',
			[
				'label'   => esc_html__( 'AdaptiveHeight?', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'infinite',
			[
				'label'   => esc_html__( 'Infinite?', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$object->add_control(
			'draggable',
			[
				'label'   => esc_html__( 'Draggable?', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);


		$object->add_control(
			'speed',
			[
				'label'   => __( 'speed', 'radiushotel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 300,
			]
		);

		$object->add_control(
			'autoplaySpeed',
			[
				'label'   => __( 'autoplaySpeed', 'radiushotel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 3000,
			]
		);


		$object->end_controls_section();
	}

	/**
	 * Ajax Filter
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function ajax_filter( $object ) {
		// Thumbnail style
		//========================================================
		$object->start_controls_section(
			'ajax_filter_settings',
			[
				'label'     => __( 'Ajax Filter', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'ajax_filter' => 'yes'
				]
			]
		);

		$object->add_control(
			'filter_style',
			[
				'label'        => __( 'Filter Style', 'radiushotel-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'filter-default' => __( 'Categories', 'radiushotel-core' ),
					'filter-border'  => __( 'Border Style', 'radiushotel-core' ),
				],
				'default'      => 'default',
				'prefix_class' => 'radiushotel-',
			]
		);

		$object->add_control(
			'filter_source',
			[
				'label'   => __( 'Taxonomy Source', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'category' => __( 'Categories', 'radiushotel-core' ),
					'post_tag' => __( 'Post Tags', 'radiushotel-core' ),
				],
				'default' => 'category',
			]
		);

		$object->add_responsive_control(
			'icon_v_align',
			[
				'label'        => __( 'Vertical Align', 'radiushotel-core' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
					'row'                            => [
						'title' => esc_html__( 'Start', 'elementor' ),
						'icon'  => 'eicon-align-start-h',
					],
					'column;justify-content:center;' => [
						'title' => esc_html__( 'Center', 'elementor' ),
						'icon'  => 'eicon-align-center-h',
					],
					'row-reverse'                    => [
						'title' => esc_html__( 'End', 'elementor' ),
						'icon'  => 'eicon-align-end-h',
					],
				],
				'prefix_class' => 'icon-position-',
				'toggle'       => true,
				'selectors'    => [
					'{{WRAPPER}} .ajax-filter-wrapper' => 'flex-direction: {{VALUE}}',
				],
			]
		);


		$object->add_control(
			'total_item',
			[
				'label'   => __( 'Total Items', 'radiushotel-core' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => '6',
			]
		);

		$object->add_control(
			'show_post_count',
			[
				'label'        => __( 'Show Post Count', 'radiushotel-core' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'radiushotel-core' ),
				'label_off'    => __( 'Hide', 'radiushotel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$object->add_control(
			'filter_nav_icon',
			[
				'label'            => __( 'Nav Icon', 'radiushotel-core' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'default'          => [
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				],
				'recommended'      => [
					'fa-solid'   => [
						'chevron-right',
						'angle-right',
						'angle-double-right',
						'caret-right',
						'arrow-right',
						'caret-square-right',
						'long-arrow-alt-right'
					],
					'fa-regular' => [
						'caret-square-right',
						'arrow-right',
					],
				],
				'skin'             => 'inline',
				'label_block'      => false,
			]
		);

		$object->end_controls_section();
	}

	/**
	 * Ajax Filter
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function load_more( $object ) {
		// Thumbnail style
		//========================================================
		$object->start_controls_section(
			'load_more_settings',
			[
				'label'     => __( 'Load More', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'load_more' => 'yes'
				]
			]
		);


		$object->add_control(
			'load_btn_style',
			[
				'label'   => esc_html__( 'Button Style', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'load-more' => esc_html__( 'Load More Button', 'radiushotel-core' ),
					'next-prev' => esc_html__( 'Next Prev Button', 'radiushotel-core' ),
					'link'      => esc_html__( 'External Link', 'radiushotel-core' ),
				],
				'default' => 'load-more',
			]
		);

		$object->add_control(
			'btn_next_label',
			[
				'label'     => esc_html__( 'Next Label', 'radiushotel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Next',
				'condition' => [
					'load_btn_style' => 'next-prev'
				]
			]
		);

		$object->add_control(
			'btn_prev_label',
			[
				'label'     => esc_html__( 'Prev Label', 'radiushotel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Prev',
				'condition' => [
					'load_btn_style' => 'next-prev'
				]
			]
		);

		$object->add_control(
			'btn_loadmore_label',
			[
				'label'     => esc_html__( 'Load More Label', 'radiushotel-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Load More',
				'condition' => [
					'load_btn_style' => [ 'load-more', 'link' ]
				]
			]
		);

		$object->add_control(
			'readmore_link',
			[
				'label'         => __( 'Button Link', 'radiushotel-core' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => __( 'https://your-link.com', 'radiushotel-core' ),
				'show_external' => true,
				'dynamic'       => [
					'active' => true,
				],
				'default'       => [
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				],
			]
		);

		$object->add_control(
			'btn_loadmore_style',
			[
				'label'     => esc_html__( 'Load More Style', 'radiushotel-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'load_btn_typography',
				'selector' => '{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon',
			]
		);

		$object->add_responsive_control(
			'load_btn_padding',
			[
				'label'      => __( 'Padding', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);
		$object->add_responsive_control(
			'load_btn_radius',
			[
				'label'      => __( 'Radius', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		// Start Icon Style Tab.
		$object->start_controls_tabs(
			'load_post_style_tabs'
		);

		// Normal Style.
		$object->start_controls_tab(
			'load_post_style_normal_tab',
			[
				'label' => __( 'Normal', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'load_btn_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_border',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon' => 'border-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		// Hover Style
		$object->start_controls_tab(
			'load_post_style_hover_tab',
			[
				'label' => __( 'Hover', 'radiushotel-core' ),
			]
		);
		$object->add_control(
			'load_btn_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load Button Color:hover', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'load_btn_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Load More Background:hover', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-ajax-filter .load-post-button .radiushotel-ajax-nav-icon:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();
		// End Icon Style Tab.

		$object->end_controls_section();
	}

	/**
	 * Thumbnail Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function thumbnail_settings( $object ) {

		$object->start_controls_section(
			'post_content_section_heading',
			[
				'label'   => __( 'Post Content', 'radiushotel-core' ),
				'tab'     => Controls_Manager::TAB_STYLE,
				'classes' => 'section-main-heading'
			]
		);
		$object->end_controls_section();

		$object->start_controls_section(
			'thumbnail_style',
			[
				'label'     => __( 'Thumbnail Style', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'thumbnail_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'thumbnail_size',
			[
				'label'   => esc_html__( 'Image Size', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => Fns::image_size_lists(),
			]
		);

		$object->add_control(
			'hide_images',
			[
				'label'   => __( 'Hide Images', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'0'  => __( 'Select', 'radiushotel-core' ),
					'1'  => __( 'All except first one', 'radiushotel-core' ),
					'2'  => __( 'All except first two', 'radiushotel-core' ),
					'3'  => __( 'All except first three', 'radiushotel-core' ),
					'4'  => __( 'All except first four', 'radiushotel-core' ),
					'5'  => __( 'All except first five', 'radiushotel-core' ),
					'6'  => __( 'All except first six', 'radiushotel-core' ),
					'7'  => __( 'All except first seven', 'radiushotel-core' ),
					'8'  => __( 'All except first eight', 'radiushotel-core' ),
					'9'  => __( 'All except first nine', 'radiushotel-core' ),
					'10' => __( 'All except first ten', 'radiushotel-core' ),

				],
				'default' => '0',
			]
		);

		$object->add_responsive_control(
			'image_height',
			[
				'label'      => __( 'Image Height Ratio', 'radiushotel-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 1,
						'max'  => 20,
						'step' => .5,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .post-thumbnail-wrap.post-grid .post-thumbnail' => 'aspect-ratio: 10 / {{SIZE}};',
				],
			]
		);

		$object->add_control(
			'thumb_box_radius',
			[
				'label'      => __( 'Thumbnail Radius', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail, {{WRAPPER}} .post-thumbnail-wrap .post-thumbnail img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// Start Icon Style Tab.
		$object->start_controls_tabs(
			'icon_style_tabs'
		);

		// Normal Style.
		$object->start_controls_tab(
			'icon_style_normal_tab',
			[
				'label' => __( 'Normal', 'radiushotel-core' ),
			]
		);
		$object->add_control(
			'video_icon_color',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.radiushotel-popup-video, .slick-arrow)' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'video_icon_bg',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Background', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.radiushotel-popup-video, .slick-arrow)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background', 'radiushotel-core' ),
					],
				],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}}.is-overlay-yes .post-thumbnail-wrap .post-thumbnail::before',
			]
		);

		$object->end_controls_tab();

		// Hover Style
		$object->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => __( 'Hover', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'video_icon_color_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon Color:hover', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.radiushotel-popup-video:hover, .slick-arrow:hover)' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'video_icon_bg_hover',
			[
				'type'      => Controls_Manager::COLOR,
				'label'     => esc_html__( 'Video/Gallery Icon BG:hover', 'radiushotel-core' ),
				'selectors' => [
					'{{WRAPPER}} .post-thumbnail-wrap .post-thumbnail :is(.radiushotel-popup-video:hover, .slick-arrow:hover)' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'overlay_bg_hover',
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Overlay Background:hover', 'radiushotel-core' ),
					],
				],
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}}.is-overlay-yes .post-thumbnail-wrap .post-thumbnail::after',
			]
		);
		$object->end_controls_tab();

		$object->end_controls_tabs();
		// End Icon Style Tab.


		$object->end_controls_section();
	}

	/**
	 * Title Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function title_settings( $object ) {

		// Title Settings
		//=====================================================================
		$object->start_controls_section(
			'title_style',
			[
				'label' => __( 'Title Style', 'radiushotel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$object->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1' => esc_html__( 'H1', 'radiushotel-core' ),
					'h2' => esc_html__( 'H2', 'radiushotel-core' ),
					'h3' => esc_html__( 'H3', 'radiushotel-core' ),
					'h4' => esc_html__( 'H4', 'radiushotel-core' ),
					'h5' => esc_html__( 'H5', 'radiushotel-core' ),
					'h6' => esc_html__( 'H6', 'radiushotel-core' ),
				],
			]
		);
		$object->add_control(
			'title_line_number',
			[
				'label'        => esc_html__( 'Title line number', 'radiushotel-core' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'full',
				'options'      => [
					'full'       => esc_html__( '-Select-', 'radiushotel-core' ),
					'one-line'   => esc_html__( 'One line', 'radiushotel-core' ),
					'tow-line'   => esc_html__( 'Tow line', 'radiushotel-core' ),
					'three-line' => esc_html__( 'Three line', 'radiushotel-core' ),
				],
				'prefix_class' => 'title-',
				'render_type'  => 'content'
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .blog-post-card .entry-title',
			]
		);

		$object->add_control(
			'title_spacing',
			[
				'label'              => __( 'Title Spacing', 'radiushotel-core' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .blog-post-card .entry-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '14',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$object->start_controls_tabs(
			'title_style_tabs'
		);

		$object->start_controls_tab(
			'title_normal_tab',
			[
				'label' => __( 'Normal', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'title_hover_tab',
			[
				'label' => __( 'Hover', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'title_hover_color',
			[
				'label'     => __( 'Title Hover Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-title a:hover' => 'color: {{VALUE}} !important',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}

	/**
	 * Excerpt Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function excerpt_settings( $object ) {
		// Content Settings
		//=====================================================================

		$object->start_controls_section(
			'content_style',
			[
				'label'     => __( 'Excerpt Style', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'excerpt_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'content_limit',
			[
				'label'   => __( 'Excerpt Limit', 'radiushotel-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '15',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .article-inner-wrapper .entry-content',
			]
		);

		$object->add_control(
			'content_spacing',
			[
				'label'              => __( 'Excerpt Spacing', 'radiushotel-core' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'selectors'          => [
					'{{WRAPPER}} .article-inner-wrapper .entry-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
			]
		);

		$object->add_control(
			'content_color',
			[
				'label'     => __( 'Content Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .article-inner-wrapper .entry-content' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_section();
	}

	/**
	 * Meta Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function meta_settings( $object ) {


		$object->start_controls_section(
			'meta_info_style',
			[
				'label'     => __( 'Meta Settings', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'meta_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'meta_list',
			[
				'label'       => __( 'Choose Meta', 'radiushotel-core' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => ThemeFns::blog_meta_list(),
				'label_block' => true,
				'default'     => [ 'author', 'date' ],
				'description' => __( 'Select post meta.', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'meta_author',
			[
				'label'   => esc_html__( 'Author Avatar', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => false,
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'post_meta_typography',
				'selector' => '{{WRAPPER}} .blog-box .post-content .post-meta a',
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'meta_border',
				'label'    => __( 'Border', 'radiushotel-core' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$object->start_controls_tabs(
			'post_meta_style_tabs'
		);

		$object->start_controls_tab(
			'post_meta_normal_tab',
			[
				'label' => __( 'Normal', 'radiushotel-core' ),
			]
		);


		$object->add_control(
			'meta_color',
			[
				'label'     => __( 'Meta Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-meta' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'author_color',
			[
				'label'     => __( 'Author Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-meta .author a' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'post_meta_hover_tab',
			[
				'label' => __( 'Hover', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'link_hover_color',
			[
				'label'     => __( 'Meta Color:hover', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .radiushotel-post-meta a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}


	/**
	 * Separate Category
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function separate_category( $object ) {


		$object->start_controls_section(
			'separate_cat_style',
			[
				'label'     => __( 'Separate Category', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'separate_cat_visibility' => 'yes'
				]
			]
		);

		$object->add_control(
			'separate_cat',
			[
				'label'       => __( 'Choose Meta', 'radiushotel-core' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => ThemeFns::blog_meta_list(),
				'default'     => [ 'category' ],
				'label_block' => true,
				'description' => __( 'Select any one separate meta item for the best view', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'separate_meta_position',
			[
				'label'   => __( 'Separate Meta Position', 'radiushotel-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'above-title' => __( 'Above Title', 'radiushotel-core' ),
					'in-thumb'    => __( 'In Thumbnail', 'radiushotel-core' ),
				],
				'default' => 'above-title',
			]
		);

		$object->add_control(
			'different_cat_color',
			[
				'label'   => esc_html__( 'Different Category Color', 'radiushotel-core' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$object->add_control(
			'thumb_meta_position',
			[
				'label'        => __( 'Thumb meta position', 'radiushotel-core' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'top'    => __( 'top', 'radiushotel-core' ),
					'center' => __( 'Center', 'radiushotel-core' ),
					'bottom' => __( 'bottom', 'radiushotel-core' ),
				],
				'condition'    => [
					'separate_meta_position' => 'in-thumb'
				],
				'prefix_class' => 'thumb-meta-',
				'default'      => 'top',
			]
		);

		$object->add_responsive_control(
			'separate_meta_alignment',
			[
				'label'     => __( 'Alignment', 'radiushotel-core' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => __( 'Left', 'radiushotel-core' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'radiushotel-core' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'radiushotel-core' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'left',
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .separate-meta' => 'text-align: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'separate_cat_typography',
				'selector' => '{{WRAPPER}} .blog-post-card .separate-meta .meta-inner',
			]
		);

		$object->add_control(
			'above_cat_margin',
			[
				'label'      => __( 'Margin', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-card .separate-meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'above_cat_radius',
			[
				'label'      => __( 'Border Radius', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-card .separate-meta .meta-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'above_cat_padding',
			[
				'label'      => __( 'Padding', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-card .separate-meta .meta-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'separate_meta_border',
				'label'    => __( 'Border', 'radiushotel-core' ),
				'selector' => '{{WRAPPER}} .blog-post-card .separate-meta .meta-inner',
			]
		);

		$object->start_controls_tabs(
			'separate_cat_style_tabs'
		);

		$object->start_controls_tab(
			'separate_cat_normal_tab',
			[
				'label' => __( 'Normal', 'radiushotel-core' ),
			]
		);


		$object->add_control(
			'separate_cat_color',
			[
				'label'     => __( 'Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .separate-meta .meta-inner' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'separate_cat_link_color',
			[
				'label'     => __( 'Link Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .separate-meta .meta-inner a' => 'color: {{VALUE}}',
				],
			]
		);
		$object->add_control(
			'separate_cat_bg',
			[
				'label'     => __( 'Background', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .separate-meta .category-links a, {{WRAPPER}} .separate-meta .meta-inner:not(.category)' => 'background-color: {{VALUE}};border-color:{{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'separate_cat_hover_tab',
			[
				'label' => __( 'Hover', 'radiushotel-core' ),
			]
		);


		$object->add_control(
			'separate_cat_color_h',
			[
				'label'     => __( 'Link Color:hover', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .separate-meta .meta-inner a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();

		$object->end_controls_section();
	}

	/**
	 * Read More Settings
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function readmore_settings( $object ) {

		//Read More Style
		//====================

		$object->start_controls_section(
			'readmore_style',
			[
				'label'     => __( 'Read More Style', 'radiushotel-core' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'readmore_visibility' => 'yes'
				]
			]
		);


		$object->add_control(
			'readmore_text',
			[
				'label'       => __( 'Button Text', 'radiushotel-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Read More', 'radiushotel-core' ),
				'placeholder' => __( 'Type your title here', 'radiushotel-core' ),
			]
		);

		$object->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'readmore_typography',
				'selector' => '{{WRAPPER}} .blog-post-card .entry-footer .btn',
			]
		);

		$object->add_control(
			'readmore_spacing',
			[
				'label'              => __( 'Button Spacing', 'radiushotel-core' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px' ],
				'allowed_dimensions' => 'vertical',
				'default'            => [
					'top'      => '',
					'right'    => '',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				],
				'selectors'          => [
					'{{WRAPPER}} .blog-post-card .entry-footer' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'readmore_padding',
			[
				'label'      => __( 'Button Padding', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$object->add_control(
			'btn_border_radius',
			[
				'label'      => __( 'Border Radius', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->add_control(
			'show_btn_icon',
			[
				'label'        => __( 'Show Button Icon', 'radiushotel-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'radiushotel-core' ),
				'label_off'    => __( 'Hide', 'radiushotel-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		//Button style Tabs
		$object->start_controls_tabs(
			'readmore_style_tabs'
		);

		$object->start_controls_tab(
			'readmore_style_normal_tab',
			[
				'label' => __( 'Normal', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'readmore_color',
			[
				'label'     => __( 'Text Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color',
			[
				'label'     => __( 'Icon Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg',
			[
				'label'     => __( 'Background Color', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->start_controls_tab(
			'readmore_style_hover_tab',
			[
				'label' => __( 'Hover', 'radiushotel-core' ),
			]
		);

		$object->add_control(
			'readmore_color_hover',
			[
				'label'     => __( 'Text Color:hover', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'icon_color_hover',
			[
				'label'     => __( 'Icon Color:hover', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn:hover :is(i, svg)' => 'color: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'readmore_bg_hover',
			[
				'label'     => __( 'Background Color:hover', 'radiushotel-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-card .entry-footer .btn:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$object->end_controls_tab();

		$object->end_controls_tabs();
		$object->end_controls_section();

	}

	/**
	 * Post Card Styles
	 *
	 * @param $object
	 *
	 * @return void
	 */
	protected function post_card_settings( $object ) {
		$object->start_controls_section(
			'post_card_style',
			[
				'label' => __( 'Post Card Style', 'radiushotel-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$object->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'card_bg',
				'selector'       => '{{WRAPPER}} .article-inner-wrapper',
				'types'          => [ 'classic', 'gradient' ],
				'fields_options' => [
					'background' => [
						'label' => esc_html__( 'Card Background', 'the-post-grid' ),
					],
					'color'      => [
						'label' => 'Background Color',
					],
					'color_b'    => [
						'label' => 'Background Color 2',
					],
				],
			]
		);

		$object->add_control(
			'flex_item_bg',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Flex Item Background', 'radiushotel-core' ),
				'description' => esc_html__( 'If the top flex-item has a background, you can modify its color for emphasis.', 'radiushotel-core' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-bg: {{VALUE}}',
				],
			]
		);

		$object->add_control(
			'flex_item_border',
			[
				'type'        => Controls_Manager::COLOR,
				'label'       => esc_html__( 'Flex Item Border', 'radiushotel-core' ),
				'description' => esc_html__( 'If the top flex-item has a border, you can modify its border color.', 'radiushotel-core' ),
				'selectors'   => [
					'{{WRAPPER}} .article-inner-wrapper' => '--flex-item-border: {{VALUE}}',
				],
			]
		);

		$object->add_responsive_control(
			'card_padding',
			[
				'label'      => __( 'Padding', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .article-inner-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$object->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'label'    => __( 'Box Shadow', 'radiushotel-core' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$object->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'label'    => __( 'Border', 'radiushotel-core' ),
				'selector' => '{{WRAPPER}} .article-inner-wrapper',
			]
		);

		$object->add_control(
			'main_box_radius',
			[
				'label'      => __( 'Border Radius', 'radiushotel-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .article-inner-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$object->end_controls_section();
	}

	/**
	 * Flex layouts
	 * @return array[]
	 */
	protected function flex_layout() {
		return [
			'flex-1'  => [
				'title' => esc_html__( 'Layout 1', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-1.svg' ) ),
			],
			'flex-2'  => [
				'title' => esc_html__( 'Layout 2', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-2.svg' ) ),
			],
			'flex-3'  => [
				'title' => esc_html__( 'Layout 3', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-3.svg' ) ),
			],
			'flex-4'  => [
				'title' => esc_html__( 'Layout 4', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-4.svg' ) ),
			],
			'flex-5'  => [
				'title' => esc_html__( 'Layout 5', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-5.svg' ) ),
			],
			'flex-6'  => [
				'title' => esc_html__( 'Layout 6', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-6.svg' ) ),
			],
			'flex-7'  => [
				'title' => esc_html__( 'Layout 7', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-7.svg' ) ),
			],
			'flex-8'  => [
				'title' => esc_html__( 'Layout 8', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-8.svg' ) ),
			],
			'flex-9'  => [
				'title' => esc_html__( 'Layout 9', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-9.svg' ) ),
			],
			'flex-10' => [
				'title' => esc_html__( 'Layout 10', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-10.svg' ) ),
			],
			'flex-11' => [
				'title' => esc_html__( 'Layout 11', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-11.svg' ) ),
			],
			'flex-12' => [
				'title' => esc_html__( 'Layout 12', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/flex-12.svg' ) ),
			],
		];
	}

	/**
	 * Grid Layout
	 *
	 * @return array[]
	 */
	protected function grid_layout() {
		return [
			'default' => [
				'title' => esc_html__( 'Layout 1', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-1.svg' ) ),
			],
			'grid-2'  => [
				'title' => esc_html__( 'Layout 2', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-2.svg' ) ),
			],
			'grid-3'  => [
				'title' => esc_html__( 'Layout 3', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/grid-3.svg' ) ),
			],
			'list'    => [
				'title' => esc_html__( 'Layout 3', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-1.svg' ) ),
			],
			'list-2'  => [
				'title' => esc_html__( 'Layout 3', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-2.svg' ) ),
			],
			'list-3'  => [
				'title' => esc_html__( 'Layout 3', 'radiushotel-core' ),
				'url'   => esc_url( Fns::get_assets_url( 'images/layout/list-3.svg' ) ),
			],
		];
	}
}
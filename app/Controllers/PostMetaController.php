<?php

namespace RadiusHotelCore\Controllers;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Helpers\Fns;
use RadiusHotelCore\Framework\Postmeta\PostMeta;
use RadiusHotelCore\Traits\SingletonTraits;

class PostMetaController {
	use SingletonTraits;

	public function __construct() {
		add_action( 'init', [ $this, 'add_meta_box' ] );
	}

	/**
	 * Add all metabox
	 * @return void
	 */
	function add_meta_box() {

		PostMeta::add_meta_box(
			"radiushotel_page_settings",
			__( 'Page Layout', 'radiushotel-core' ),
			[ 'page', 'post' ],
			'',
			'',
			'high',
			[
				'tabs'   => [
					'layout' => [ __( 'Layout', 'radiushotel-core' ), 'dashicons-layout' ],
					'header' => [ __( 'Header', 'radiushotel-core' ), 'dashicons-table-row-before' ],
					'banner' => [ __( 'Banner', 'radiushotel-core' ), 'dashicons-cover-image' ],
					'page'   => [ __( 'Spacing & background', 'radiushotel-core' ), 'dashicons-admin-appearance' ],
				],
				'fields' => [
					"radiushotel_layout_meta_data" => [
						'label' => __( 'Layouts', 'radiushotel-core' ),
						'type'  => 'group',
						'value' => $this->get_post_page_meta_args(),
					],
				],
			]
		);
	}

	/**
	 * The value a post gets when a layout field is left on "default": the Customizer option for
	 * this post type, else the general one (same order as the theme's Options\Layouts).
	 *
	 * @param string     $key     Field key.
	 * @param array|null $options Select options (value => label); null for numbers.
	 * @param bool       $bool    On / off option.
	 *
	 * @return \Closure Returns a label, or '' when unknown.
	 */
	private function inherit( $key, $options = null, $bool = false ) {
		return function ( $post ) use ( $key, $options, $bool ) {
			if ( ! $post || ! class_exists( '\RadiusHotel\Options\Opt' ) || ! property_exists( '\RadiusHotel\Options\Opt', 'options' ) || ! is_array( \RadiusHotel\Options\Opt::$options ) ) {
				return '';
			}
			$all  = \RadiusHotel\Options\Opt::$options;
			$type = 'post' === $post->post_type ? 'single_post' : 'page';
			$v    = $all[ $type . '_' . $key ] ?? 'default';
			if ( '' === $v || null === $v || 'default' === $v ) {
				$v = $all[ 'radiushotel_' . $key ] ?? '';
			}
			if ( $bool ) {
				return ( 1 === (int) $v || 'on' === $v ) ? __( 'On', 'radiushotel-core' ) : __( 'Off', 'radiushotel-core' );
			}
			if ( null === $options ) {
				return is_numeric( $v ) ? (string) $v : '';
			}
			return 'default' !== (string) $v && isset( $options[ $v ] ) ? (string) $options[ $v ] : '';
		};
	}

	/** Does Raw Addons have published Elementor header / footer templates? Those replace the theme's own. */
	private function has_builder( $type ) {
		if ( ! class_exists( '\RawAddons\Helper\FnsBuilder' ) || ! method_exists( '\RawAddons\Helper\FnsBuilder', 'get_template_type' ) ) {
			return false;
		}
		return (bool) \RawAddons\Helper\FnsBuilder::get_template_type( $type );
	}

	/** Small page sketches for the layout cards. */
	private function layout_icons() {
		$frame = '<svg viewBox="0 0 64 44" aria-hidden="true"><rect x=".75" y=".75" width="62.5" height="42.5" rx="4" class="f"/><rect x="5" y="5" width="54" height="5" rx="1.5" class="h"/>%s</svg>';
		$main  = fn( $x, $w ) => sprintf( '<rect x="%1$d" y="14" width="%2$d" height="25" rx="1.5" class="m"/><rect x="%3$d" y="18" width="%4$d" height="2" rx="1" class="l"/><rect x="%3$d" y="23" width="%5$d" height="2" rx="1" class="l"/><rect x="%3$d" y="28" width="%4$d" height="2" rx="1" class="l"/>', $x, $w, $x + 3, $w - 6, $w - 12 );
		$side  = fn( $x ) => sprintf( '<rect x="%d" y="14" width="13" height="25" rx="1.5" class="s"/>', $x );
		return [
			'default'       => sprintf( $frame, '<rect x="5" y="14" width="54" height="25" rx="1.5" class="d"/><path d="M27.2 26.5a4.8 4.8 0 1 0 1.4-3.4M27.2 21.6v2.6h2.6" class="i"/>' ),
			'full-width'    => sprintf( $frame, $main( 5, 54 ) ),
			'left-sidebar'  => sprintf( $frame, $side( 5 ) . $main( 21, 38 ) ),
			'right-sidebar' => sprintf( $frame, $main( 5, 38 ) . $side( 46 ) ),
		];
	}

	function get_post_page_meta_args() {
		$sidebars  = [ 'default' => __( 'Default from customizer', 'radiushotel-core' ) ] + Fns::sidebar_lists();
		$singles   = [ 'post' ];
		$on_off    = [
			'default' => __( 'Default from customizer', 'radiushotel-core' ),
			'on'      => __( 'ON', 'radiushotel-core' ),
			'off'     => __( 'OFF', 'radiushotel-core' ),
		];
		$banner_on = [ 'banner' => [ 'default', 'on' ] ];

		$layout_opts = [
			'default'       => __( 'Default from customizer', 'radiushotel-core' ),
			'full-width'    => __( 'Full Width', 'radiushotel-core' ),
			'left-sidebar'  => __( 'Left Sidebar', 'radiushotel-core' ),
			'right-sidebar' => __( 'Right Sidebar', 'radiushotel-core' ),
		];
		$menu_align  = [
			'default'     => __( 'Default from customizer', 'radiushotel-core' ),
			'menu-left'   => __( 'Left Alignment', 'radiushotel-core' ),
			'menu-center' => __( 'Center Alignment', 'radiushotel-core' ),
			'menu-right'  => __( 'Right Alignment', 'radiushotel-core' ),
		];
		$header_w    = [
			'default' => __( 'Default from customizer', 'radiushotel-core' ),
			'box'     => __( 'Box Width', 'radiushotel-core' ),
			'full'    => __( 'Full Width', 'radiushotel-core' ),
		];

		return apply_filters( 'radiushotel_layout_meta_field', [
			/* ---------- Layout ---------- */
			'layout'            => [
				'label'   => __( 'Page layout', 'radiushotel-core' ),
				'tab'     => 'layout',
				'type'    => 'select',
				'control' => 'choice',
				'icons'   => $this->layout_icons(),
				'options' => $layout_opts,
				'default' => 'default',
				'inherit' => $this->inherit( 'layout', $layout_opts ),
			],
			'sidebar'           => [
				'label'   => __( 'Sidebar', 'radiushotel-core' ),
				'tab'     => 'layout',
				'type'    => 'select',
				'options' => $sidebars,
				'default' => 'default',
				'show_if' => [ 'layout' => [ 'default', 'left-sidebar', 'right-sidebar' ] ],
				'desc'    => __( 'The widget area shown next to the content.', 'radiushotel-core' ),
			],
			'post_img_ratio'    => [
				'label'      => __( 'Featured image height', 'radiushotel-core' ),
				'tab'        => 'layout',
				'type'       => 'select',
				'desc'       => __( 'How tall the featured image is at the top of this page.', 'radiushotel-core' ),
				'default'    => apply_filters( 'radiushotel_default_thumb_ratio', 'image-auto' ),
				'post_types' => $singles,
				'options'    => apply_filters( 'radiushotel_single_image_ratio', [
					'image-auto'  => __( 'Auto (Full height)', 'radiushotel-core' ),
					'image-100vh' => __( '100vh', 'radiushotel-core' ),
					'image-400'   => __( '400px', 'radiushotel-core' ),
					'image-450'   => __( '450px', 'radiushotel-core' ),
					'image-500'   => __( '500px', 'radiushotel-core' ),
					'image-550'   => __( '550px', 'radiushotel-core' ),
					'image-600'   => __( '600px', 'radiushotel-core' ),
					'image-700'   => __( '700px', 'radiushotel-core' ),
				] ),
			],

			/* ---------- Header ---------- */
			'header_builder_note' => [
				'type' => 'notice',
				'tab'  => 'header',
				'text' => __( 'This site has Elementor headers (Raw Addons → Header & Footer). Where one is shown, it replaces the theme header and these options do not apply.', 'radiushotel-core' ),
				'when' => fn() => $this->has_builder( 'header' ),
			],
			'header_width'      => [
				'label'   => __( 'Header width', 'radiushotel-core' ),
				'tab'     => 'header',
				'type'    => 'select',
				'options' => $header_w,
				'default' => 'default',
				'inherit' => $this->inherit( 'header_width', $header_w ),
			],
			'menu_alignment'    => [
				'label'   => __( 'Menu alignment', 'radiushotel-core' ),
				'tab'     => 'header',
				'type'    => 'select',
				'options' => $menu_align,
				'default' => 'default',
				'inherit' => $this->inherit( 'menu_alignment', $menu_align ),
			],
			'tr_header'         => [
				'label'   => __( 'Transparent header', 'radiushotel-core' ),
				'tab'     => 'header',
				'type'    => 'select',
				'options' => $on_off,
				'default' => 'default',
				'desc'    => __( 'The header sits over the top of the page, e.g. over a full-width image.', 'radiushotel-core' ),
				'inherit' => $this->inherit( 'tr_header', null, true ),
			],
			'top_bar'           => [
				'label'   => __( 'Top bar', 'radiushotel-core' ),
				'tab'     => 'header',
				'type'    => 'select',
				'options' => $on_off,
				'default' => 'default',
				'inherit' => $this->inherit( 'top_bar', null, true ),
			],

			/* ---------- Banner ---------- */
			'banner'            => [
				'label'   => __( 'Page banner', 'radiushotel-core' ),
				'tab'     => 'banner',
				'type'    => 'select',
				'options' => $on_off,
				'default' => 'default',
				'desc'    => __( 'The strip under the header with the page title and breadcrumb.', 'radiushotel-core' ),
				'inherit' => $this->inherit( 'banner', null, true ),
			],
			'breadcrumb_title'  => [
				'label'      => __( 'Title in the banner', 'radiushotel-core' ),
				'tab'        => 'banner',
				'type'       => 'select',
				'options'    => $on_off,
				'default'    => 'default',
				'show_if'    => $banner_on,
				'post_types' => [ 'page' ], // Posts show their title under the banner, never in it.
				'inherit' => $this->inherit( 'breadcrumb_title', null, true ),
			],
			'breadcrumb'        => [
				'label'   => __( 'Breadcrumb', 'radiushotel-core' ),
				'tab'     => 'banner',
				'type'    => 'select',
				'options' => $on_off,
				'default' => 'default',
				'show_if' => $banner_on,
				'desc'    => __( 'On posts the banner only holds the breadcrumb, so turning it off hides the banner.', 'radiushotel-core' ),
				'inherit' => $this->inherit( 'breadcrumb', null, true ),
			],
			'banner_height'     => [
				'label'   => __( 'Banner height', 'radiushotel-core' ),
				'tab'     => 'banner',
				'type'    => 'number',
				'unit'    => 'px',
				'default' => 'default',
				'show_if' => $banner_on,
				'inherit' => $this->inherit( 'banner_height' ),
			],
			'banner_image'      => [
				'label'   => __( 'Banner background image', 'radiushotel-core' ),
				'tab'     => 'banner',
				'type'    => 'image',
				'show_if' => $banner_on,
			],
			'banner_color'      => [
				'label'   => __( 'Banner background colour', 'radiushotel-core' ),
				'tab'     => 'banner',
				'type'    => 'color_picker',
				'show_if' => $banner_on,
			],

			/* ---------- Page ---------- */
			'padding_top'       => [
				'label'   => __( 'Space above the content', 'radiushotel-core' ),
				'tab'     => 'page',
				'type'    => 'number',
				'unit'    => 'px',
				'inherit' => $this->inherit( 'padding_top' ),
			],
			'padding_bottom'    => [
				'label'   => __( 'Space below the content', 'radiushotel-core' ),
				'tab'     => 'page',
				'type'    => 'number',
				'unit'    => 'px',
				'inherit' => $this->inherit( 'padding_bottom' ),
			],
			'page_bg_color'     => [
				'label' => __( 'Page background colour', 'radiushotel-core' ),
				'tab'   => 'page',
				'type'  => 'color_picker',
			],
			'page_bg_image'     => [
				'label' => __( 'Page background image', 'radiushotel-core' ),
				'tab'   => 'page',
				'type'  => 'image',
			],
		] );
	}
}

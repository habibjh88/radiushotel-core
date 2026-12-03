<?php
/**
 * Meta box framework: register meta boxes from field arrays, render and save them.
 *
 * Moved here from Raw Addons (it was removed there) so RadiusHotel's layout, service and
 * project options no longer depend on another plugin. Only the field types RadiusHotel
 * uses are supported: group, text, textarea, number, date, select, image and color_picker.
 * A box can split its fields into tabs: [ 'tabs' => [ slug => [ label, dashicon ] ], 'fields' => … ]
 * with 'tab' => slug on each field (see MetaFields for the other field options).
 *
 * @package RadiusHotelCore
 */

namespace RadiusHotelCore\Framework\Postmeta;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Traits\SingletonTraits;

/**
 * Postmeta class
 */
class PostMeta {
	use SingletonTraits;

	private static $metaboxes = [];
	private static $metabox_fields = [];

	const NONCE_ACTION = 'radiushotel_metabox_save';
	const NONCE_FIELD  = 'radiushotel_metabox_nonce';

	private function __construct() {
		add_action( 'add_meta_boxes', [ __CLASS__, 'register_meta_boxes' ], 5 );
		add_action( 'save_post', [ __CLASS__, 'save_metaboxes' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
	}

	/**
	 * Collect a meta box. Same arguments as the old Raw Addons framework.
	 *
	 * @param string       $id         Meta box id.
	 * @param string       $title      Title.
	 * @param string|array $post_types Screens.
	 * @param callable     $callback   Custom render callback (optional).
	 * @param string       $context    normal|side|advanced.
	 * @param string       $priority   high|low|default.
	 * @param array        $fields     [ 'fields' => [ meta_key => field ] ].
	 *
	 * @return void
	 */
	public static function add_meta_box( $id, $title, $post_types, $callback = '', $context = '', $priority = '', $fields = [] ) {
		$fields = apply_filters( 'radiushotel_postmeta_field_' . $id, $fields );

		self::$metaboxes[ $id ]      = apply_filters(
			'radiushotel_metabox_' . $id,
			[
				'title'         => $title,
				'callback'      => $callback,
				'post_type'     => $post_types,
				'context'       => $context ?: 'normal',
				'priority'      => $priority ?: 'default',
				'callback_args' => $fields,
			]
		);
		self::$metabox_fields[ $id ] = [
			'post_type' => (array) $post_types,
			'fields'    => $fields['fields'] ?? [],
		];
	}

	/**
	 * @return void
	 */
	public static function register_meta_boxes() {
		foreach ( self::$metaboxes as $metabox_id => $args ) {
			add_meta_box(
				$metabox_id,
				$args['title'],
				$args['callback'] ?: [ __CLASS__, 'display_metaboxes' ],
				$args['post_type'],
				$args['context'],
				$args['priority'],
				$args['callback_args']
			);
		}
	}

	/**
	 * @param \WP_Post $post
	 * @param array    $metabox
	 *
	 * @return void
	 */
	public static function display_metaboxes( $post, $metabox ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
		MetaFields::display_fields( $metabox['args']['fields'] ?? [], $post->ID, $metabox['args']['tabs'] ?? [] );
	}

	/**
	 * Color picker and media uploader, only on edit screens that show one of our boxes.
	 *
	 * @param string $hook
	 *
	 * @return void
	 */
	public static function enqueue_assets( $hook ) {
		if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
			return;
		}
		$screen     = get_current_screen();
		$post_types = array_merge( ...array_values( array_column( self::$metabox_fields, 'post_type' ) ?: [ [] ] ) );
		if ( ! $screen || ! in_array( $screen->post_type, $post_types, true ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		$dev = defined( 'WP_DEBUG' ) && WP_DEBUG;
		$v   = fn( $f ) => $dev ? (string) filemtime( RADIUSHOTEL_CORE_BASE_DIR . 'assets/' . $f ) : RADIUSHOTEL_CORE;
		wp_enqueue_style( 'radiushotel-metabox', RADIUSHOTEL_CORE_BASE_URL . 'assets/css/admin-metabox.css', [ 'dashicons' ], $v( 'css/admin-metabox.css' ) );
		wp_enqueue_script( 'radiushotel-metabox', RADIUSHOTEL_CORE_BASE_URL . 'assets/js/admin-metabox.js', [ 'jquery', 'wp-color-picker' ], $v( 'js/admin-metabox.js' ), true );
	}

	/**
	 * Save every registered field that belongs to this post's type.
	 *
	 * @param int $post_id
	 *
	 * @return void
	 */
	public static function save_metaboxes( $post_id ) {
		if ( empty( $_POST[ self::NONCE_FIELD ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$post_type = get_post_type( $post_id );
		foreach ( self::$metabox_fields as $box ) {
			if ( ! in_array( $post_type, $box['post_type'], true ) ) {
				continue;
			}
			foreach ( $box['fields'] as $meta_key => $field ) {
				self::save_single_meta( $meta_key, $field, $post_id );
			}
		}
	}

	/**
	 * @param string $meta_key
	 * @param array  $field
	 * @param int    $post_id
	 *
	 * @return void
	 */
	private static function save_single_meta( $meta_key, $field, $post_id ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified in save_metaboxes().
		if ( ! isset( $_POST[ $meta_key ] ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- verified above; sanitized per field type below.
		$raw = wp_unslash( $_POST[ $meta_key ] );

		if ( 'group' === ( $field['type'] ?? '' ) ) {
			// Keep only the keys the group defines; anything else in the request is dropped.
			$raw   = is_array( $raw ) ? $raw : [];
			$value = [];
			foreach ( (array) ( $field['value'] ?? [] ) as $key => $child ) {
				if ( isset( $raw[ $key ] ) ) {
					$value[ $key ] = self::sanitize_field( $raw[ $key ], $child );
				}
			}
		} else {
			$value = self::sanitize_field( $raw, $field );
		}

		update_post_meta( $post_id, $meta_key, $value );
	}

	/**
	 * Sanitize one value according to its field definition.
	 *
	 * @param mixed $data
	 * @param array $field
	 *
	 * @return mixed
	 */
	public static function sanitize_field( $data, $field ) {
		if ( is_array( $data ) ) {
			return '';
		}
		$data = (string) $data;

		switch ( $field['type'] ?? 'text' ) {
			case 'select':
				$options = (array) ( $field['options'] ?? [] );

				return array_key_exists( $data, $options ) ? $data : (string) ( $field['default'] ?? '' );
			case 'number':
				return is_numeric( $data ) ? $data + 0 : '';
			case 'image':
				return absint( $data ) ?: '';
			case 'color_picker':
				return sanitize_hex_color( $data ) ?: '';
			case 'date':
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $data ) ? $data : '';
			case 'textarea':
				return sanitize_textarea_field( $data );
			default:
				return sanitize_text_field( $data );
		}
	}
}

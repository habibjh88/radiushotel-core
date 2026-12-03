<?php

namespace RadiusHotelCore\Helper;

defined( 'ABSPATH' ) || exit;

class Fns {

	public static function doing_it_wrong( $function, $message, $version ) {
		// @codingStandardsIgnoreStart
		$message .= ' Backtrace: ' . wp_debug_backtrace_summary();
		_doing_it_wrong( $function, $message, $version );
	}

	/**
	 * @param        $template_name
	 * @param string $template_path
	 * @param string $default_path
	 *
	 * @return mixed|void
	 */
	public static function locate_template( $template_name, $template_path = '', $default_path = '' ) {
		$template_name = $template_name . ".php";
		if ( ! $template_path ) {
			$template_path = 'radiushotel-core/';
		}

		if ( ! $default_path ) {
			$default_path = untrailingslashit( RADIUSHOTEL_CORE_BASE_DIR ) . '/templates/';
		}

		$template_files = trailingslashit( $template_path ) . $template_name;

		$template = locate_template( apply_filters( 'radiushotel_locate_template_files', $template_files, $template_name, $template_path, $default_path ) );

		// Get default template/.
		if ( ! $template ) {
			$template = trailingslashit( $default_path ) . $template_name;
		}

		return apply_filters( 'radiushotel_locate_template', $template, $template_name );
	}

	/**
	 * Template Content
	 *
	 * @param string $template_name Template name.
	 * @param array $args Arguments. (default: array).
	 * @param string $template_path Template path. (default: '').
	 * @param string $default_path Default path. (default: '').
	 */
	public static function get_template( $template_name, $args = null, $template_path = '', $default_path = '' ) {

		if ( ! empty( $args ) && is_array( $args ) ) {
			extract( $args, EXTR_SKIP ); // @codingStandardsIgnoreLine -- EXTR_SKIP: $args can never overwrite $template_name, $template_path or $default_path.
		}

		$located = self::locate_template( $template_name, $template_path, $default_path );


		if ( ! file_exists( $located ) ) {
			// translators: %s template
			self::doing_it_wrong( __FUNCTION__, sprintf( __( '%s does not exist.', 'raw-addons' ), '<code>' . $located . '</code>' ), '1.0' );

			return;
		}

		// Allow 3rd party plugin filter template file from their plugin.
		$located = apply_filters( 'radiushotel_get_template', $located, $template_name, $args );

		do_action( 'radiushotel_before_template_part', $template_name, $located, $args );

		include $located;

		do_action( 'radiushotel_after_template_part', $template_name, $located, $args );
	}

	/**
	 * Anonymous, salted fingerprint of the visitor (network address and browser) for "one vote
	 * per reader" checks. Nothing personal is stored: only this hash, in short-lived transients.
	 *
	 * @return string
	 */
	public static function client_hash() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		/**
		 * The address used to tell readers apart, e.g. from a proxy header behind a CDN.
		 *
		 * @param string $ip REMOTE_ADDR.
		 */
		$ip = (string) apply_filters( 'radiushotel_client_ip', $ip );
		return hash_hmac( 'sha256', $ip . '|' . $ua . '|' . get_current_user_id(), wp_salt( 'nonce' ) );
	}

	/**
	 * Get Asset URL
	 * @return string
	 */
	public static function get_assets_url( $path = null ) {
		return RADIUSHOTEL_CORE_BASE_URL . 'assets/' . $path;
	}

	/**
	 * Get all Post Type
	 * @return array
	 */
	public static function get_post_types( $exc = '' ) {
		$post_types = get_post_types(
			[
				'public' => true,
			],
			'objects'
		);
		$post_types = wp_list_pluck( $post_types, 'label', 'name' );

		$exclude = [ 'attachment', 'revision', 'nav_menu_item', 'elementor_library', 'rawadd_builder', 'e-landing-page', 'elementor-raw_addons' ];
		if ( $exc ) {
			$exclude = array_merge( $exclude, $exc );
		}

		foreach ( $exclude as $ex ) {
			unset( $post_types[ $ex ] );
		}

		return $post_types;
	}





	/**
	 * Grid Columns
	 *
	 * @return mixed|null
	 */
	public static function column_list() {
		$columns = [
			''   => __( '-Select-', 'radiushotel-core' ),
			'2'  => __( '6 Columns', 'radiushotel-core' ),
			'20' => __( '5 Columns', 'radiushotel-core' ),
			'3'  => __( '4 Columns', 'radiushotel-core' ),
			'4'  => __( '3 Columns', 'radiushotel-core' ),
			'6'  => __( '2 Columns', 'radiushotel-core' ),
			'12' => __( '1 Columns', 'radiushotel-core' ),
		];

		return apply_filters( 'radiushotel_gird_columns', $columns );
	}



	/**
	 * Get All Image Sizes
	 *
	 * @return array
	 */
	public static function image_size_lists() {
		global $_wp_additional_image_sizes;
		$image_sizes = [
			''          => __( '--Select--', 'raw-addons' ),
			'full'      => __( 'Full', 'raw-addons' ),
			'large'     => __( 'Large', 'raw-addons' ),
			'medium'    => __( 'Medium', 'raw-addons' ),
			'thumbnail' => __( 'Thumbnail', 'raw-addons' ),
		];
		if ( ! empty( $_wp_additional_image_sizes ) ) {
			foreach ( $_wp_additional_image_sizes as $index => $item ) {
				$image_sizes[ $index ] = __( ucwords( $index . ' - ' . $item['width'] . 'x' . $item['height'] ), 'raw-addons' );
			}
		}

		return $image_sizes;
	}

	/**
	 * Contact markup render
	 *
	 * @param $instance
	 *
	 * @return false|string
	 */
	public static function contact_render( $instance ) {
		ob_start();
		?>
		<div class="radiushotel-contact-widget-wrapper">
			<ul>
				<?php if ( ! empty( $instance['address'] ) ) : ?>
					<li>
						<p><?php echo esc_html( $instance['address'] ); ?></p>
					</li>
				<?php endif; ?>

				<?php if ( ! empty( $instance['phone'] ) ) : ?>
					<li class="phone-no"><p><a target="_blank" href="tel:<?php echo esc_attr( $instance['phone'] ); ?>"><?php echo esc_html( $instance['phone'] ); ?></a></p>
					</li>
				<?php endif; ?>

				<?php if ( ! empty( $instance['mail'] ) ) : ?>
					<li><p><a target="_blank" href="mailto:<?php echo esc_attr( sanitize_email( $instance['mail'] ) ); ?>"><?php echo esc_html( $instance['mail'] ); ?></a></p>
					</li>
				<?php endif; ?>

				<?php if ( ! empty( $instance['website'] ) ) : ?>
					<li><p><a target="_blank" href="<?php echo esc_url( $instance['website'] ); ?>"><?php echo esc_html( $instance['website'] ); ?></a></p>
					</li>
				<?php endif; ?>
			</ul>
		</div>
		<?php
		return ob_get_clean();
	}



}



<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotelCore\Widgets;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Options\Opt;
use RadiusHotelCore\Generator\WidgetFieldsGenerator;
use RadiusHotel\Helpers\Fns;
use \WP_Widget;

/**
 * About_Widget class
 */
class About_Widget extends WP_Widget {

	/**
	 * Class constructor
	 */
	public function __construct() {
		$id    = RADIUSHOTEL_CORE_PREFIX . '_about';
		$title = __( 'RadiusHotel: About', 'radiushotel-core' );
		$args  = [
			'description' => __( 'Displays Contact Info', 'radiushotel-core' ),
		];
		parent::__construct( $id, $title, $args );
	}

	/**
	 * Widget
	 *
	 * @param $args
	 * @param $instance
	 *
	 * @return void
	 */
	public function widget( $args, $instance ) {
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( ! empty( $instance['show_logo'] ) ) { ?>
			<div class="about-logo">
				<?php
				if ( ! empty( $instance['logo'] ) ) {
					echo wp_get_attachment_image( $instance['logo'], 'full' );
				} else {
					$logo_type = 'main';
					if ( in_array( Opt::$footer_style, [ '2', '3' ] ) ) {
						$logo_type = 'light';
					}
					radiushotel_site_logo( $logo_type );
				}
				?>
			</div>
			<?php
		}

		if ( ! empty( $instance['description'] ) ) {
			echo "<p class='description'>" . radiushotel_html( $instance['description'], '', false ) . "</p>";
		}
		$address = ! empty( $instance['show_website'] );
		$phone   = ! empty( $instance['show_phone'] );
		$email   = ! empty( $instance['show_email'] );

		radiushotel_contact_info( $address, $phone, $email );

		if ( ! empty( $instance['show_social'] ) ) {
			echo "<div class='about-social'>";
			radiushotel_get_social_html();
			echo "</div>";
		}
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Update
	 *
	 * @param $new_instance
	 * @param $old_instance
	 *
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$instance                 = [];
		$instance['title']        = ! empty( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['logo']         = ! empty( $new_instance['logo'] ) ? sanitize_text_field( $new_instance['logo'] ) : '';
		$instance['description']  = ! empty( $new_instance['description'] ) ? sanitize_textarea_field( $new_instance['description'] ) : '';
		$instance['show_social']  = ! empty( $new_instance['show_social'] ) ? sanitize_text_field( $new_instance['show_social'] ) : '';
		$instance['show_logo']    = ! empty( $new_instance['show_logo'] ) ? sanitize_text_field( $new_instance['show_logo'] ) : '';
		$instance['show_phone']   = ! empty( $new_instance['show_phone'] ) ? sanitize_text_field( $new_instance['show_phone'] ) : '';
		$instance['show_email']   = ! empty( $new_instance['show_email'] ) ? sanitize_text_field( $new_instance['show_email'] ) : '';
		$instance['show_address'] = ! empty( $new_instance['show_address'] ) ? sanitize_text_field( $new_instance['show_address'] ) : '';

		return $instance;
	}

	/**
	 * Form
	 *
	 * @param $instance
	 *
	 * @return void
	 */
	public function form( $instance ) {
		$defaults = [
			'title'       => '',
			'logo'        => '',
			'show_social' => 'on',
			'show_logo'   => 'on',
			'description' => 'RADIUSHOTEL, a tech giant founded in 2018, offering diverse Themes & Plugins,. It focuses on innovation and accessibility,',
		];
		$instance = wp_parse_args( (array) $instance, $defaults );

		$fields = [
			'title'        => [
				'label' => esc_html__( 'Title', 'radiushotel-core' ),
				'type'  => 'text',
			],
			'logo'         => [
				'label' => esc_html__( 'Logo', 'radiushotel-core' ),
				'type'  => 'image',
				'desc'  => esc_html__( 'Conditionally display the light or dark logo based on the chosen footer style; refrain from preselecting any logo. ', 'radiushotel-core' ),
			],
			'description'  => [
				'label' => esc_html__( 'Enter Description', 'radiushotel-core' ),
				'type'  => 'textarea',
			],
			'show_logo'    => [
				'label' => esc_html__( 'Show Site Logo', 'radiushotel-core' ),
				'type'  => 'checkbox',
			],
			'show_social'  => [
				'label' => esc_html__( 'Show Social Icon', 'radiushotel-core' ),
				'type'  => 'checkbox',
			],
			'show_phone'   => [
				'label' => esc_html__( 'Show Phone', 'radiushotel-core' ),
				'type'  => 'checkbox',
			],
			'show_email'   => [
				'label' => esc_html__( 'Show Email', 'radiushotel-core' ),
				'type'  => 'checkbox',
			],
			'show_address' => [
				'label' => esc_html__( 'Show Address', 'radiushotel-core' ),
				'type'  => 'checkbox',
			],

		];

		WidgetFieldsGenerator::display( $fields, $instance, $this );
	}
}

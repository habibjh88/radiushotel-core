<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotelCore\Api\Widgets;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Generator\WidgetFieldsGenerator;
use \WP_Widget;

class Search_Widget extends WP_Widget {

	public function __construct() {
		$id    = RADIUSHOTEL_CORE_PREFIX . '_search';
		$title = __( 'RadiusHotel: Search', 'radiushotel-core' );
		$args  = [
			'description' => __( 'Displays Search Field', 'radiushotel-core' ),
		];
		parent::__construct( $id, $title, $args );
	}

	public function widget( $args, $instance ) {

		echo wp_kses_post( $args['before_widget'] );
		$title = apply_filters( 'widget_title', $instance['title'] );
		if ( ! empty( $title ) ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput -- before/after_title come from register_sidebar().
		}
		?>
		<div class="quaxa-search-form">
			<?php echo get_search_form() ?>
		</div>
		<?php
		echo wp_kses_post( $args['after_widget'] );
	}

	public function update( $new_instance, $old_instance ) {
		$instance                = [];
		$instance['title']       = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';

		return $instance;
	}

	public function form( $instance ) {
		$defaults = [
			'title'       => '',
		];
		$instance = wp_parse_args( (array) $instance, $defaults );

		$fields = [
			'title'       => [
				'label' => esc_html__( 'Title', 'radiushotel-core' ),
				'type'  => 'text',
			],
		];

		WidgetFieldsGenerator::display( $fields, $instance, $this );
	}

}
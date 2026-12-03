<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotelCore\Api;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Traits\SingletonTraits;
class SettingsApi {
	use SingletonTraits;

	public function __construct() {
		add_action( 'admin_init', [ $this, 'register_settings' ] );
	}

	function register_settings() {
		// Register the setting so WordPress knows about it
		register_setting( 'general', 'radiushotel_gfonts_option', [
			'type'              => 'string',
			'sanitize_callback' => function ( $value ) {
				return 'yes' === $value ? 'yes' : 'no';
			},
			'default'           => 'no',
		] );

		// Add the field to the General Settings page
		add_settings_field(
			'radiushotel_gfonts_option', // ID
			'RadiusHotel Google Fonts',   // Title
			[$this, 'gfonts_option_callback'], // Callback function to output the field
			'general'           // Page (General Settings)
		);
	}

	// Output the select field
	public function gfonts_option_callback() {
		$value = get_option( 'radiushotel_gfonts_option', 'no' );
		?>
		<select name="radiushotel_gfonts_option">
            <option value="no" <?php selected( $value, 'no' ); ?>><?php echo esc_html__( 'Load all fonts', 'radiushotel-core' ) ?></option>
            <option value="yes" <?php selected( $value, 'yes' ); ?>><?php echo esc_html__( 'Load popular fonts only', 'radiushotel-core' ) ?></option>
		</select>
		<p class="description">
			<?php echo esc_html__( "If the Customizer is not loading correctly, you can choose to load only popular Google Fonts from here to improve performance.", "radiushotel-core" ) ?>
		</p>
		<?php
	}
}
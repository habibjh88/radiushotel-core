<?php
/**
 * Developer tool: writes the demo widget and Customizer files for OCDI.
 *
 * Loaded only when RADIUSHOTEL_CORE_EXPORT is defined. On the demo site, an admin
 * opens Tools > Export RadiusHotel Demo and clicks the button; the files are written
 * to radiushotel-core/sample-data/. contents.xml comes from Tools > Export (All content).
 *
 * @package radiushotel-core
 */

namespace RadiusHotelCore\ImportExport;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Traits\SingletonTraits;

class Exporter {

	use SingletonTraits;

	const ACTION = 'radiushotel_core_export_demo';

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'admin_menu' ] );
		add_action( 'admin_post_' . self::ACTION, [ $this, 'handle_export' ] );
	}

	/**
	 * Tools > Export RadiusHotel Demo.
	 *
	 * @return void
	 */
	public function admin_menu() {
		add_management_page(
			__( 'Export RadiusHotel Demo', 'radiushotel-core' ),
			__( 'Export RadiusHotel Demo', 'radiushotel-core' ),
			'manage_options',
			'radiushotel-core-export',
			[ $this, 'render_page' ]
		);
	}

	/**
	 * @return void
	 */
	public function render_page() {
		$dir = OneClickDemoImport::sample_data_dir();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$done = isset( $_GET['exported'] );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Export RadiusHotel Demo', 'radiushotel-core' ); ?></h1>
			<?php if ( $done ) : ?>
				<div class="notice notice-success"><p><?php esc_html_e( 'widgets.wie and customizer.dat were written.', 'radiushotel-core' ); ?></p></div>
			<?php endif; ?>
			<p>
				<?php
				/* translators: %s: folder path. */
				printf( esc_html__( 'Writes widgets.wie and customizer.dat to %s', 'radiushotel-core' ), '<code>' . esc_html( $dir ) . '</code>' );
				?>
			</p>
			<p><?php esc_html_e( 'Export the content with Tools > Export > All content and save it there as contents.xml.', 'radiushotel-core' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
				<?php wp_nonce_field( self::ACTION ); ?>
				<?php submit_button( __( 'Export widgets and Customizer', 'radiushotel-core' ) ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * @return void
	 */
	public function handle_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'radiushotel-core' ), 403 );
		}
		check_admin_referer( self::ACTION );

		$dir = OneClickDemoImport::sample_data_dir();
		if ( ! wp_mkdir_p( $dir ) ) {
			wp_die( esc_html__( 'The sample-data folder is not writable.', 'radiushotel-core' ) );
		}

		$this->write( $dir . 'widgets.wie', wp_json_encode( $this->widgets_data() ) );
		// OCDI reads the Customizer file with unserialize().
		$this->write( $dir . 'customizer.dat', serialize( $this->customizer_data() ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_serialize

		wp_safe_redirect( admin_url( 'tools.php?page=radiushotel-core-export&exported=1' ) );
		exit;
	}

	/**
	 * Widgets per sidebar, in the .wie format OCDI imports:
	 * { sidebar_id: { widget_id: instance } }.
	 *
	 * @return array
	 */
	private function widgets_data() {
		$data = [];

		foreach ( wp_get_sidebars_widgets() as $sidebar_id => $widget_ids ) {
			if ( 'wp_inactive_widgets' === $sidebar_id || ! is_array( $widget_ids ) || ! $widget_ids ) {
				continue;
			}

			foreach ( $widget_ids as $widget_id ) {
				if ( ! preg_match( '/^(.+)-(\d+)$/', $widget_id, $match ) ) {
					continue;
				}
				$instances = get_option( 'widget_' . $match[1] );
				if ( isset( $instances[ $match[2] ] ) ) {
					$data[ $sidebar_id ][ $widget_id ] = $instances[ $match[2] ];
				}
			}
		}

		return $data;
	}

	/**
	 * Theme mods in the format OCDI imports. Menu locations and the custom CSS
	 * post id are site specific; the importer sets the menus itself.
	 *
	 * @return array
	 */
	private function customizer_data() {
		$mods = get_theme_mods();
		unset( $mods['nav_menu_locations'], $mods['custom_css_post_id'], $mods['sidebars_widgets'] );

		return [
			// OCDI compares this with get_template(), so a child theme still matches.
			'template' => get_template(),
			'mods'     => $mods ? $mods : [],
			'options'  => [],
			'wp_css'   => wp_get_custom_css(),
		];
	}

	/**
	 * @param string $file    Path.
	 * @param string $content Content.
	 *
	 * @return void
	 */
	private function write( $file, $content ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- developer export tool.
		if ( false === file_put_contents( $file, $content ) ) {
			/* translators: %s: file path. */
			wp_die( esc_html( sprintf( __( 'Could not write %s', 'radiushotel-core' ), $file ) ) );
		}
	}
}

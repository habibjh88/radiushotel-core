<?php
/**
 * Demo import through the One Click Demo Import (OCDI) plugin.
 *
 * Content (pages, posts, projects, services, menus, media, Elementor and
 * Raw Addons header/footer templates), widgets and Customizer settings are
 * imported from the files in `sample-data/`. Every demo uses the same files
 * and only differs by the page that becomes the front page.
 *
 * @package radiushotel-core
 */

namespace RadiusHotelCore\ImportExport;

defined( 'ABSPATH' ) || exit;

use RadiusHotelCore\Traits\SingletonTraits;

class OneClickDemoImport {

	use SingletonTraits;

	/**
	 * Live demo URL. Links that point here in the imported content are
	 * changed to this site's URL after the import.
	 */
	const DEMO_URL = 'https://www.radiushotel.com/demo/wordpress/themes/radiushotel/';

	/**
	 * Option that asks for a rewrite flush on the next request.
	 */
	const FLUSH_OPTION = 'radiushotel_core_ocdi_flush_rewrite';

	/**
	 * Option that remembers the Elementor upload setting while importing.
	 */
	const UPLOAD_OPTION = 'radiushotel_core_ocdi_elementor_upload';

	/**
	 * OCDI admin page slug.
	 */
	const PAGE_SLUG = 'one-click-demo-import';

	public function __construct() {
		// The demos only make sense for the RadiusHotel theme (or a child of it).
		if ( ! class_exists( 'OCDI_Plugin' ) || 'radiushotel' !== get_template() ) {
			return;
		}

		add_filter( 'ocdi/import_files', [ $this, 'import_files' ] );
		add_filter( 'ocdi/register_plugins', [ $this, 'register_plugins' ] );
		add_filter( 'ocdi/plugin_page_setup', [ $this, 'page_setup' ] );
		add_filter( 'ocdi/regenerate_thumbnails_in_content_import', '__return_false' );

		add_action( 'ocdi/before_content_import', [ $this, 'before_content_import' ] );
		add_action( 'ocdi/before_widgets_import', [ $this, 'before_widgets_import' ] );
		add_action( 'ocdi/after_import', [ $this, 'after_import' ] );

		add_action( 'init', [ $this, 'maybe_flush_rewrite_rules' ], 99 );
		add_action( 'admin_notices', [ $this, 'requirements_notice' ] );
		add_action( 'admin_head', [ $this, 'page_style' ] );
		add_filter( 'plugin_action_links_' . RADIUSHOTEL_CORE_BASE_FILE_NAME, [ $this, 'plugin_action_links' ] );
	}

	/**
	 * Demo list. Filter `radiushotel_core_demos` to add or change demos.
	 *
	 * `front_page` lists page slugs or titles to try, in order, for the front page.
	 *
	 * @return array
	 */
	public function get_demos() {
		$demos = [
			'demo1' => [
				'title'      => __( 'Main', 'radiushotel-core' ),
				'front_page' => [ 'home', 'home-1' ],
				'preview'    => '',
			],
			'demo2' => [
				'title'      => __( 'Business Agency', 'radiushotel-core' ),
				'front_page' => [ 'home-2' ],
				'preview'    => 'home-2/',
			],
			'demo3' => [
				'title'      => __( 'AI Software', 'radiushotel-core' ),
				'front_page' => [ 'home-3' ],
				'preview'    => 'home-3/',
			],
			'demo4' => [
				'title'      => __( 'Seo Digital', 'radiushotel-core' ),
				'front_page' => [ 'home-4' ],
				'preview'    => 'home-4/',
			],
			'demo5' => [
				'title'      => __( 'Finance Apps', 'radiushotel-core' ),
				'front_page' => [ 'home-5' ],
				'preview'    => 'home-5/',
			],
			'demo6' => [
				'title'      => __( 'Investment', 'radiushotel-core' ),
				'front_page' => [ 'home-6' ],
				'preview'    => 'home-6/',
			],
			'demo7' => [
				'title'      => __( 'Creative Portfolio', 'radiushotel-core' ),
				'front_page' => [ 'home-7' ],
				'preview'    => 'home-7/',
			],
			'demo8' => [
				'title'      => __( 'Personal Portfolio', 'radiushotel-core' ),
				'front_page' => [ 'home-8' ],
				'preview'    => 'home-8/',
			],
		];

		return apply_filters( 'radiushotel_core_demos', $demos );
	}

	/**
	 * Folder that holds contents.xml, widgets.wie and customizer.dat.
	 *
	 * @return string
	 */
	public static function sample_data_dir() {
		return apply_filters( 'radiushotel_core_sample_data_dir', trailingslashit( RADIUSHOTEL_CORE_BASE_DIR ) . 'sample-data/' );
	}

	/**
	 * OCDI demo list.
	 *
	 * @return array
	 */
	public function import_files() {
		$dir    = self::sample_data_dir();
		$files  = [
			'local_import_file'            => $dir . 'contents.xml',
			'local_import_widget_file'     => $dir . 'widgets.wie',
			'local_import_customizer_file' => $dir . 'customizer.dat',
		];
		$config = [];

		foreach ( $this->get_demos() as $id => $demo ) {
			$item = [
				'import_file_id'           => $id,
				'import_file_name'         => $demo['title'],
				'import_preview_image_url' => RADIUSHOTEL_CORE_BASE_URL . 'screenshots/' . substr( $id, 4 ) . '.png',
				'preview_url'              => self::DEMO_URL . $demo['preview'],
				'import_notice'            => __( 'Best on a new site. Your current widgets are moved to Inactive Widgets, and the front page, menus and Customizer settings are replaced.', 'radiushotel-core' ),
			];

			// Only pass files that exist, so OCDI never tries to read a missing one.
			foreach ( $files as $key => $file ) {
				if ( file_exists( $file ) ) {
					$item[ $key ] = $file;
				}
			}

			$config[] = $item;
		}

		return $config;
	}

	/**
	 * Plugins OCDI offers to install before the import.
	 *
	 * @param array $plugins Plugins from other sources.
	 *
	 * @return array
	 */
	public function register_plugins( $plugins ) {
		$theme_plugins = [
			[
				'name'     => 'Elementor',
				'slug'     => 'elementor',
				'required' => true,
			],
			[
				'name'     => 'Fluent Forms',
				'slug'     => 'fluentform',
				'required' => false,
			],
			[
				'name'     => 'Breadcrumb NavXT',
				'slug'     => 'breadcrumb-navxt',
				'required' => false,
			],
		];

		return array_merge( (array) $plugins, $theme_plugins );
	}

	/**
	 * Put the importer under Appearance with a theme title.
	 *
	 * @param array $setup OCDI page setup.
	 *
	 * @return array
	 */
	public function page_setup( $setup ) {
		$setup['parent_slug'] = 'themes.php';
		$setup['page_title']  = __( 'RadiusHotel Demo Import', 'radiushotel-core' );
		$setup['menu_title']  = __( 'Import Demo Data', 'radiushotel-core' );
		$setup['capability']  = 'import';
		$setup['menu_slug']   = self::PAGE_SLUG;

		return $setup;
	}

	/**
	 * Before the content import.
	 *
	 * @param array $selected_import Selected demo.
	 *
	 * @return void
	 */
	public function before_content_import( $selected_import ) {
		// Demo content has SVG and JSON files (icons, Lottie). Allow them for the
		// import only; after_import() puts the old value back.
		if ( false === get_option( self::UPLOAD_OPTION, false ) ) {
			update_option( self::UPLOAD_OPTION, (string) get_option( 'elementor_unfiltered_files_upload', '' ), false );
		}
		update_option( 'elementor_unfiltered_files_upload', '1' );

		// The demo brings its own Elementor kit (global colors and fonts).
		$this->delete_default_elementor_kit();
	}

	/**
	 * Before the widget import: move the current widgets to "Inactive Widgets"
	 * so the demo widgets are not added on top of them.
	 *
	 * @return void
	 */
	public function before_widgets_import() {
		$sidebars = wp_get_sidebars_widgets();
		$inactive = isset( $sidebars['wp_inactive_widgets'] ) && is_array( $sidebars['wp_inactive_widgets'] ) ? $sidebars['wp_inactive_widgets'] : [];

		foreach ( $sidebars as $sidebar_id => $widgets ) {
			if ( 'wp_inactive_widgets' === $sidebar_id || 'array_version' === $sidebar_id || ! is_array( $widgets ) ) {
				continue;
			}
			$inactive                = array_merge( $inactive, $widgets );
			$sidebars[ $sidebar_id ] = [];
		}

		$sidebars['wp_inactive_widgets'] = $inactive;
		wp_set_sidebars_widgets( $sidebars );
	}

	/**
	 * After everything is imported.
	 *
	 * @param array $selected_import Selected demo.
	 *
	 * @return void
	 */
	public function after_import( $selected_import ) {
		$demo_id = $selected_import['import_file_id'] ?? 'demo1';

		$this->assign_menus();
		$this->import_custom_css();
		$this->assign_front_page( $demo_id );
		$this->set_permalinks();
		$this->remove_sample_content();
		$this->set_elementor_active_kit();
		$this->replace_demo_urls();
		$this->restore_elementor_upload_setting();

		do_action( 'radiushotel_core_after_demo_import', $demo_id, $selected_import );

		// Post type slugs come from the imported Customizer options, so the
		// rules are flushed again on the next request, after they load.
		flush_rewrite_rules();
		update_option( self::FLUSH_OPTION, 1, false );
	}

	/**
	 * Flush once on the request after an import.
	 *
	 * @return void
	 */
	public function maybe_flush_rewrite_rules() {
		if ( get_option( self::FLUSH_OPTION ) ) {
			delete_option( self::FLUSH_OPTION );
			flush_rewrite_rules();
		}
	}

	/**
	 * Point the theme menu locations at the imported menus. Old menu ids saved
	 * in the Customizer file do not exist on this site.
	 *
	 * @return void
	 */
	private function assign_menus() {
		$map = apply_filters(
			'radiushotel_core_demo_menus',
			[
				'primary' => [ 'Primary Menu', 'Main Menu', 'Primary', 'Menu 1' ],
				'topbar'  => [ 'Topbar Menu', 'Top Bar Menu', 'Topbar' ],
			]
		);

		$locations = [];
		foreach ( $map as $location => $names ) {
			foreach ( (array) $names as $name ) {
				$menu = get_term_by( 'name', $name, 'nav_menu' );
				if ( $menu ) {
					$locations[ $location ] = (int) $menu->term_id;
					break;
				}
			}
		}

		// A demo with a single menu: use it as the primary menu.
		if ( empty( $locations['primary'] ) ) {
			$menus = wp_get_nav_menus();
			if ( 1 === count( $menus ) ) {
				$locations['primary'] = (int) $menus[0]->term_id;
			}
		}

		if ( $locations ) {
			set_theme_mod( 'nav_menu_locations', array_merge( (array) get_theme_mod( 'nav_menu_locations', [] ), $locations ) );
		}
	}

	/**
	 * Additional CSS saved in customizer.dat. OCDI imports theme mods only.
	 *
	 * @return void
	 */
	private function import_custom_css() {
		$file = self::sample_data_dir() . 'customizer.dat';
		if ( ! file_exists( $file ) ) {
			return;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local bundled file.
		$data = unserialize( (string) file_get_contents( $file ), [ 'allowed_classes' => false ] ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize
		if ( is_array( $data ) && ! empty( $data['wp_css'] ) && is_string( $data['wp_css'] ) ) {
			wp_update_custom_css_post( $data['wp_css'] );
		}
	}

	/**
	 * Front page and posts page.
	 *
	 * @param string $demo_id Selected demo id.
	 *
	 * @return void
	 */
	private function assign_front_page( $demo_id ) {
		$demos      = $this->get_demos();
		$candidates = $demos[ $demo_id ]['front_page'] ?? [ 'home' ];
		$front_page = $this->find_page( (array) $candidates );
		$blog_page  = $this->find_page( [ 'blog', 'news' ] );

		if ( $front_page ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $front_page );
		}
		if ( $blog_page ) {
			update_option( 'page_for_posts', $blog_page );
		}
	}

	/**
	 * Pretty permalinks, only when the site still uses the plain ones.
	 *
	 * @return void
	 */
	private function set_permalinks() {
		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}
	}

	/**
	 * Trash the "Hello world!" post and "Sample Page" that WordPress creates.
	 *
	 * @return void
	 */
	private function remove_sample_content() {
		foreach ( [ 'post' => 'hello-world', 'page' => 'sample-page' ] as $post_type => $slug ) {
			$post = get_page_by_path( $slug, OBJECT, $post_type );
			if ( $post && 'publish' === $post->post_status && $post->post_date === $post->post_modified ) {
				wp_trash_post( $post->ID );
			}
		}
	}

	/**
	 * Delete the empty kit Elementor made on activation, so the imported one is used.
	 *
	 * @return void
	 */
	private function delete_default_elementor_kit() {
		$kit_id = (int) get_option( 'elementor_active_kit' );
		if ( ! $kit_id ) {
			return;
		}

		$kit = get_post( $kit_id );
		if ( $kit && 'elementor_library' === $kit->post_type && 'default-kit' === $kit->post_name ) {
			wp_delete_post( $kit_id, true );
			delete_option( 'elementor_active_kit' );
		}
	}

	/**
	 * Use the imported Elementor kit (the newest "Default Kit").
	 *
	 * @return void
	 */
	private function set_elementor_active_kit() {
		$kits = get_posts(
			[
				'post_type'      => 'elementor_library',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'ID',
				'order'          => 'DESC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- once, after an import.
					[
						'key'   => '_elementor_template_type',
						'value' => 'kit',
					],
				],
			]
		);

		if ( $kits ) {
			update_option( 'elementor_active_kit', (int) $kits[0] );
		}
	}

	/**
	 * Change links to the live demo into links to this site.
	 * Elementor data is JSON, so both the plain and the `\/` escaped form are replaced.
	 * Serialized options are left alone; a plain replace would break them.
	 *
	 * @return void
	 */
	private function replace_demo_urls() {
		global $wpdb;

		$old = trailingslashit( self::DEMO_URL );
		$new = trailingslashit( home_url() );
		if ( $old === $new ) {
			return;
		}

		$pairs = [
			[ $old, $new ],
			[ str_replace( '/', '\/', $old ), str_replace( '/', '\/', $new ) ],
		];

		foreach ( $pairs as $pair ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off bulk replace after an import.
			$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value = REPLACE(meta_value, %s, %s) WHERE meta_key = '_elementor_data'", $pair[0], $pair[1] ) );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off bulk replace after an import.
		$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} SET post_content = REPLACE(post_content, %s, %s)", $old, $new ) );

		wp_cache_flush();
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}

	/**
	 * Put back the Elementor "unfiltered files" setting saved before the import.
	 *
	 * @return void
	 */
	private function restore_elementor_upload_setting() {
		$previous = get_option( self::UPLOAD_OPTION, false );
		if ( false === $previous ) {
			return;
		}

		update_option( 'elementor_unfiltered_files_upload', $previous );
		delete_option( self::UPLOAD_OPTION );
	}

	/**
	 * First published page that matches one of the slugs or titles.
	 *
	 * @param array $candidates Page slugs or titles.
	 *
	 * @return int Page id or 0.
	 */
	private function find_page( array $candidates ) {
		foreach ( $candidates as $candidate ) {
			$page = get_page_by_path( sanitize_title( $candidate ) );
			if ( $page && 'publish' === $page->post_status ) {
				return (int) $page->ID;
			}

			$pages = get_posts(
				[
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'title'          => $candidate,
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				]
			);
			if ( $pages ) {
				return (int) $pages[0];
			}
		}

		return 0;
	}

	/**
	 * Is this the OCDI admin page?
	 *
	 * @return bool
	 */
	private function is_import_page() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		return $screen && false !== strpos( (string) $screen->id, self::PAGE_SLUG );
	}

	/**
	 * Warn on the import page when a plugin the demos are built with is missing.
	 *
	 * @return void
	 */
	public function requirements_notice() {
		if ( ! $this->is_import_page() ) {
			return;
		}

		$missing = [];
		if ( ! did_action( 'elementor/loaded' ) ) {
			$missing[] = 'Elementor';
		}
		if ( ! function_exists( 'RawAddons' ) ) {
			$missing[] = 'Raw Addons';
		}
		if ( ! $this->has_sample_data() ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'RadiusHotel demo files are missing from the radiushotel-core plugin (sample-data folder). Update or reinstall RadiusHotel Core.', 'radiushotel-core' ) . '</p></div>';
		}
		if ( ! $missing ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html(
				sprintf(
					/* translators: %s: plugin names. */
					__( 'Activate %s before importing, or the demo pages will be missing their sections and widgets.', 'radiushotel-core' ),
					implode( ', ', $missing )
				)
			)
		);
	}

	/**
	 * At least the content file is bundled.
	 *
	 * @return bool
	 */
	private function has_sample_data() {
		return file_exists( self::sample_data_dir() . 'contents.xml' );
	}

	/**
	 * "Import Demo" link on the plugins screen.
	 *
	 * @param array $links Action links.
	 *
	 * @return array
	 */
	public function plugin_action_links( $links ) {
		if ( current_user_can( 'import' ) ) {
			array_unshift(
				$links,
				'<a href="' . esc_url( admin_url( 'themes.php?page=' . self::PAGE_SLUG ) ) . '">' . esc_html__( 'Import Demo', 'radiushotel-core' ) . '</a>'
			);
		}

		return $links;
	}

	/**
	 * Light theme styling for the demo grid.
	 *
	 * @return void
	 */
	public function page_style() {
		if ( ! $this->is_import_page() ) {
			return;
		}
		?>
		<style>
			.ocdi__gl-item-container { max-width: 1180px; margin: 0 auto; }
			.ocdi__gl-item { border-radius: 10px; overflow: hidden; }
			.ocdi__gl-item-image-container { aspect-ratio: 4 / 3; }
			.ocdi__gl-item-image-container img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
			.ocdi__gl-item-title { text-align: left; }
		</style>
		<?php
	}
}

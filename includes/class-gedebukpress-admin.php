<?php
/**
 * Admin section - menu, pages, and WordPress dashboard assets.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Admin {

	/**
	 * Unique plugin name.
	 *
	 * @var string
	 */
	private $plugin_name;

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_name Plugin name.
	 * @param string $version     Plugin version.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version      = $version;
	}

	/**
	 * Register the plugin admin menu.
	 * Shows only the plugin name - add submenus as needed.
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'GedebukPress', 'gedebukpress' ),
			__( 'GedebukPress', 'gedebukpress' ),
			'manage_options',
			'gedebukpress',
			array( $this, 'render_dashboard_page' ),
			'dashicons-admin-generic',
			30
		);

		add_submenu_page(
			'gedebukpress',
			__( 'Settings', 'gedebukpress' ),
			__( 'Settings', 'gedebukpress' ),
			'manage_options',
			'gedebukpress-settings',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Remove the duplicate submenu automatically created by WordPress.
	 * Must run after all menus are registered (priority 999).
	 */
	public function remove_duplicate_submenu() {
		remove_submenu_page( 'gedebukpress', 'gedebukpress' );
	}

	/**
	 * Render the main plugin page.
	 */
	public function render_dashboard_page() {
		require_once GEDebukPRESS_PLUGIN_DIR . 'admin/partials/dashboard.php';
	}

	/**
	 * Render the Settings page.
	 */
	public function render_settings_page() {
		require_once GEDebukPRESS_PLUGIN_DIR . 'admin/partials/settings.php';
	}

	/**
	 * Register plugin settings via the Settings API.
	 * No fields yet - add add_settings_field() calls here
	 * as needed by your plugin.
	 */
	public function register_settings() {
		register_setting( 'gedebukpress_settings', 'gedebukpress_settings' );

		add_settings_section(
			'gedebukpress_main_section',
			__( 'General Settings', 'gedebukpress' ),
			array( $this, 'render_main_section_desc' ),
			'gedebukpress-settings'
		);
	}

	/**
	 * Settings section description.
	 */
	public function render_main_section_desc() {
		echo '<p>' . esc_html__( 'Configure the basic behavior of GedebukPress.', 'gedebukpress' ) . '</p>';
	}

	/**
	 * Check whether the current page belongs to the plugin.
	 *
	 * @return bool
	 */
	private function is_plugin_page() {
		$screen = get_current_screen();
		return $screen && strpos( $screen->id, 'gedebukpress' ) !== false;
	}

	/**
	 * Load admin CSS only on plugin pages.
	 *
	 * @param string $hook_suffix Admin page hook suffix.
	 */
	public function enqueue_styles( $hook_suffix ) {
		if ( ! $this->is_plugin_page() ) {
			return;
		}

		$css_file = GEDebukPRESS_PLUGIN_DIR . 'admin/css/gedebukpress-admin.css';
		if ( file_exists( $css_file ) ) {
			wp_enqueue_style(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'admin/css/gedebukpress-admin.css',
				array(),
				$this->version,
				'all'
			);
		}
	}

	/**
	 * Load admin JS only on plugin pages.
	 * Sends ajaxUrl and nonce to JavaScript via wp_localize_script.
	 *
	 * @param string $hook_suffix Admin page hook suffix.
	 */
	public function enqueue_scripts( $hook_suffix ) {
		if ( ! $this->is_plugin_page() ) {
			return;
		}

		$js_file = GEDebukPRESS_PLUGIN_DIR . 'admin/js/gedebukpress-admin.js';
		if ( file_exists( $js_file ) ) {
			wp_enqueue_script(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'admin/js/gedebukpress-admin.js',
				array( 'jquery' ),
				$this->version,
				true
			);

			// Send data to JavaScript (ajax_url, nonce)
			wp_localize_script(
				$this->plugin_name,
				'gedebukpressAdmin',
				array(
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'nonce'   => wp_create_nonce( 'gedebukpress_admin_nonce' ),
					'strings' => array(
						'loading' => __( 'Loading...', 'gedebukpress' ),
						'error'   => __( 'An error occurred. Please try again.', 'gedebukpress' ),
					),
				)
			);
		}
	}
}

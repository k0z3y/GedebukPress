<?php
/**
 * Main GedebukPress class - central coordination for the whole plugin.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress {

	/**
	 * Loader instance that manages hooks.
	 *
	 * @var GedebukPress_Loader
	 */
	protected $loader;

	/**
	 * Unique plugin name (slug).
	 *
	 * @var string
	 */
	protected $plugin_name = 'gedebukpress';

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	protected $version;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->version = GEDebukPRESS_VERSION;
		$this->loader  = new GedebukPress_Loader();
	}

	/**
	 * Run the plugin: register all hooks.
	 */
	public function run() {
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_ajax_hooks();

		$this->loader->run();
	}

	/**
	 * Set up plugin internationalization.
	 */
	private function set_locale() {
		$i18n = new GedebukPress_I18n( $this->get_plugin_name(), $this->version );
		$this->loader->add_action( 'plugins_loaded', $i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register hooks for the admin section.
	 */
	private function define_admin_hooks() {
		$plugin_admin = new GedebukPress_Admin( $this->get_plugin_name(), $this->version );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'remove_duplicate_submenu', 999 );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
	}

	/**
	 * Register hooks for the frontend (public) section.
	 */
	private function define_public_hooks() {
		$plugin_public = new GedebukPress_Public( $this->get_plugin_name(), $this->version );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
	}

	/**
	 * Register hooks for all AJAX endpoints.
	 * Add new endpoints here as needed by your plugin.
	 */
	private function define_ajax_hooks() {
		$plugin_ajax = new GedebukPress_Ajax( $this->get_plugin_name(), $this->version );

		// Example AJAX endpoint registration:
		// $this->loader->add_action( 'wp_ajax_gedebukpress_example', $plugin_ajax, 'handle_example' );
		// $this->loader->add_action( 'wp_ajax_nopriv_gedebukpress_example', $plugin_ajax, 'handle_example' );
	}

	/**
	 * Get the plugin name.
	 *
	 * @return string
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * Get the plugin version.
	 *
	 * @return string
	 */
	public function get_version() {
		return $this->version;
	}

	/**
	 * Get the loader instance.
	 *
	 * @return GedebukPress_Loader
	 */
	public function get_loader() {
		return $this->loader;
	}
}

<?php
/**
 * Class utama GedebukPress - pusat koordinasi seluruh plugin.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress {

	/**
	 * Instance loader yang mengelola hook.
	 *
	 * @var GedebukPress_Loader
	 */
	protected $loader;

	/**
	 * Nama unik plugin (slug).
	 *
	 * @var string
	 */
	protected $plugin_name = 'gedebukpress';

	/**
	 * Versi plugin.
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
	 * Menjalankan plugin: mendaftarkan semua hook.
	 */
	public function run() {
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_ajax_hooks();

		$this->loader->run();
	}

	/**
	 * Mengatur internationalization plugin.
	 */
	private function set_locale() {
		$i18n = new GedebukPress_I18n( $this->get_plugin_name(), $this->version );
		$this->loader->add_action( 'plugins_loaded', $i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Mendaftarkan hook untuk bagian admin.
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
	 * Mendaftarkan hook untuk bagian frontend (public).
	 */
	private function define_public_hooks() {
		$plugin_public = new GedebukPress_Public( $this->get_plugin_name(), $this->version );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
	}

	/**
	 * Mendaftarkan hook untuk semua endpoint AJAX.
	 * Tambahkan endpoint baru di sini sesuai kebutuhan plugin Anda.
	 */
	private function define_ajax_hooks() {
		$plugin_ajax = new GedebukPress_Ajax( $this->get_plugin_name(), $this->version );

		// Contoh pendaftaran endpoint AJAX:
		// $this->loader->add_action( 'wp_ajax_gedebukpress_example', $plugin_ajax, 'handle_example' );
		// $this->loader->add_action( 'wp_ajax_nopriv_gedebukpress_example', $plugin_ajax, 'handle_example' );
	}

	/**
	 * Mengambil nama plugin.
	 *
	 * @return string
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * Mengambil versi plugin.
	 *
	 * @return string
	 */
	public function get_version() {
		return $this->version;
	}

	/**
	 * Mengambil instance loader.
	 *
	 * @return GedebukPress_Loader
	 */
	public function get_loader() {
		return $this->loader;
	}
}

<?php
/**
 * Bagian admin - menu, halaman, dan assets dashboard WordPress.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Admin {

	/**
	 * Nama unik plugin.
	 *
	 * @var string
	 */
	private $plugin_name;

	/**
	 * Versi plugin.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_name Nama plugin.
	 * @param string $version Versi plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version      = $version;
	}

	/**
	 * Mendaftarkan menu admin plugin.
	 * Hanya menampilkan nama plugin - tambah submenu sesuai kebutuhan.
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
	 * Menghapus submenu duplikat yang otomatis dibuat WordPress.
	 * Harus dijalankan setelah semua menu terdaftar (prioritas 999).
	 */
	public function remove_duplicate_submenu() {
		remove_submenu_page( 'gedebukpress', 'gedebukpress' );
	}

	/**
	 * Render halaman utama plugin.
	 */
	public function render_dashboard_page() {
		require_once GEDebukPRESS_PLUGIN_DIR . 'admin/partials/dashboard.php';
	}

	/**
	 * Render halaman Settings.
	 */
	public function render_settings_page() {
		require_once GEDebukPRESS_PLUGIN_DIR . 'admin/partials/settings.php';
	}

	/**
	 * Mendaftarkan setting plugin via Settings API.
	 * Belum ada field - tambahkan add_settings_field() di sini
	 * sesuai kebutuhan plugin Anda.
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
	 * Deskripsi section pengaturan.
	 */
	public function render_main_section_desc() {
		echo '<p>' . esc_html__( 'Configure the basic behavior of GedebukPress.', 'gedebukpress' ) . '</p>';
	}

	/**
	 * Memeriksa apakah halaman saat ini milik plugin.
	 *
	 * @return bool
	 */
	private function is_plugin_page() {
		$screen = get_current_screen();
		return $screen && strpos( $screen->id, 'gedebukpress' ) !== false;
	}

	/**
	 * Memuat CSS admin hanya di halaman plugin.
	 *
	 * @param string $hook_suffix Suffix halaman admin.
	 */
	public function enqueue_styles( $hook_suffix ) {
		if ( ! $this->is_plugin_page() ) {
			return;
		}

		$css_file = GEDebukPRESS_PLUGIN_DIR . 'admin/assets/css/gedebukpress-admin.css';
		if ( file_exists( $css_file ) ) {
			wp_enqueue_style(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'admin/assets/css/gedebukpress-admin.css',
				array(),
				$this->version,
				'all'
			);
		}
	}

	/**
	 * Memuat JS admin hanya di halaman plugin.
	 * Mengirim ajaxUrl dan nonce ke JavaScript via wp_localize_script.
	 *
	 * @param string $hook_suffix Suffix halaman admin.
	 */
	public function enqueue_scripts( $hook_suffix ) {
		if ( ! $this->is_plugin_page() ) {
			return;
		}

		$js_file = GEDebukPRESS_PLUGIN_DIR . 'admin/assets/js/gedebukpress-admin.js';
		if ( file_exists( $js_file ) ) {
			wp_enqueue_script(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'admin/assets/js/gedebukpress-admin.js',
				array( 'jquery' ),
				$this->version,
				true
			);

			// Mengirim data ke JavaScript (ajax_url, nonce)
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

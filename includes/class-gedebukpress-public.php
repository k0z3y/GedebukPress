<?php
/**
 * Bagian public - assets frontend.
 * Tambahkan shortcode, widget, atau hook frontend di sini.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Public {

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
	 * Mendaftarkan stylesheet frontend.
	 */
	public function enqueue_styles() {
		$css_file = GEDebukPRESS_PLUGIN_DIR . 'public/assets/css/gedebukpress-public.css';
		if ( file_exists( $css_file ) ) {
			wp_enqueue_style(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'public/assets/css/gedebukpress-public.css',
				array(),
				$this->version,
				'all'
			);
		}
	}

	/**
	 * Mendaftarkan script frontend.
	 */
	public function enqueue_scripts() {
		$js_file = GEDebukPRESS_PLUGIN_DIR . 'public/assets/js/gedebukpress-public.js';
		if ( file_exists( $js_file ) ) {
			wp_enqueue_script(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'public/assets/js/gedebukpress-public.js',
				array(),
				$this->version,
				true
			);
		}
	}
}

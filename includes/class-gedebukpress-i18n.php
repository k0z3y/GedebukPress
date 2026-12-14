<?php
/**
 * Internationalization - menangani file terjemahan plugin.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_I18n {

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
	 * Memuat text domain plugin untuk terjemahan.
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			$this->plugin_name,
			false,
			dirname( GEDebukPRESS_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}

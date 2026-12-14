<?php
/**
 * Internationalization - handles plugin translation files.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_I18n {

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
	 * Load the plugin text domain for translations.
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			$this->plugin_name,
			false,
			dirname( GEDebukPRESS_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}

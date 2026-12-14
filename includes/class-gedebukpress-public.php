<?php
/**
 * Public section - frontend assets.
 * Add shortcodes, widgets, or frontend hooks here.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Public {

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
	 * Register frontend stylesheet.
	 */
	public function enqueue_styles() {
		$css_file = GEDebukPRESS_PLUGIN_DIR . 'public/css/gedebukpress-public.css';
		if ( file_exists( $css_file ) ) {
			wp_enqueue_style(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'public/css/gedebukpress-public.css',
				array(),
				$this->version,
				'all'
			);
		}
	}

	/**
	 * Register frontend script.
	 */
	public function enqueue_scripts() {
		$js_file = GEDebukPRESS_PLUGIN_DIR . 'public/js/gedebukpress-public.js';
		if ( file_exists( $js_file ) ) {
			wp_enqueue_script(
				$this->plugin_name,
				GEDebukPRESS_PLUGIN_URL . 'public/js/gedebukpress-public.js',
				array(),
				$this->version,
				true
			);
		}
	}
}

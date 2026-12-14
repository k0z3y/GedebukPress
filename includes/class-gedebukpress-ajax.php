<?php
/**
 * AJAX handler - all plugin data endpoints.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Ajax {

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
	 * Verify nonce and admin capability.
	 * Stops with wp_send_json_error on failure.
	 * Use this method at the start of every admin AJAX endpoint.
	 *
	 * @return void
	 */
	private function verify_request() {
		check_ajax_referer( 'gedebukpress_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'gedebukpress' ) ), 403 );
		}
	}

	/**
	 * Example AJAX endpoint - delete or replace with your own endpoints.
	 *
	 * To enable it, register the hook inside define_ajax_hooks()
	 * in class-gedebukpress.php, then call it from JavaScript
	 * with action 'gedebukpress_example'.
	 */
	public function handle_example() {
		$this->verify_request();

		// Process your data here, then send a JSON response
		wp_send_json_success(
			array(
				'message' => __( 'AJAX endpoint is working.', 'gedebukpress' ),
			)
		);
	}
}

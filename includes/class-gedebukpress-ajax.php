<?php
/**
 * Handler AJAX - semua endpoint data plugin.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Ajax {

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
	 * Memeriksa nonce dan hak akses admin.
	 * Berhenti dengan wp_send_json_error jika gagal.
	 * Gunakan method ini di awal setiap endpoint AJAX admin.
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
	 * Contoh endpoint AJAX - hapus atau ganti dengan endpoint Anda sendiri.
	 *
	 * Untuk mengaktifkannya, daftarkan hook di dalam define_ajax_hooks()
	 * pada class-gedebukpress.php, lalu panggil dari JavaScript
	 * dengan action 'gedebukpress_example'.
	 */
	public function handle_example() {
		$this->verify_request();

		// Proses data di sini, lalu kirim response JSON
		wp_send_json_success(
			array(
				'message' => __( 'AJAX endpoint is working.', 'gedebukpress' ),
			)
		);
	}
}

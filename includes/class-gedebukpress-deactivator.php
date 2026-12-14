<?php
/**
 * Handles plugin deactivation.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Deactivator {

	/**
	 * Menjalankan proses deaktivasi plugin.
	 * Data plugin TIDAK dihapus di sini - gunakan uninstall.php untuk itu.
	 */
	public static function deactivate() {
		// Flush rewrite rules jika plugin menggunakan custom post type/taxonomy
		flush_rewrite_rules();
	}
}

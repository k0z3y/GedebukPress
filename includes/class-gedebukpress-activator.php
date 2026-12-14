<?php
/**
 * Handles plugin activation.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Activator {

	/**
	 * Menjalankan proses aktivasi plugin.
	 */
	public static function activate() {
		// Membuat custom table database jika diperlukan
		GedebukPress_Database::create_tables();

		// Menyimpan versi plugin
		update_option( 'gedebukpress_version', GEDebukPRESS_VERSION );

		// Menyimpan pengaturan default jika belum ada
		if ( false === get_option( 'gedebukpress_settings' ) ) {
			add_option( 'gedebukpress_settings', array() );
		}

		// Flush rewrite rules jika plugin menggunakan custom post type/taxonomy
		flush_rewrite_rules();
	}
}

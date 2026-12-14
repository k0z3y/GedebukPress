<?php
/**
 * Database helper - mengelola custom table plugin.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Database {

	/**
	 * Membuat semua custom table plugin.
	 * Dipanggil saat aktivasi plugin.
	 *
	 * Contoh pembuatan table - sesuaikan dengan kebutuhan plugin Anda:
	 *
	 * global $wpdb;
	 * $charset_collate = $wpdb->get_charset_collate();
	 * $table_name = $wpdb->prefix . 'gedebukpress_items';
	 *
	 * $sql = "CREATE TABLE {$table_name} (
	 *     id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	 *     name varchar(255) NOT NULL,
	 *     created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
	 *     PRIMARY KEY (id)
	 * ) {$charset_collate};";
	 *
	 * require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	 * dbDelta( $sql );
	 */
	public static function create_tables() {
		// Belum ada custom table. Tambahkan di sini jika diperlukan.
	}

	/**
	 * Mengambil nama lengkap sebuah table plugin (dengan prefix).
	 *
	 * @param string $table_name Nama table tanpa prefix.
	 * @return string
	 */
	public static function get_table_name( $table_name ) {
		global $wpdb;
		return $wpdb->prefix . $table_name;
	}
}

<?php
/**
 * Database helper - manages plugin custom tables.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Database {

	/**
	 * Create all plugin custom tables.
	 * Called on plugin activation.
	 *
	 * Example table creation - adjust to your plugin needs:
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
		// No custom tables yet. Add them here if needed.
	}

	/**
	 * Get the full name of a plugin table (with prefix).
	 *
	 * @param string $table_name Table name without prefix.
	 * @return string
	 */
	public static function get_table_name( $table_name ) {
		global $wpdb;
		return $wpdb->prefix . $table_name;
	}
}

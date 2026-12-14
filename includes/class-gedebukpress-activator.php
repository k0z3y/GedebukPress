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
	 * Run the plugin activation process.
	 */
	public static function activate() {
		// Create custom database tables if needed
		GedebukPress_Database::create_tables();

		// Store the plugin version
		update_option( 'gedebukpress_version', GEDebukPRESS_VERSION );

		// Store default settings if none exist
		if ( false === get_option( 'gedebukpress_settings' ) ) {
			add_option( 'gedebukpress_settings', array() );
		}

		// Flush rewrite rules if the plugin uses custom post types/taxonomies
		flush_rewrite_rules();
	}
}

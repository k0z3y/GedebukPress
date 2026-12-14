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
	 * Run the plugin deactivation process.
	 * Plugin data is NOT deleted here - use uninstall.php for that.
	 */
	public static function deactivate() {
		// Flush rewrite rules if the plugin uses custom post types/taxonomies
		flush_rewrite_rules();
	}
}

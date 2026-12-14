<?php
/**
 * Uninstall file - runs when the plugin is deleted from WordPress.
 *
 * @package GedebukPress
 */

// Exit if not a legitimate uninstall process
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Delete all plugin options
delete_option( 'gedebukpress_settings' );
delete_option( 'gedebukpress_version' );

// Example custom table removal - adjust to your plugin tables:
// $wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}gedebukpress_items" );

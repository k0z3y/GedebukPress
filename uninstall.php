<?php
/**
 * File uninstall - dijalankan saat plugin dihapus dari WordPress.
 *
 * @package GedebukPress
 */

// Exit jika bukan proses uninstall yang sah
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Menghapus semua option plugin
delete_option( 'gedebukpress_settings' );
delete_option( 'gedebukpress_version' );

// Contoh menghapus custom table - sesuaikan dengan table plugin Anda:
// $wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}gedebukpress_items" );

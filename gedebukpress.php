<?php
/**
 * Plugin Name:       GedebukPress
 * Plugin URI:        https://example.com/gedebukpress
 * Description:       A complete, clean, and beginner-friendly boilerplate for building WordPress plugins. Includes admin menu, dashboard, AJAX, and database helper.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            GedebukPress
 * Author URI:        https://example.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gedebukpress
 * Domain Path:       /languages
 */

// Exit jika file diakses langsung dari browser
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Konstanta utama plugin
define( 'GEDebukPRESS_VERSION', '1.0.0' );
define( 'GEDebukPRESS_PLUGIN_FILE', __FILE__ );
define( 'GEDebukPRESS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GEDebukPRESS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'GEDebukPRESS_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Memuat semua class yang dibutuhkan
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-loader.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-i18n.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-database.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-admin.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-public.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-ajax.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-activator.php';
require_once GEDebukPRESS_PLUGIN_DIR . 'includes/class-gedebukpress-deactivator.php';

// Mendaftarkan hook aktivasi dan deaktivasi
register_activation_hook( __FILE__, array( 'GedebukPress_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'GedebukPress_Deactivator', 'deactivate' ) );

/**
 * Menjalankan plugin.
 */
function run_gedebukpress() {
	$plugin = new GedebukPress();
	$plugin->run();
}
run_gedebukpress();

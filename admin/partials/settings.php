<?php
/**
 * Admin Settings page template.
 * Empty page - fill with your plugin settings form.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap gedebukpress-wrap">
	<h1><?php esc_html_e( 'GedebukPress Settings', 'gedebukpress' ); ?></h1>

	<div class="gedebukpress-placeholder">
		<p><?php esc_html_e( 'Your settings form goes here. Use the WordPress Settings API - see register_settings() in class-gedebukpress-admin.php.', 'gedebukpress' ); ?></p>
	</div>
</div>

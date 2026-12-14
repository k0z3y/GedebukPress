<?php
/**
 * Admin Dashboard page template.
 * Empty page - fill with your plugin features.
 * Contains HTML only - all JS lives in admin/js/gedebukpress-admin.js
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap gedebukpress-wrap">
	<h1><?php esc_html_e( 'GedebukPress Dashboard', 'gedebukpress' ); ?></h1>

	<div class="gedebukpress-placeholder">
		<p><?php esc_html_e( 'Your dashboard content goes here. Build whatever you need - statistics, charts, summaries, or anything else.', 'gedebukpress' ); ?></p>
	</div>
</div>

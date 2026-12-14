/**
 * GedebukPress admin script.
 * Ready-to-use AJAX framework.
 *
 * Configuration data (ajaxUrl, nonce) is sent via wp_localize_script
 * as the global object `gedebukpressAdmin`.
 */
jQuery(document).ready(function ($) {
	'use strict';

	// Make sure the configuration object exists
	if (typeof gedebukpressAdmin === 'undefined') {
		return;
	}

	/**
	 * Example AJAX endpoint call.
	 * Replace 'gedebukpress_example' with your own endpoint action,
	 * and register its hook in class-gedebukpress.php -> define_ajax_hooks().
	 *
	 * $.post(gedebukpressAdmin.ajaxUrl, {
	 * 	action: 'gedebukpress_example',
	 * 	nonce: gedebukpressAdmin.nonce
	 * }, function (response) {
	 * 	if (response.success) {
	 * 		console.log(response.data.message);
	 * 	}
	 * });
	 */
});

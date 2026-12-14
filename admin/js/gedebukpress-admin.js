/**
 * Script admin GedebukPress.
 * Kerangka AJAX siap pakai.
 *
 * Data konfigurasi (ajaxUrl, nonce) dikirim via wp_localize_script
 * sebagai objek global `gedebukpressAdmin`.
 */
jQuery(document).ready(function ($) {
	'use strict';

	// Pastikan objek konfigurasi tersedia
	if (typeof gedebukpressAdmin === 'undefined') {
		return;
	}

	/**
	 * Contoh pemanggilan endpoint AJAX.
	 * Ganti 'gedebukpress_example' dengan action endpoint Anda sendiri,
	 * dan daftarkan hook-nya di class-gedebukpress.php -> define_ajax_hooks().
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

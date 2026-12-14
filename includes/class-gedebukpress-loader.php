<?php
/**
 * Loader - mengelola semua action dan filter plugin.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Loader {

	/**
	 * Daftar action yang akan didaftarkan ke WordPress.
	 *
	 * @var array
	 */
	protected $actions = array();

	/**
	 * Daftar filter yang akan didaftarkan ke WordPress.
	 *
	 * @var array
	 */
	protected $filters = array();

	/**
	 * Menambahkan action baru.
	 *
	 * @param string $hook Nama hook WordPress.
	 * @param object $component Instance class yang memiliki method.
	 * @param string $callback Nama method yang dipanggil.
	 * @param int    $priority Prioritas hook (default 10).
	 * @param int    $accepted_args Jumlah argumen yang diterima.
	 */
	public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Menambahkan filter baru.
	 *
	 * @param string $hook Nama hook WordPress.
	 * @param object $component Instance class yang memiliki method.
	 * @param string $callback Nama method yang dipanggil.
	 * @param int    $priority Prioritas hook (default 10).
	 * @param int    $accepted_args Jumlah argumen yang diterima.
	 */
	public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Menyimpan detail hook ke dalam array.
	 */
	private function add( $hooks, $hook, $component, $callback, $priority, $accepted_args ) {
		$hooks[] = array(
			'hook'          => $hook,
			'component'     => $component,
			'callback'      => $callback,
			'priority'      => $priority,
			'accepted_args' => $accepted_args,
		);
		return $hooks;
	}

	/**
	 * Mendaftarkan semua action dan filter ke WordPress.
	 */
	public function run() {
		foreach ( $this->filters as $hook ) {
			add_filter( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
		}

		foreach ( $this->actions as $hook ) {
			add_action( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
		}
	}
}

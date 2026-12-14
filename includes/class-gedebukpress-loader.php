<?php
/**
 * Loader - manages all plugin actions and filters.
 *
 * @package GedebukPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GedebukPress_Loader {

	/**
	 * List of actions to be registered with WordPress.
	 *
	 * @var array
	 */
	protected $actions = array();

	/**
	 * List of filters to be registered with WordPress.
	 *
	 * @var array
	 */
	protected $filters = array();

	/**
	 * Add a new action.
	 *
	 * @param string $hook          WordPress hook name.
	 * @param object $component     Instance of the class holding the method.
	 * @param string $callback      Name of the method to call.
	 * @param int    $priority      Hook priority (default 10).
	 * @param int    $accepted_args Number of accepted arguments.
	 */
	public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Add a new filter.
	 *
	 * @param string $hook          WordPress hook name.
	 * @param object $component     Instance of the class holding the method.
	 * @param string $callback      Name of the method to call.
	 * @param int    $priority      Hook priority (default 10).
	 * @param int    $accepted_args Number of accepted arguments.
	 */
	public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Store hook details in the array.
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
	 * Register all actions and filters with WordPress.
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

<?php
/**
 * Plugin bootstrap: wires up each responsibility class.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin class. Holds no logic of its own; it loads and registers
 * the single-responsibility classes in /includes.
 */
final class Seaward_Plugin {

	/**
	 * Shared instance.
	 *
	 * @var Seaward_Plugin|null
	 */
	private static ?Seaward_Plugin $instance = null;

	/**
	 * Get the shared instance.
	 */
	public static function instance(): Seaward_Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register hooks.
	 */
	public function boot(): void {
		add_action( 'init', array( $this, 'load_textdomain' ) );

		/*
		 * Milestone 2 (Lyle): require and register the data model here, e.g.
		 *   require_once SEAWARD_CORE_DIR . 'includes/class-seaward-post-types.php';
		 *   ( new Seaward_Post_Types() )->register();
		 */
	}

	/**
	 * Load translations.
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain( 'seaward', false, dirname( plugin_basename( SEAWARD_CORE_FILE ) ) . '/languages' );
	}
}

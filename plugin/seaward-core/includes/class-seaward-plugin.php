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

		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-property.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-taxonomies.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-content-types.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-images.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-bindings.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-listings-query.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-transfer-duty.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-viewing-slots.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-enquiries.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-listings-feed.php';
		require_once SEAWARD_CORE_DIR . 'includes/class-seaward-blocks.php';

		( new Seaward_Property() )->register();
		( new Seaward_Taxonomies() )->register();
		( new Seaward_Content_Types() )->register();
		( new Seaward_Images() )->register();
		( new Seaward_Bindings() )->register();
		( new Seaward_Enquiries() )->register();
		( new Seaward_Listings_Feed() )->register();
		( new Seaward_Blocks() )->register();
	}

	/**
	 * On activation, drop cached rewrite rules so new post type URLs work.
	 * They are rebuilt on the next request, after init has registered everything.
	 */
	public static function activate(): void {
		delete_option( 'rewrite_rules' );
	}

	/**
	 * Load translations.
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain( 'seaward', false, dirname( plugin_basename( SEAWARD_CORE_FILE ) ) . '/languages' );
	}
}

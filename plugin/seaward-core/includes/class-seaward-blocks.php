<?php
/**
 * Registers the plugin's blocks from build/blocks (run `npm run build` first).
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * One register_block_type() per built block folder.
 */
final class Seaward_Blocks {

	/**
	 * Hook into WordPress.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_blocks' ) );
	}

	/**
	 * Register every block that has been built.
	 */
	public function register_blocks(): void {
		$folders = glob( SEAWARD_CORE_DIR . 'build/blocks/*', GLOB_ONLYDIR );
		if ( ! $folders ) {
			if ( 'local' === wp_get_environment_type() ) {
				// Visible to developers only: the blocks are missing until the JS is built.
				error_log( 'Seaward: no built blocks found. Run `npm install && npm run build` in plugin/seaward-core.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			}
			return;
		}
		foreach ( $folders as $folder ) {
			register_block_type( $folder );
		}
	}
}

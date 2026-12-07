<?php
/**
 * Plugin Name:       Seaward Core
 * Plugin URI:        https://github.com/LyleEsau/seaward-properties
 * Description:       Property, agent and neighbourhood data, REST routes and blocks for Seaward Properties.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.2
 * Author:            Lyle Esau
 * Author URI:        https://github.com/LyleEsau
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       seaward
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

define( 'SEAWARD_CORE_VERSION', '0.1.0' );
define( 'SEAWARD_CORE_FILE', __FILE__ );
define( 'SEAWARD_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'SEAWARD_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once SEAWARD_CORE_DIR . 'includes/class-seaward-plugin.php';

register_activation_hook( __FILE__, array( 'Seaward_Plugin', 'activate' ) );

Seaward_Plugin::instance()->boot();

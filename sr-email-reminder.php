<?php
/**
 * Plugin Name:       SR Email Reminder
 * Plugin URI:        https://shohelranaweb.com
 * Description:       Automatically sends a payment reminder email for pending WooCommerce orders with a secure payment link.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Shohel Rana
 * Author URI:        https://shohelranaweb.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sr-email-reminder
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/

define( 'SREM_VERSION', '1.0.0' );
define( 'SREM_PLUGIN_FILE', __FILE__ );
define( 'SREM_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'SREM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SREM_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/*
|--------------------------------------------------------------------------
| Load Plugin Files
|--------------------------------------------------------------------------
*/

require_once SREM_PLUGIN_PATH . 'settings-page.php';
require_once SREM_PLUGIN_PATH . 'functions.php';
require_once SREM_PLUGIN_PATH . 'email-template.php';
require_once SREM_PLUGIN_PATH . 'hooks.php';

/*
|--------------------------------------------------------------------------
| Plugin Activation
|--------------------------------------------------------------------------
*/

register_activation_hook( __FILE__, 'srem_activate_plugin' );

function srem_activate_plugin() {

	// Reserved for future setup tasks.

}

/*
|--------------------------------------------------------------------------
| Plugin Deactivation
|--------------------------------------------------------------------------
*/

register_deactivation_hook( __FILE__, 'srem_deactivate_plugin' );

function srem_deactivate_plugin() {

	// Reserved for future cleanup tasks.

}




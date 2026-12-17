<?php
/**
 * Plugin Name:       OneDollarLogoMaker – Logo Maker
 * Description:       Find a logo for your site from thousands of professional templates, preview it with your business name, and get it on OneDollarLogoMaker.com from $1.99.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            OneDollarLogoMaker
 * Author URI:        https://onedollarlogomaker.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       onedollarlogomaker-logo-maker
 * Domain Path:       /languages
 *
 * @package OneDollarLogoMaker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ODLM_VERSION', '1.0.0' );
define( 'ODLM_FILE', __FILE__ );
define( 'ODLM_DIR', plugin_dir_path( __FILE__ ) );
define( 'ODLM_URL', plugin_dir_url( __FILE__ ) );

if ( ! defined( 'ODLM_API_BASE' ) ) {
	// The OneDollarLogoMaker public API (read-only). Can be overridden in wp-config.php for testing.
	define( 'ODLM_API_BASE', 'https://api.onedollarlogomaker.com/api/public/v1' );
}

require_once ODLM_DIR . 'includes/categories.php';
require_once ODLM_DIR . 'includes/class-odlm-svg.php';
require_once ODLM_DIR . 'includes/class-odlm-api.php';
require_once ODLM_DIR . 'includes/class-odlm-admin.php';

add_action(
	'plugins_loaded',
	static function () {
		if ( is_admin() ) {
			( new ODLM_Admin( new ODLM_Api( ODLM_API_BASE ) ) )->init();
		}
	}
);

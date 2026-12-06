<?php
/**
 * Plugin Name: Juslintek Suite Hub
 * Plugin URI: https://github.com/juslintek/juslintek-suite-hub
 * Description: Overview and one-click activation for the Juslintek WordPress plugin suite. Manage 32 plugins from a single screen.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: Linas Jusys
 * Author URI: https://github.com/juslintek
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: juslintek-suite-hub
 */

defined('ABSPATH') || exit;

define('JUSLINTEK_HUB_VERSION', '1.0.0');
define('JUSLINTEK_HUB_FILE', __FILE__);
define('JUSLINTEK_HUB_DIR', plugin_dir_path(__FILE__));
define('JUSLINTEK_HUB_URL', plugin_dir_url(__FILE__));

require_once __DIR__ . '/autoload.php';

add_action('admin_menu', [\Juslintek\SuiteHub\Installer::class, 'addPage']);
add_action('admin_post_juslintek_hub_activate', [\Juslintek\SuiteHub\Installer::class, 'handle_activate']);

add_action('plugins_loaded', function () {
    if (defined('WP_CLI') && WP_CLI) {
        \WP_CLI::add_command('juslintek-hub', \Juslintek\SuiteHub\Installer::class);
    }
});

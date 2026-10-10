<?php
/**
 * Plugin Name:       WP Folders
 * Plugin URI:        https://github.com/Andrusi4ka/WP-Folders
 * Description:       Adds virtual folders and subfolders to the WordPress Media Library without changing physical file paths.
 * Version:           8.2.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Relevant AS (Andrii Boiko)
 * Author URI:        https://relevant.no
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-folders
 * Update URI:        https://github.com/Andrusi4ka/WP-Folders
 */

// "Update URI": updates come from this plugin's GitHub releases
// (wp_folders_updates()), never from a wordpress.org plugin of the same folder name.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPF_PLUGIN_FILE', __FILE__ );
define( 'WPF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WPF_REPOSITORY', 'https://github.com/Andrusi4ka/WP-Folders/' );

require_once WPF_PLUGIN_DIR . 'includes/class-wp-folders-plugin.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-i18n.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-settings.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-assets.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-admin-pages.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-ajax-folders.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-ajax-attachments.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-attachment-query.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-attachment-presenter.php';
require_once WPF_PLUGIN_DIR . 'includes/class-wpf-folder-service.php';

/**
 * Updates from the GitHub releases, shown under Plugins like any other update.
 */
function wp_folders_updates() {
	$library = WPF_PLUGIN_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';
	// Only where WordPress looks for updates: the admin and its cron.
	if ( ( ! is_admin() && ! wp_doing_cron() ) || ! file_exists( $library ) ) {
		return;
	}
	require_once $library;

	$checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker( WPF_REPOSITORY, WPF_PLUGIN_FILE, 'wp-folders' );
	// The release's zip, which holds just the plugin (not the repository's dev files).
	$checker->getVcsApi()->enableReleaseAssets( '/wp-folders\.zip($|[?&#])/i' );
}
add_action( 'plugins_loaded', 'wp_folders_updates' );

WP_Folders_Plugin::instance();

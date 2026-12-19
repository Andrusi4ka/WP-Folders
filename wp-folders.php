<?php
/**
 * Plugin Name:       WP Folders
 * Plugin URI:        https://github.com/Andrusi4ka/WP-Folders
 * Description:       Adds virtual folders and subfolders to the WordPress Media Library without changing physical file paths.
 * Version:           8.3.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Relevant AS
 * Author URI:        https://relevant.no/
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

require_once WPF_PLUGIN_DIR . 'beacon/load.php';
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

// Reports to Relevant (beacon/README.md): never on the site's own pages.
Relevant_Beacon_Loader::plugin( 'wp-folders', __FILE__, 'WP Folders', 'upload_files', 'Andrusi4ka/WP-Folders' );

/**
 * Whether this copy is a git working copy (a ".git" folder in it): an update replaces the whole folder and would
 * wipe the work in progress, so such a copy is never offered updates.
 *
 * @return bool
 */
function wp_folders_is_working_copy() {
	return (bool) apply_filters( 'wp_folders_is_working_copy', file_exists( WPF_PLUGIN_DIR . '.git' ) );
}

/**
 * Updates from the GitHub releases, shown under Plugins like any other update. Not for a git working copy.
 * The site reads the release's update.json (.github/update-json.php), a plain file: GitHub's API allows 60 requests
 * an hour from one server, too few for many sites with many plugins on it ("HTTP status code: 403").
 */
function wp_folders_updates() {
	$library = WPF_PLUGIN_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';
	// Only where WordPress looks for updates: the admin and its cron.
	if ( ( ! is_admin() && ! wp_doing_cron() ) || ! file_exists( $library ) || wp_folders_is_working_copy() ) {
		return;
	}
	require_once $library;

	$checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker( WPF_REPOSITORY . 'releases/latest/download/update.json', WPF_PLUGIN_FILE, 'wp-folders' );
	// A file takes no questions: nothing about the site (its versions, its language) goes with the request.
	$checker->addQueryArgFilter( '__return_empty_array' );
}
add_action( 'plugins_loaded', 'wp_folders_updates' );

WP_Folders_Plugin::instance();

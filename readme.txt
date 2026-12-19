=== WP Folders ===
Contributors: andrusi4ka
Tags: media library, folders, media, organize, upload
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 8.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Virtual folders and subfolders for the Media Library. Files stay where WordPress put them, so their URLs never change.

== Description ==

WP Folders adds its own media library under Media, with a folder tree next to the files.

* Folders and subfolders; drag files onto a folder or move a selection.
* Grid and table view, filters by type and month, search, pagination.
* Edit alt text, title, caption and description in the file's details window.
* Sort files by hand in grid view.
* Upload into the open folder, with optional image compression (JPEG, PNG, WebP).
* Optionally open this library from Media > Library instead of the standard one.
* Interface in English or Norwegian, following the site / user language.

Folders are a WordPress taxonomy on attachments: no custom tables, and files are never moved, renamed or copied.

Bundles [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) 5 (MIT).

Reports to Relevant: once a day, and when one of Relevant's plugins is installed, updated, switched on or off or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version and the newer one WordPress offers, how many users of each role have access, and the role (never the name) of the user behind the change; also what the plugin says of itself: its description, author, requirements, latest changes and the pictures of its README. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

== Installation ==

1. Download `wp-folders.zip` from the latest release on https://github.com/Andrusi4ka/WP-Folders/releases.
2. In WordPress go to Plugins > Add New > Upload Plugin and upload the zip, then activate it.
3. Open Media > Media Folders. Settings are under Media > WP Folders (administrators).

Later versions are offered under Plugins like any other update.

== Frequently Asked Questions ==

= What is removed when I delete the plugin? =

The folders and the files' folder assignments, and the plugin's settings. The media files themselves and their URLs are not touched.

= How does image compression work? =

With a quality below 100%, JPEG, PNG and WebP files are recompressed while they are uploaded through WP Folders. The photo is turned upright first (phone photos keep their orientation), and the compressed version is kept only when it is smaller than the original.

= Where do updates come from? =

From this plugin's GitHub releases. The plugin header's "Update URI" stops WordPress from offering a wordpress.org plugin of the same folder name.

== Changelog ==

= 8.3.0 =
* Reports to Relevant: the site tells Relevant AS which version of WP Folders it has and when it is installed, updated, switched on or off or deleted, so Relevant knows where an update is needed, and can update it from afar. No files or folder names are sent; what is sent is listed in the plugin's description. The library works as before.
* Updates: the site reads one small file of the latest release instead of asking GitHub's API, which allows few requests from one server. No more "Could not determine if updates are available" (HTTP status code: 403) where many sites or plugins share a server. This update itself may still meet it once: try again an hour later.

= 8.2.0 =
* Updates from GitHub releases, shown under Plugins like any other update.
* Fixed: image compression had no effect (the compressed copy was written next to the upload and left in the server's temp folder). It now works, keeps the photo's orientation, and keeps the original when compressing would not make it smaller. Lowest quality is 10%.
* Settings can be changed by administrators only (before: anyone who could upload files).
* Fixed: deleting a folder that held a file you may not edit stopped halfway, with the subfolders already moved.
* Fixed: editing a file's title in the details window turned quotes into « » and "&" into "&#038;".
* Fixed: moving files to a folder that no longer exists removed them from their folder.
* The upload panel shows the server's real upload size limit instead of a fixed 512 MB.
* Code cleanup.

= 8.1.2 =
* Last version before GitHub releases.

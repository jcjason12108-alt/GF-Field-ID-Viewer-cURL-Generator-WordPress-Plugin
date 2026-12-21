=== GF Field ID Viewer + cURL Generator ===
Contributors: Jason Cox
Tags: gravity forms, field ids, curl, rest api
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

View Gravity Forms field IDs, generate cURL examples, and display WordPress post and page IDs.

== Description ==

GF Field ID Viewer + cURL Generator adds an admin screen for viewing Gravity Forms field IDs and generating URL-encoded, JSON, and multipart cURL examples for form submissions.

It also shows IDs in the WordPress post, page, media, comment, category, tag, and user lists, and in the front-end toolbar for editors. The ID display takes over after Show Pages ID is deactivated.

To retire YYDevelopment - Show Pages ID, update this plugin to 1.3.0 or later, deactivate Show Pages ID, and confirm that IDs still appear in the Posts and Pages lists and front-end toolbar. Then delete the inactive old plugin from WordPress. No settings or stored data need migration.

== Installation ==

1. Upload the `gf-field-id-viewer` folder to `/wp-content/plugins/`.
2. Activate the plugin in WordPress.
3. Open Tools > GF Field ID Viewer, or Forms > Field ID Viewer when Gravity Forms is active.

== Changelog ==

= 1.3.0 =
* Added post, page, media, comment, term, and user ID display to replace Show Pages ID.
* Added current post/page ID to the editor toolbar and preserved ID body classes.
* Avoided duplicate ID output while Show Pages ID is still active.

= 1.2.9 =
* Updated the bundled Plugin Update Checker library from 5.6 to 5.7.

= 1.2.8 =
* Updated WordPress compatibility metadata to 7.0 and hardened admin output/loading guards.

= 1.2.7 =
* Hardened admin request handling by unslashing the selected form ID before sanitizing it.

= 1.2.6 =
* Added novice-friendly cURL help panels that explain command parts, authentication, and when to use each request format.

= 1.2.5 =
* Improved the field list layout with search, type filtering, compact field rows, and POST key copy buttons.

= 1.2.4 =
* Added Plugin Update Checker for automatic updates from GitHub.
* Enabled branch-only update checks from the `main` branch.
* Added optional GitHub token authentication via `PLUGIN_UPDATE_GITHUB_TOKEN`.
* Updated WordPress compatibility metadata to 6.9.4.
* Replaced credential-like cURL auth examples with a placeholder.
* Added capability validation in the admin page callback.

= 1.2.3 =
* Initial packaged version.

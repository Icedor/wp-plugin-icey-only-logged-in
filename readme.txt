=== Icey - Only logged in ===
 
Contributors: icedor
Tags: authentication, login, protect, development
Requires at least: 5.5
Tested up to: 6.8.3
Requires PHP: 7.0
Stable tag: 1.0.13
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
 
Simple yet powerful plugin to restrict WordPress access. Only logged-in users can view the site or REST API. Includes a magic link for easy access.
 
== Description ==
 
Easily manage site access with automatic redirection of non-logged-in users to the login page, ensuring only authorized access.

Need to grant exceptions? Configure IP whitelisting in the plugin settings.

The built-in magic link feature simplifies login for customers and less tech-savvy users.
 
== Installation ==
 
1. Download via the WordPress repository or upload the plugin folder to `/wp-content/plugins/`.
2. Go to the **Plugins** page and activate the plugin.
 
== Frequently Asked Questions ==

= How do I uninstall the plugin? =
Simply deactivate and delete it from the Plugins menu.
 
== Localization ==
* English (default)
* Swedish (`sv_SE`)

== Screenshots ==
1. Plugin settings page.

== Upgrade Notice ==
= 1.0.9 =
* Added Swedish translation support (`sv_SE`).
* Improved text domain handling for translations.
 
== Changelog ==

= 1.0.13 - 2025-10-08 =
*Tested support for WordPress 6.8.3*

= 1.0.12 - 2025-10-08 =
* Security: Replaced the predictable "magic link" key with a secure WordPress nonce.
* Performance: Refactored code to prevent logic from running on every page load, improving overall efficiency.
* Code Quality: Moved inline CSS to a separate, enqueued stylesheet as per WordPress standards.
* Workflow: Moved plugin development and version control to GitHub.

= 1.0.10 (25-02-06) =
* Fixed missing `.mo` file requirement for Swedish translation (`sv_SE`).
* Verified and corrected text domain usage for translation compatibility.
* Ensured all user-facing text is fully translatable.

= 1.0.9 (25-02-06) =
* Added Swedish translation (`sv_SE`).
* Implemented `load_plugin_textdomain` for multilingual support.
* Adjusted plugin settings page text for better clarity.

= 1.0.8 (25-02-06) =
* Corrected text in `readme.txt`.

= 1.0.7 (25-02-05) =
* Minor bug fixes.

= 1.0.6 (23-02-17) =
* Added magic link for easier access.

= 1.0.5 (23-02-03) =
* Bug fix - `icey_oli_settings` no value.

= 1.0.4 (23-01-25) =
* Minor UI improvements.

= 1.0.3 (23-01-24) =
* First version available in the WordPress repository.

= 1.0 (22-12-01) =
* Initial plugin release.

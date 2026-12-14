=== GedebukPress ===
Contributors: gedebukpress
Tags: boilerplate, starter, template, framework
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
Donate link: https://paypal.me/DannieHerdyawan
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A complete, clean, and beginner-friendly boilerplate for building any WordPress plugin.

== Description ==

GedebukPress is an empty (boilerplate) template that is complete, secure, clean, and well-organized for building WordPress plugins. Suitable for beginners and experienced developers alike.

Infrastructure features already included:

* Modular structure with separate classes (admin, public, ajax, database)
* Centralized hook loader system for actions & filters
* Admin menu with ready-made pages (Dashboard, Data, Reports, Settings)
* AJAX framework with built-in nonce and capability checks
* Database helper for custom tables
* Settings API with example fields
* Internationalization (i18n) ready for translation
* uninstall.php file for cleaning up plugin data

== Installation ==

1. Upload the `gedebukpress` folder to the `/wp-content/plugins/` directory
2. Activate the plugin via the 'Plugins' menu in the WordPress admin
3. The 'GedebukPress' menu will appear in the admin sidebar

== Frequently Asked Questions ==

= Is this a finished plugin or a template? =

This is an empty template/boilerplate. All features must be implemented by you using the infrastructure provided.

= Can I add a custom post type? =

Yes. Add a new method to the relevant class, then register its hook in the main class (class-gedebukpress.php).

== Changelog ==

= 1.0.0 =
* Initial boilerplate release

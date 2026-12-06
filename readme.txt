=== Juslintek Suite Hub ===
Contributors: juslintek
Tags: suite, plugins, management, activation, wp-cli
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Overview and one-click activation for installed Juslintek WordPress suite plugins via wp-admin and WP-CLI.

== Description ==

Juslintek Suite Hub provides a single management screen under **Plugins -> Juslintek Suite** and WP-CLI commands (`wp juslintek-hub`) to inspect installation status and activate installed plugins in the Juslintek suite.

Distributed directly via GitHub (`https://github.com/juslintek/juslintek-suite-hub`).

**Features:**

* Single-screen status overview of all 32 Juslintek suite plugins grouped by category
* One-click activation of installed plugins from wp-admin
* WP-CLI `wp juslintek-hub status` and `wp juslintek-hub activate [--category=<cat>]` commands

== Installation ==

1. Download the plugin archive from GitHub and extract it to `/wp-content/plugins/juslintek-suite-hub/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Open **Plugins -> Juslintek Suite** to view installed modules or activate them.

== Frequently Asked Questions ==

= Does this plugin download or install plugins remotely? =

No. It inspects locally installed plugins in `wp-content/plugins/` and activates those already present on disk.

= Does this plugin make external HTTP requests? =

No. It does not make outbound network requests or send telemetry.

= Where do I get support? =

Open an issue on the plugin's GitHub repository at `https://github.com/juslintek/juslintek-suite-hub`.

== Changelog ==

= 1.0.0 =
* Rebranded to Juslintek Suite Hub (`juslintek-suite-hub`) with updated `juslintek-*` plugin registry and `wp juslintek-hub` WP-CLI commands.

== Upgrade Notice ==

= 1.0.0 =
Rebranded to Juslintek Suite Hub (`juslintek-suite-hub`).

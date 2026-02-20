=== RK Performance Lab ===
Contributors: ravikhadka
Tags: performance, css, scripts, optimization
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A standalone performance experiment plugin with toggles to disable selected WordPress styles and scripts.

== Description ==

RK Performance Lab is a lightweight plugin for controlled performance testing.

It provides safe, reversible toggles for common front-end asset experiments:

- Disable core block library CSS.
- Disable global styles CSS (theme.json output).
- Disable classic-theme-styles.
- Disable WooCommerce block style handles.
- Disable wp-embed script.
- Disable Dashicons for logged-out users.
- Disable duotone SVG filters output.
- Load core block assets on demand (`should_load_separate_core_block_assets`).

Use the settings screen to enable one experiment at a time and benchmark before/after.

== Installation ==

1. Upload the `rk-performance-lab` folder to `/wp-content/plugins/`.
2. Activate the plugin through the Plugins menu in WordPress.
3. Go to `Settings -> Performance Lab`.
4. Enable experiments and save.

== Frequently Asked Questions ==

= Will this break layout? =

It can. Especially when disabling global styles or block library CSS. Test template rendering after every change.

= Is this meant for production by default? =

This plugin is designed for measurement and controlled rollout. Keep only the toggles that provide clear wins without regressions.

== Changelog ==

= 0.1.0 =

- Initial release with modular settings UI and performance experiment toggles.

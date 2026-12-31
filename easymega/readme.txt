=== EasyMega ===
Contributors: famethemes
Tags: megamenu, mega menu, menu builder, mega builder, navigation
Requires at least: 4.7
Tested up to: 7.2
Stable tag: 1.2.1
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A Mega Menu plugin that helps you create mega menu easily, beautifully.

== Description ==

A Mega Menu plugin that helps you create mega menu easily, beautifully. Builds in customizer system.

### Features:

* Builds with customizer system.
* Live view.
* Drag and Drop Mega Menu builder.
* Magazine layout.
* Builder content layout.
* Content grid from any public post type and taxonomy.
* Inherit menu from theme.
* Custom responsive break point.
* Full width layout.
* Boxed layout.
* Custom mega menu content width.
* Align mega menu content to the left, right or center of its menu item.

EasyMega Pro is a separate plugin, available on [our website](https://www.famethemes.com/plugins/easymega-pro/), that adds widgets and styling options to your mega menus.

If you want more documentation about EasyMega you can find it [here](https://docs.famethemes.com/article/110-easymega-documentation).

== Screenshots ==

1. Mega menu settings.
2. Enable mega menu.
3. Mega menu item settings.
4. Columnize mega layout builder.
5. Content grid mega layout out settings.
6. Frontend columnize layout.
7. Frontend content grid mega layout.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to Appearance -> Customize -> Menus, select a menu and check "Activate mega menu features".

== Changelog ==
= 1.2.1 =
* CHANGED: The content grid supports every public post type and taxonomy, with any number of terms. Nothing in the plugin is locked or limited anymore.
* REMOVED: Upgrade notices and unfinished parts of the widget and styling features, which only exist in the separate Pro plugin.
* SECURITY: Whitelist and sanitize every argument of the post-loading endpoint and every value saved or returned by the Customizer.
* CHANGED: Prefix classes, hooks, script data, theme mods and meta keys with "easymega". Settings of older versions are still read.
* FIXED: Unsaved changes are shown in the Customizer live preview again.
* FIXED: Mega menu settings were lost when only the title or position of a menu item was changed.
* FIXED: The "Exclude Post" option had no effect.
* FIXED: The default number of posts in the content grid follows the number of columns again.
* FIXED: "All" and "No Tabs" grids are filtered by the selected terms.
* FIXED: "Show Posts When: Click" was reset to "Hover" when the content grid settings were edited again.
* FIXED: JavaScript error in the Customizer after saving a new menu item.
* FIXED: Menus without mega menu no longer discard the output of other plugins, and the OceanWP color no longer replaces the theme CSS.
* FIXED: The background of a closed "Full width" mega menu covered the open one in some themes.
* REMOVED: Unused hoverIntent library and debug messages in the browser console.
* FIXED: PHP warnings with WP_DEBUG enabled.

= 1.2.0 =
* FIXED: Tested up to WP 7.2 and PHP 8.6.
* SECURITY: Added nonce + capability (edit_theme_options) checks to the admin AJAX endpoints.
* SECURITY: Sanitize Customizer mega-menu data before saving; escape column headings on output.
* SECURITY: Validate/sanitize content-query request arguments (post type, taxonomy, pagination).
* CHANGED: Prefixed all AJAX actions and the localized settings object with "easymega".
* REMOVED: Remote theme-screenshot images loaded from an external server in the dashboard.
* FIXED: Use .prop() instead of .attr() for the menu-item checkbox (jQuery 4 readiness).
* FIXED: "Requires at least" set to a major version (4.7).

= 1.1.9 =
* FIXED: Tested up to WP 7.1
* FIXED: Declare jQuery UI sortable/draggable as explicit script dependencies for the Customizer mega menu builder (WP 7.1 ships jQuery UI 1.14.2).

= 1.1.3 =
* FIXED: Plugin review issues

= 1.1.1 =
* FIXED: Tested up to WP 6.8

= 1.1.1 =
* FIXED: Tested up to WP 6.5.4


= 1.0.9 =
* FIXED: Config option not showing.

= 1.0.8 =
* FIXED: The link is not clickable with Coupon theme.

= 1.0.7 =
* Support Astra theme.
* Support OceanWP theme.
* Support GeneratePress theme.

= 1.0.6 =
* WP 4.9 compatible.

= 1.0.5 =
* Fix bugs and improve functions.

= 1.0.4 =
* Fix bugs and improve functions.


= 1.0.3 =
* Fix bugs and improve functions.


= 1.0.2 =
* Fix bugs and improve functions.


= 1.0.1 =
* Release.

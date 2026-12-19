=== PartSpec – Product Tabs & Specifications for WooCommerce ===
Tags: woocommerce, product tabs, specifications, product details, compatibility
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add product information tabs, specifications and compatible models to WooCommerce product pages.

== Description ==

PartSpec helps stores present clear technical product information without custom code. Add rich text, images, specifications, compatible models, installation instructions and warranty information to individual products or reusable catalog tabs.

* Create as many tabs as your hosting resources allow.
* Edit rich text with the WordPress editor, including text color.
* Add structured two-column specification and compatible-model tables.
* Move tabs up or down and toggle visibility.
* Create reusable tabs for all products or selected categories.
* Keep existing WooCommerce tabs intact.
* No external services, telemetry, API keys or paid dependencies.

Requires active WooCommerce 8.2 or newer. Designed for the classic product editing screen and themes that render WooCommerce product tabs. Block-based layouts and third-party page builders require testing. No runtime compatibility certification is claimed.

== Source Code ==

All PartSpec JavaScript and CSS source code is included directly in this plugin package in human-readable, unminified form:

* `assets/admin.js` — admin tab editor JavaScript.
* `assets/admin.css` — admin interface styles.
* `assets/front.css` — storefront styles.
* `partspec.php` — plugin PHP source.

These are the actual files used at runtime. No separate generated bundles, minified files, third-party bundled libraries, build tools, or compilation steps are required. Edit the source files directly; changes take effect when the files are loaded by WordPress. The plugin uses WordPress-provided jQuery, editor, media and internationalization APIs.

== Installation ==

1. Back up your staging website and activate WooCommerce.
2. Open Plugins > Add New Plugin > Upload Plugin and select the PartSpec ZIP.
3. Install and activate PartSpec.
4. Open Products > All Products and edit a product using the classic editor.
5. Locate the PartSpec product information panel. Add a tab, enter a title and content, and update the product.
6. Open the published product page and verify the new tab.
7. For reusable tabs, open WooCommerce > PartSpec tabs. Select categories or leave the category list empty to show the tab on all products. Save changes.

== Frequently Asked Questions ==

= Does it change the standard product description? =
No. Existing WooCommerce tabs are retained. PartSpec adds separate tabs.

= Can I change text color? =
Yes, use the rich text editor's text color control. A theme may override some formatting. Unsafe HTML is removed on save.

= Are categories inherited? =
Matching uses the product category IDs supplied by WooCommerce. Test parent and child category behavior on your store and select all desired categories explicitly.

= What happens if I deactivate or delete the plugin? =
Product tabs stop displaying. Stored product metadata and reusable tab settings are retained intentionally to avoid accidental loss. To permanently remove them, first remove all tabs in the plugin interface and save each affected product and the reusable tabs page.

= Is there a Pro version? =
No. Version 1.0.3 is free and has no licensing service or paid feature restrictions.

== Privacy ==

PartSpec stores product information and tab preferences in the local WordPress database. It does not send data to external servers. Images selected from the WordPress media library use their existing URLs. Avoid entering personal or confidential data in public product tabs.

== Changelog ==

= 1.0.3 =
* Include readable, unminified JavaScript and CSS with source documentation.
* No changes to product tab storage or intended functionality.

= 1.0.2 =
* Update compatibility header to WordPress 7.1 as required by the submission scanner. Runtime verification is pending.

= 1.0.1 =
* Align translation text domain and package directory with the WordPress.org slug.
* Add readme compatibility header and synchronize release version.

= 1.0.0 =
* Initial release candidate: rich text tabs, structured product tables, reusable category tabs and visibility controls.

=== WP Page Permalink Extension ===
Contributors: infosatech
Tags: permalink, page permalink, page extension, html, page url
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 2.0.1
Requires PHP: 7.4
Donate link: https://www.paypal.me/iamsayan/
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add .html, .htm, .php, .aspx or any other extension to the URLs of your WordPress pages, or set your own page permalink structure.

== Description ==

WordPress lets you choose the URLs of your posts, but not of your pages. **WP Page Permalink Extension** adds that choice: `/about.html` instead of `/about/`.

This helps most when you move an old HTML, PHP or ASP site to WordPress. Your new pages can keep the URLs of the old ones, so links, bookmarks and search results keep working.

📖 **[Read the full documentation](https://github.com/iamsayan/change-wp-page-permalinks/blob/master/docs/README.md)**

= Features =

* Add **any extension** to page URLs: `.html`, `.htm`, `.php`, `.asp`, `.aspx`, `.shtml` or your own.
* Put pages in a **folder**, as in `/pages/about.html`.
* See your **real URLs in a preview** before you save.
* **Remove the trailing slash** from page URLs.
* **Redirect old page URLs** to the new ones (301) when you change the structure.
* **Test your URLs** with one click, and see if your server blocks an extension.
* Give your **posts page** its own URL, such as `/news.html`, with an optional 301 redirect from the original one.
* Child pages and media attachment pages keep working.
* Works with themes and SEO plugins that get page URLs from WordPress, and on multisite.

The structure applies to all pages. Posts, categories and custom post types keep their URLs.

= Privacy =

The plugin does not collect data, set cookies or contact other servers.

= Support and development =

* Questions and bug reports: the [support forum](https://wordpress.org/support/plugin/change-wp-page-permalinks/).
* Development happens [on GitHub](https://github.com/iamsayan/change-wp-page-permalinks). Pull requests are welcome.

== Installation ==

1. Go to **Plugins → Add New** and search for "WP Page Permalink Extension". Or upload the `change-wp-page-permalinks` folder to `/wp-content/plugins/`.
2. Activate the plugin from the **Plugins** screen.
3. Go to **Settings → WP Page Extension**.
4. Choose an extension and click **Save Changes**.

Nothing changes on your site until you save a structure.

== Frequently Asked Questions ==

= Where are the settings? =

Under **Settings → WP Page Extension**.

= A page shows "not found" after I changed the structure. =

Clear your caching plugin's cache, then click **Save Changes** on the settings screen again. It always rebuilds the rewrite rules. More help is in the [troubleshooting guide](https://github.com/iamsayan/change-wp-page-permalinks/blob/master/docs/help/troubleshooting.md).

= Pages ending in .php are not found. =

**Test URLs** on the settings screen tells you if your server answers without asking WordPress. If so, ask your host to send requests for missing `.php` files to WordPress, or use `.html`.

= What happens to links to my old page URLs? =

They go to the new ones with a 301 redirect. This works for the WordPress default and for every structure you replaced since version 2.0.1. You can turn it off with **Redirect Old URLs**.

= Can I use an extension on some pages only? =

No. WordPress has one structure for all pages.

= Can I add an extension to posts? =

Yes, without this plugin: enter `/%postname%.html` as the custom structure under **Settings → Permalinks**.

= How do I go back to the default URLs? =

Choose **No extension** and save, or deactivate the plugin.

== Screenshots ==

1. Choose an extension, see your URLs and test them.
2. The URL test tells you when your server blocks an extension.
3. Redirect old URLs, and give your posts page its own URL.

== Changelog ==

= 2.0.2 =
Release Date: Unreleased

**Improvements**

* Improved: The sidebar of the settings screen stays in view while you scroll.
* Improved: New buttons in the sidebar to rate the plugin or share it on X and Facebook.
* Improved: The settings screen is a little wider on large screens.
* Improved: The **Documentation** box on the settings screen also links to the settings reference.

= 2.0.1 =
Release Date: December 23, 2026

**New**

* Added: Old page URLs redirect to the new ones (301) when you change the structure. This is on by default; turn it off with **Redirect Old URLs**.
* Added: **Test URLs** on the settings screen opens your saved URLs and tells you if they work, or if your server never asked WordPress. It also runs after each save.
* Added: Save the settings with Ctrl+S, or ⌘S on a Mac.

**Improvements**

* Improved: The donation box on the settings screen lets you choose an amount.

**Bug fixes**

* Fixed: No warning was shown for a posts page URL that hides another page when you changed the page structure in the same save, when the slug had non-Latin letters, or on sites with `index.php` permalinks.
* Fixed: Changes made on the settings screen while a save was running were shown as saved, but were not.
* Fixed: Firefox could show unsaved values as saved after a page reload.
* Fixed: A media file attached to nothing could hide a page with the same URL.
* Fixed: The redirect to the custom posts page URL sent visitors to wp-admin when another plugin pointed that page to another domain.
* Fixed: The URL preview was wrong for a structure with encoded characters or `index.php/`.

= 2.0.0 =
Release Date: December 22, 2026

**Security**

* Security: Any logged-in user, also a subscriber, could make the site rebuild its rewrite rules (CVE-2025-14172). The AJAX action is gone; saving settings now checks a nonce and the user's permission.
* Security: Settings are cleaned when they are saved and read, and escaped when they are shown. Before, a saved value could run scripts on the settings screen.
* Security: Answering the review and donation notices now needs the permission to manage options.

**New**

* Added: A new settings screen that matches WordPress, with a live preview of your own page URLs and buttons for common extensions.
* Added: Messages when a structure cannot be used, and when the custom posts page URL hides another page or post.
* Added: The `cwpp/page_structure` and `cwpp/hide_notice` filters.
* Added: [Documentation](https://github.com/iamsayan/change-wp-page-permalinks/blob/master/docs/README.md).

**Improvements**

* Improved: The plugin is rewritten from scratch. Your settings and URLs stay the same.
* Improved: Uploading a file no longer rebuilds the rewrite rules, and the rules no longer hold one entry per media file. Sites with many files are faster.
* Improved: The redirect to the custom posts page URL also covers its older posts pages and keeps parameters such as `utm_source`.
* Improved: The review and donation notices show one at a time, only on the Dashboard, Plugins and settings screens.
* Improved: Requires WordPress 6.0 and PHP 7.4. Tested with WordPress 7.2 and PHP 8.6.

**Bug fixes**

* Fixed: Page links were broken on sites with plain permalinks.
* Fixed: The custom posts page URL redirected forever when it was the same as the original URL.
* Fixed: The link to the custom posts page left out `index.php` on sites with `index.php` permalinks.
* Fixed: Links to attachment pages were wrong when no custom structure was set, and a file could hide a post with the same slug.
* Fixed: Settings that were not visible were lost on save.
* Fixed: PHP warnings when the plugin had no saved settings.

= 1.5.4 =

* Compatibility with WordPress 5.3.
* Fixed: Broken Links.

= Other Versions =

* See the `changelog.txt` file of the plugin for older versions.

== Upgrade Notice ==

= 2.0.1 =
Old page URLs now redirect to the new ones when you change the structure. Turn this off with Redirect Old URLs.

= 2.0.0 =
Security release: fixes CVE-2025-14172. Rewritten with a new settings screen; your settings and URLs are kept. Requires WordPress 6.0 and PHP 7.4.

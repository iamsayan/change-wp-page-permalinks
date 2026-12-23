# Changelog
All notable changes to this project will be documented in this file.

## 2.0.2
Release Date: Unreleased

**Improvements**

* Improved: The sidebar of the settings screen stays in view while you scroll.
* Improved: New buttons in the sidebar to rate the plugin or share it on X and Facebook.
* Improved: The settings screen is a little wider on large screens.
* Improved: The **Documentation** box on the settings screen also links to the settings reference.

## 2.0.1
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

## 2.0.0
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

## 1.5.4

* Compatibility with WordPress 5.3.
* Fixed: Broken Links.

## 1.5.3

* Tweak: Now this plugin will automatically regenarate permalinks.
* Tweak: Adopted the AJAX mechanism to save plugin settings.
* Fixed: Some unclosed HTML tags.

## 1.5.2

* Fixed: Media URLs after changing page permalinks.

## 1.5.1

* Improved: Admin UI.
* Fixed: an undefined index notice.

##  1.5.0

* Added: 301 Redirect if 'rewrite static posts page slug' is enabled.
* Improved: Rewrite mechanism.
* Fixed: an undefined index notice.
* Compatible with WordPress 5.0.

## 1.4.8

* Added: Admin notice.

## 1.4.7

* Improved: Added a confirmation chcekbox for Static Posts Page Slug rewrite process.
* Bug fixed.

## 1.4.6

* Tweak: now it is possible to add trailing slash only to static posts page even trailing slash has not already been included in WordPress permalink structure.
* Fixed: Incorrectly translated strings.

## 1.4.5

* Tweak: default static posts page URL will be replaced with custom static page structure.
* Improved: static posts page detection mechanism.
* Improved: trailing slashing system.
* Fixed: now custom static page URL is also showing in the sitemap file of SEO plugins.

## 1.4.4

* Added: an option to set custom permalink for static posts page.
* Added: an option to remove trailing slashes from static post pages also.
* Introduced: Flush Rules button to regenerate permalink structure from plugin settings page.
* Improved: auto escape unwanted character from page permalink structure.
* Tweak: now plugin option's visibility depends on WordPress permalink structure.
* Fixed: a bug where `flush rewrite rules()` runs every time.
* Fixed: Incorrectly translated strings.
* Admin UI improved.

## 1.4.3

* Improved: Uninstall method.
* Fixed: Incorrectly translated strings.
* Screenshot update.

## 1.4.2

* Added: I18n Support.
* Added: Option to remove trailing slashes from page permalink structure if slash is included in post permalink structure.
* Improved: Activation and deactivation method.
* Improved: Auto rewrite method.
* Bug Fix.

IMPORTANT NOTE: Please delete the old plugin completely and install this new Version.

## 1.4.1

* Improvement: Admin UI.
* Tweak: Improved Rewrite method on plugin activation and deactivation.
* Bug Fix.

## 1.4.0
* Bug Fix.

## 1.3.0
* Fix : Page id shows as page paermalink when there is no value in input field.

## 1.2.0
* Code rewrite.
* Code cleanup.

## 1.1.0
* Compatible with multisite.
* Introducing auto rewrite method.
* Minor Changes.

## 1.0.8
* Compatible with WordpPress 4.8.

## 1.0.7
* Minor Chnages.

## 1.0.6
* Tweak in the configuaration.

## 1.0.5
* Bug fix - Hook Updated.

## 1.0.4
* Rename this plugin.

## 1.0.3
* Bug Fix and Performance Improved.

## 1.0.2
* Bug Fix and Performance Improved.

## 1.0.1
* Admin Menu Added and you can now change your page permalink link from your WP Admin Area.

## 1.0.0
* Initial release

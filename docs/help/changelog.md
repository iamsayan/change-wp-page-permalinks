# Changelog

> [!TIP]
> **In short:** The main changes in each version. If you use 1.5.4 or older,
> update: it has a security issue.

The full history is in
[`CHANGELOG.md`](https://github.com/iamsayan/change-wp-page-permalinks/blob/master/CHANGELOG.md).

## 2.0.2

Not released yet.

### Improvements

- The sidebar of the settings screen stays in view while you scroll.
- New buttons in the sidebar to rate the plugin or share it on X and Facebook.
- The settings screen is a little wider on large screens.
- The **Documentation** box on the settings screen also links to the settings reference.

## 2.0.1

Released on December 23, 2026.

### New

- Old page URLs [redirect to the new ones](../features/page-urls.md#old-urls) (301) when you change the structure. This is on by default; turn it off with **Redirect Old URLs**.
- [**Test URLs**](../settings/settings-screen.md#test-urls) on the settings screen opens your saved URLs and tells you if they work, or if your server never asked WordPress. It also runs after each save.
- Save the settings with **Ctrl+S**, or **⌘S** on a Mac.

### Improvements

- The donation box on the settings screen lets you choose an amount.

### Bug fixes

- No warning was shown for a posts page URL that hides another page when you changed the page structure in the same save, when the slug had non-Latin letters, or on sites with `index.php` permalinks.
- Changes made on the settings screen while a save was running were shown as saved, but were not.
- Firefox could show unsaved values as saved after a page reload.
- A media file attached to nothing could hide a page with the same URL.
- The redirect to the custom posts page URL sent visitors to wp-admin when another plugin pointed that page to another domain.
- The URL preview was wrong for a structure with encoded characters or `index.php/`.

## 2.0.0

Released on December 22, 2026.

### Security

- Any logged-in user, also a subscriber, could make the site rebuild its rewrite rules (CVE-2025-14172). The AJAX action is gone; saving settings now checks a nonce and the user's permission.
- Settings are cleaned when they are saved and read, and escaped when they are shown. Before, a saved value could run scripts on the settings screen.
- Answering the review and donation notices now needs the permission to manage options.

### New

- A new settings screen that matches WordPress, with a live preview of your own page URLs and buttons for common extensions.
- Messages when a structure cannot be used, and when the custom posts page URL hides another page or post.
- The `cwpp/page_structure` and `cwpp/hide_notice` [filters](../developers/hooks.md).
- These docs.

### Improvements

- The plugin is rewritten from scratch. Your settings and URLs stay the same.
- Uploading a file no longer rebuilds the rewrite rules, and the rules no longer hold one entry per media file. Sites with many files are faster.
- The redirect to the custom posts page URL also covers its older posts pages and keeps parameters such as `utm_source`.
- The review and donation notices show one at a time, only on the Dashboard, Plugins and settings screens.
- Requires WordPress 6.0 and PHP 7.4. Tested with WordPress 7.2 and PHP 8.6.

### Bug fixes

- Page links were broken on sites with plain permalinks.
- The custom posts page URL redirected forever when it was the same as the original URL.
- The link to the custom posts page left out `index.php` on sites with `index.php` permalinks.
- Links to attachment pages were wrong when no custom structure was set, and a file could hide a post with the same slug.
- Settings that were not visible were lost on save.
- PHP warnings when the plugin had no saved settings.

## 1.5.4 and older

- **1.5.4:** WordPress 5.3 and fixed links.
- **1.5.3:** Permalinks are rebuilt when you save.
- **1.5.2:** Fixed media URLs after changing the page structure.
- **1.5.0:** Redirect for the custom posts page URL.
- **1.4.4:** Custom URL for the posts page.
- **1.4.2:** Option to remove trailing slashes, translations.

---

**Related:** [Installation](../getting-started/installation.md) ·
[FAQ](faq.md)

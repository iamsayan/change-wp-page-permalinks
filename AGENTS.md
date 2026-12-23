# AGENTS.md

Guide for AI coding agents (and humans) working on **WP Page Permalink Extension**, a WordPress plugin that changes the permalink structure of pages.

- Slug / text domain: `change-wp-page-permalinks`
- PHP namespace: `Cwpp\` (PSR-4, mapped to `inc/`)
- Hook prefix: `cwpp/`. Option prefix: `cwpp_`.
- Requirements: WordPress 6.0+, PHP 7.4+.

## Project layout

```
change-wp-page-permalinks.php  Header, constants, autoloader, activation hooks
uninstall.php                  Deletes every option, on every site
inc/
  Plugin.php                   Builds the services; activation and deactivation; docs_url()
  Service.php                  Interface: register() adds the hooks
  Settings.php                 Option keys, reading, clean_structure(), clean_slug(), sanitize()
  Rewrite/
    PageStructure.php          Sets $wp_rewrite->page_structure
    TrailingSlash.php          user_trailingslashit filter
    PostsPage.php              Custom posts page slug: rules, permalink, redirect
    Attachments.php            Attachment page links and requests
    OldUrls.php                Remembers replaced structures; 301 from their URLs on a 404
    Redirect.php               The 301 itself, keeps query parameters
    UrlTest.php                Header with the page ID for the URL test in admin.js
    RuleFlusher.php            Drops the stored rules when an option they depend on changes
  Admin/
    SettingsPage.php           Menu, assets, AJAX save, data for the template
    Fields.php                 Form fields the template repeats
    AdminNotice.php            Review and donation notices
    PluginLinks.php            Links on the Plugins screen
templates/admin.php            Settings screen markup
assets/                        admin.css and admin.js, hand-written, shipped as they are (no build)
.wordpress-org/                Banners, icons and screenshots for wordpress.org; not shipped
docs/                          User docs, also a Docsify site; not shipped
vendor/                        Committed Composer autoloader (no packages)
tools/                         phpcs, phpcbf, PHPStan; tools/vendor is git-ignored; not shipped
```

## Check your work

```bash
composer tools               # once
composer check               # phpcs + PHPStan level 8 + docs links; must be clean
composer fix                 # phpcbf
composer dump-autoload       # after adding or renaming a class
composer pot                 # translations (needs WP-CLI)
composer zip                 # dist/change-wp-page-permalinks.zip
```

There is no PHPStan baseline: fix errors, do not ignore them. There is no automated test suite. Test by hand with `/%postname%/`, `/%postname%`, a date structure and plain permalinks; open a page, a child page, the posts page and its page 2, a post and an attachment page.

## How the plugin works

- **`WP_Rewrite::init()` forgets the page structure.** `set_permalink_structure()`, `set_category_base()` and `set_tag_base()` call it, the last two without an action. The Permalinks screen rebuilds the rules on the next request, so it is not affected, but other code may flush in the same request. `PageStructure` sets it again on `root_rewrite_rules`, which core runs just before it builds the page rules.
- **Rewrite rules are dropped, not flushed.** `RuleFlusher::flush()` deletes the `rewrite_rules` option, and WordPress rebuilds the rules on the next request with the plugin fully loaded. `flush_rewrite_rules()` in the same request would use the old settings, and is wrong after `switch_to_blog()`.
- **The posts page is type "home".** `redirect_canonical()` uses `user_trailingslashit( …, 'home' )` for it, but the permalink uses `'page'`. `PostsPage::filter_link()` uses `'home'`, so the two agree and do not redirect in a loop.
- **`get_page_by_path()` can return an attachment for any post type.** Check `post_type` of the result.
- **`index.php/` permalinks:** WordPress compares the start of a rule with `index.php/` as plain text, so do not escape `$wp_rewrite->root` or add `^`.
- **The preview** in `admin.js` repeats `Settings::clean_structure()`. Change both together.
- **`cwpp_redirect_old_urls` is on when it is not set.** Off is saved as `"0"`, sent by a hidden input before the checkbox.
- **After a save, `$wp_rewrite` still has the old structure.** Call `SettingsPage::use_saved_structure()` before you build permalinks in the same request.
- **`wp_safe_redirect()` goes to wp-admin when the domain is not allowed**, for example when a plugin points a page to another site. Use `Redirect::to()`, which does nothing then.
- **Hidden settings:** a setting without a field on this site is sent as a hidden input (`Fields::keep()`), so saving does not lose it.

## Rules

- **Security first.** Every AJAX or form handler needs a nonce **and** `current_user_can()`. The plugin was closed on wordpress.org because one handler had neither (CVE-2025-14172). Never add a public way to flush the rules.
- **Escape at output**, also values that were cleaned on save. In JavaScript use `textContent`, never `innerHTML`.
- **Never rename option keys.** Those in `cwpp_cus_extension` are from 1.x.
- **Hook callbacks** take untyped parameters with defaults after the first one: other plugins run core hooks with fewer or odd arguments, and the files use strict types.
- **Translations:** every user-facing string uses the text domain, with a `translators:` comment for placeholders.
- **No shortened links, tracking or remote requests** (wordpress.org guidelines).

## Keep in sync

| When you change… | Also update |
| --- | --- |
| Anything users can notice | `CHANGELOG.md`, `== Changelog ==` in `readme.txt` and `docs/help/changelog.md`, same order and meaning |
| A setting or its label | `docs/settings/settings-screen.md`, the page in `docs/features/`, `docs/developers/data-reference.md` |
| A hook | `docs/developers/hooks.md` |
| An option | `uninstall.php` and `docs/developers/data-reference.md` |
| Requirements | Plugin header, `readme.txt`, `README.md`, `composer.json`, `phpcs.xml`, `phpstan.neon.dist`, `docs/getting-started/installation.md`, `docs/WRITING.md`, this file |
| A docs page | `docs/README.md`, `docs/_sidebar.md`, links from `templates/admin.php` |

Follow `docs/WRITING.md` for the docs. Preview the docs site with `python3 -m http.server 8300 --directory docs`.

## Test builds

`.github/workflows/dev-build.yml` puts a zip of every push to `master` on the `dev-build` pre-release. It never reaches wordpress.org.

## Releasing

1. Set the version in `change-wp-page-permalinks.php` (header and `CWPP_VERSION`), `readme.txt` (`Stable tag`), `docs/README.md` and `docs/WRITING.md`.
2. Set `Tested up to` in `readme.txt` and the release date in the changelogs. Run `composer pot`.
3. Publish a GitHub release whose tag is the version. `deploy.yml` stops if the tag, header, constant and stable tag differ, then deploys to wordpress.org. It needs the `SVN_USERNAME` and `SVN_PASSWORD` secrets in the `wp.org plugin` environment.

## Images on wordpress.org

`.wordpress-org/` holds the banners, icons and screenshots. The SVN `assets/` folder is made identical to it, so **a file removed here is deleted on wordpress.org**. Keep the captions under `== Screenshots ==` in `readme.txt` in the same order.

`.github/workflows/assets.yml` publishes the images and `readme.txt` without a release when an image changes on `master`, or by hand. It stops when other shipped files differ from the released version.

Take screenshots at 1280×900, 2x, on a demo site without real data.

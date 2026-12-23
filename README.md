# WP Page Permalink Extension

Add an extension such as **`.html`** to the URLs of your WordPress **pages**,
or set your own page permalink structure: `/about.html` instead of `/about/`.

![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
[![Lint](https://github.com/iamsayan/change-wp-page-permalinks/actions/workflows/lint.yml/badge.svg)](https://github.com/iamsayan/change-wp-page-permalinks/actions/workflows/lint.yml)
[![License: GPL v3](https://img.shields.io/badge/license-GPLv3-green)](license.txt)

**[📖 Documentation](docs/README.md)** ·
[WordPress.org](https://wordpress.org/plugins/change-wp-page-permalinks/) ·
[Support forum](https://wordpress.org/support/plugin/change-wp-page-permalinks/) ·
[Changelog](CHANGELOG.md)

> [!IMPORTANT]
> Versions 1.5.4 and older have a security issue
> ([CVE-2025-14172](https://nvd.nist.gov/vuln/detail/CVE-2025-14172)). Update
> to 2.0.0 or later.

## Why

WordPress lets you choose the URLs of posts, but not of pages. When you move
an old HTML, PHP or ASP site to WordPress, this plugin lets the new pages keep
the old URLs, so links, bookmarks and search results keep working.

## Features

- **Any extension** for page URLs: `.html`, `.htm`, `.php`, `.asp`, `.aspx`,
  `.shtml` or your own.
- **Folders**, as in `/pages/about.html`.
- A **live preview** with your site's own URLs.
- **301 redirects** from old page URLs when you change the structure.
- A **URL test** that tells you if your server blocks an extension.
- **Remove the trailing slash** from page URLs.
- A **custom URL for the posts page**, such as `/news.html`, with an optional
  301 redirect.
- Child pages and media attachment pages keep working. Multisite is supported.

## Requirements

- WordPress 6.0 or later.
- PHP 7.4 or later.
- Any permalink structure except **Plain**.

## Quick start

1. Install and activate the plugin
   ([how](docs/getting-started/installation.md)).
2. Go to **Settings → WP Page Extension**.
3. Under **Page URL Structure**, click **.html**.
4. Check the URLs in the preview and click **Save Changes**.

| Structure | The page "About" | Its child page "Team" |
| --- | --- | --- |
| `/%pagename%.html` | `/about.html` | `/about/team.html` |
| `/pages/%pagename%` | `/pages/about` | `/pages/about/team` |

> [!CAUTION]
> This changes the URL of every page. See
> [Old URLs](docs/features/page-urls.md#old-urls) if other sites link to yours.

## For developers

- [Hooks](docs/developers/hooks.md) and
  [data reference](docs/developers/data-reference.md).
- [AGENTS.md](AGENTS.md): project layout, how the plugin works, rules and the
  release steps.

There is no build step for the assets. To check your changes:

```bash
composer tools      # once: install phpcs, phpcbf and PHPStan into tools/
composer check      # phpcs, PHPStan and the docs links
composer fix        # fix what phpcbf can
```

## Contributing

Bug reports and pull requests are welcome. Open an
[issue](https://github.com/iamsayan/change-wp-page-permalinks/issues), or fork
the repository and create a branch from `master`. A change users can notice
also updates the changelogs and the docs.

## License

WP Page Permalink Extension is free software, released under the
[GNU General Public License v3](license.txt).

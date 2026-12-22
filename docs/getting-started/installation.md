# Installation

> [!TIP]
> **In short:** Install and activate the plugin, then open
> **Settings → WP Page Extension**. Nothing changes until you save a
> structure.

## Requirements

- WordPress 6.0 or later.
- PHP 7.4 or later.
- Any permalink structure except **Plain** under **Settings → Permalinks**.

## Install

1. Get the plugin zip, `change-wp-page-permalinks.zip`, from the
   [releases page](https://github.com/iamsayan/change-wp-page-permalinks/releases).
2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**.
3. Choose the zip, install it and click **Activate**.
4. Go to **Settings → WP Page Extension**.

When the plugin is available on WordPress.org, you can also search for "WP
Page Permalink Extension" under **Plugins → Add New Plugin**.

## Update from 1.x

Update as usual. Your settings are kept and your URLs stay the same.

> [!IMPORTANT]
> Versions 1.5.4 and older have a security issue
> ([CVE-2025-14172](https://nvd.nist.gov/vuln/detail/CVE-2025-14172)): any
> logged-in user could make the site rebuild its rewrite rules. Update to 2.0.0
> or later.

## Deactivate or delete

- **Deactivate:** pages go back to the WordPress default, `/about/`. Your
  settings are kept.
- **Delete:** the settings are removed too, on every site of a network.

---

**Related:** [Quick start](quick-start.md) ·
[Settings screen](../settings/settings-screen.md)

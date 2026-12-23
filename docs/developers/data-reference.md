# Data reference

> [!TIP]
> **In short:** The settings are one option, `cwpp_cus_extension`. Its name
> and the keys from 1.x never change.

## Settings

`cwpp_cus_extension` is an array:

| Key | Setting | Value |
| --- | --- | --- |
| `cwpp_custom_extension` | **Page URL Structure** | `/%pagename%.html`, or empty |
| `cwpp_auto_escape_slash_page_cb` | **Remove Trailing Slash** (pages) | `1`, or not set |
| `cwpp_redirect_old_urls` | **Redirect Old URLs** | `1` or not set: on. `0`: off |
| `cwpp_add_rewrite_rule_cb` | **Use a Custom URL** | `1`, or not set |
| `cwpp_add_rewrite_rule` | **Custom Slug** | `news.html`, or empty |
| `cwpp_enable_auto_redirect` | **Redirect the Original URL** | `1`, or not set |
| `cwpp_auto_escape_slash_static_cb` | **Remove Trailing Slash** (posts page) | `1`, or not set |
| `cwpp_auto_add_slash` | **Add Trailing Slash** (posts page) | `1`, or not set |

With WP-CLI:

```bash
wp option patch update cwpp_cus_extension cwpp_custom_extension '/%pagename%.html'
```

Values are cleaned again when they are read, so an unsafe value in the
database is not used.

## Old structures

`cwpp_old_structures` is a list of the page structures that were replaced, the
newest first, at most 10. It is not loaded on every request. Structures from
the `cwpp/page_structure` filter are not stored.

## URL test

A front-end request with the parameter `cwpp_test` gets the header
`X-Cwpp-Page` with the ID of the page WordPress shows, or `0` when it found
nothing. It changes nothing on the site.

## Notices

| Option | Stores |
| --- | --- |
| `cwpp_plugin_installed_time` | When the plugin was first used |
| `cwpp_plugin_dismiss_rating_notice`, `cwpp_plugin_dismiss_donate_notice` | The notice was answered |
| `cwpp_plugin_no_thanks_rating_notice`, `cwpp_plugin_no_thanks_donate_notice` | The answer was **Maybe later** |
| `cwpp_plugin_dismissed_time`, `cwpp_plugin_dismissed_time_donate` | When it was answered |

## Rewrite rules

The plugin deletes WordPress' `rewrite_rules` option when its settings or your
**Settings → Reading** choices change, and when it is activated or
deactivated. WordPress builds the rules again on the next request.

## Uninstall

Deleting the plugin removes all options above, on every site of a network. It
stores nothing else: no post meta, no tables, no cron events. It sends no data
to other servers.

---

**Related:** [Hooks](hooks.md) ·
[Installation](../getting-started/installation.md)

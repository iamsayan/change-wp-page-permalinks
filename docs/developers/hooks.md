# Hooks

> [!TIP]
> **In short:** Two filters, both starting with `cwpp/`.

## cwpp/page_structure

The page permalink structure, each time the plugin uses it.

| Parameter | Type | Description |
| --- | --- | --- |
| `$structure` | string | Structure without a leading slash, for example `%pagename%.html`. Empty for the WordPress default. |

The value you return is cleaned like the setting. A value that cannot be used
counts as empty.

```php
add_filter(
	'cwpp/page_structure',
	function ( $structure ) {
		return 'pages/%pagename%.html';
	}
);
```

Rebuild the rewrite rules after you add or change this filter: click **Save
Changes** on the settings screen, or run `wp rewrite flush`. The settings
screen shows the saved value, not the filtered one.

## cwpp/hide_notice

Whether to hide the notices that ask administrators for a review or a
donation.

| Parameter | Type | Description |
| --- | --- | --- |
| `$hide` | bool | Default `false`. |
| `$type` | string | `rating` or `donate`. |

```php
add_filter( 'cwpp/hide_notice', '__return_true' );
```

## Removed in 2.0.0

- `cwpp_plugin_show_sticky_notice` and `cwpp_plugin_show_sticky_donate_notice`:
  use `cwpp/hide_notice`.
- The AJAX action `cwpp_trigger_flush_rewrite_rules`. The plugin rebuilds the
  rules by itself. In your own code, call `flush_rewrite_rules()`.
- All `cwpp_*` functions. They were internal.

---

**Related:** [Data reference](data-reference.md) ·
[Page URLs](../features/page-urls.md)

# Settings screen

> [!TIP]
> **In short:** Everything is on one screen, **Settings → WP Page Extension**.
> Only administrators can open it.

## Your URLs

A preview with a page, a child page and, if you have one, the posts page of
your site. It changes while you type. The part that comes from your settings is
in color. Without a child page you see an example, marked **Example**.

### Test URLs

Opens the saved URLs of this box in the background and shows a result next to
each one. It also runs after each save. Examples are not tested.

| Result | What to do |
| --- | --- |
| **Works** | Nothing. |
| **Problem:** Your server answered "not found" without asking WordPress | See [.php pages are not found](../help/troubleshooting.md#php-pages-are-not-found). |
| **Problem:** WordPress did not find this page | See [All pages are not found](../help/troubleshooting.md#all-pages-are-not-found). |
| **Problem:** This URL shows other content | Another page, post or plugin uses the same URL. Change one of them. |
| **Not sure:** The test could not confirm or open the URL | Click the icon next to the URL to open it yourself. A cache, a firewall or a redirect to another domain can cause this. |

## Page URLs

| Setting | What it does | Default |
| --- | --- | --- |
| **Page URL Structure** | The pattern for all page URLs. See [Page URLs](../features/page-urls.md). | Empty (WordPress default) |
| **Remove Trailing Slash** | Ends page URLs without `/`. Shown when your permalinks end with one. | Off |
| **Redirect Old URLs** | 301 redirect from the URLs of earlier structures, which are listed below the switch. See [Old URLs](../features/page-urls.md#old-urls). | On |

## Posts Page URL

Shown when you chose a posts page under **Settings → Reading**. See
[Posts page URL](../features/posts-page.md).

| Setting | What it does | Default |
| --- | --- | --- |
| **Use a Custom URL** | Gives the posts page its own URL. | Off |
| **Custom Slug** | The last part of that URL. | Empty |
| **Redirect the Original URL** | 301 redirect from the original URL. | Off |
| **Remove Trailing Slash** | Shown when your permalinks end with `/`. | Off |
| **Add Trailing Slash** | Shown when your permalinks do not end with `/`. | Off |

## Save

Click **Save Changes**, or press **Ctrl+S** (Windows, Linux) or **⌘S** (Mac).
The bar at the bottom says "Changes saved." or lists what needs your attention. Each save also rebuilds the rewrite rules, the list
WordPress uses to find the page for a URL, even if you changed nothing.

A setting that is hidden on your site keeps its saved value.

---

**Related:** [Quick start](../getting-started/quick-start.md) ·
[Troubleshooting](../help/troubleshooting.md)
